<?php
require_once 'models/Combo.php';
require_once 'models/Product.php'; // Cần để lấy danh sách sản phẩm

class ComboController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * [GET] Hiển thị danh sách combo
     */
    public function list() {
        $comboModel = new Combo($this->pdo);
        global $data;
        $data['combos'] = $comboModel->getAll();
        return 'views/admin/combos/list.php';
    }

    /**
     * [GET] Hiển thị form thêm/sửa
     */
    public function form() {
        $comboModel = new Combo($this->pdo);
        $productModel = new Product($this->pdo); // Model sản phẩm
        
        global $data;
        $data['combo'] = null;
        $data['combo_items'] = []; // Các sản phẩm đã có trong combo
        $data['all_products'] = $productModel->getAll(); // Lấy tất cả sản phẩm

        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $data['combo'] = $comboModel->getById($id);
            $data['combo_items'] = $comboModel->getItemsByComboId($id);
        }
        
        return 'views/admin/combos/form.php';
    }

    /**
     * [POST] Xử lý lưu (Rất phức tạp)
     */
    public function save() {
        $comboModel = new Combo($this->pdo);
        $id = $_POST['id_combo'] ?? null;

        // Xử lý upload ảnh
        $hinh_anh = null;
        if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
            $target_dir = "assets/images/combos/"; // Đảm bảo thư mục này tồn tại
            $image_name = basename($_FILES["hinh_anh"]["name"]);
            $target_file = $target_dir . time() . '_' . $image_name;
            
            if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
                $hinh_anh = $target_file;
            }
        }

        // 1. Chuẩn bị data cho bảng `combo`
        $data_combo = [
            'ten_combo' => $_POST['ten_combo'] ?? '',
            'loai_combo' => $_POST['loai_combo'] ?? '1_nguoi',
            'mo_ta' => $_POST['mo_ta'] ?? null,
            'gia_combo' => $_POST['gia_combo'] ?? 0,
            'trang_thai' => $_POST['trang_thai'] ?? 0,
            'hinh_anh' => $hinh_anh
        ];

        // 2. Lưu bảng `combo`
        if ($id) {
            // Cập nhật
            $comboModel->update($id, $data_combo);
        } else {
            // Thêm mới và lấy ID
            $id = $comboModel->create($data_combo);
        }

        // 3. Xử lý bảng `chi_tiet_combo`
        
        // 3a. Xóa hết chi tiết cũ
        $comboModel->clearItems($id);

        // 3b. Thêm chi tiết mới (lấy từ mảng products[] và quantities[])
        if (isset($_POST['products']) && is_array($_POST['products'])) {
            $products = $_POST['products'];
            $quantities = $_POST['quantities'];

            for ($i = 0; $i < count($products); $i++) {
                if (!empty($products[$i]) && !empty($quantities[$i])) {
                    $comboModel->addItem($id, $products[$i], $quantities[$i]);
                }
            }
        }

        header('Location: index.php?page=admin_combos');
        exit;
    }

    /**
     * [GET] Xử lý xóa
     */
    public function delete() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $comboModel = new Combo($this->pdo);
            
            // Phải xóa ở bảng `chi_tiet_combo` trước
            $comboModel->clearItems($id);
            // Sau đó mới xóa ở bảng `combo`
            $comboModel->delete($id);
        }
        header('Location: index.php?page=admin_combos');
        exit;
    }
}
?>