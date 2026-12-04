<?php
// Tải các Model cần thiết
require_once 'models/Product.php';
require_once 'models/Category.php'; // (Đây là Bước 7)

class ProductController
{

    // 1. Biến để giữ kết nối CSDL
    private $pdo;

    /**
     * 2. Hàm khởi tạo - NHẬN KẾT NỐI TỪ INDEX.PHP
     */
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * [GET] Hiển thị danh sách sản phẩm 
     */
    public function list()
    {
        $productModel = new Product($this->pdo);
        $categoryModel = new Category($this->pdo);

        global $data;

        // 1. Lấy cate_id từ URL (nếu có)
        $cate_id = $_GET['cate_id'] ?? null;

        // 2. Kiểm tra logic lọc
        if ($cate_id) {
            // Nếu có chọn danh mục -> Tìm theo danh mục (Dùng hàm findAllBy có sẵn trong BaseModel)
            $data['products'] = $productModel->findAllBy('id_danh_muc', $cate_id);
        } else {
            // Nếu không chọn (hoặc chọn Tất cả) -> Lấy hết
            $data['products'] = $productModel->getAll();
        }

        // Lấy danh mục để hiển thị vào dropdown
        $data['categories'] = $categoryModel->getAll();

        return 'views/admin/products/list.php';
    }
    /**
     * [GET] Hiển thị form thêm/sửa
     */
    public function form()
    {
        global $data;
        $data['product'] = null; // Mặc định là form thêm mới

        // Luôn cần tải danh mục cho <select>
        $categoryModel = new Category($this->pdo);
        $data['categories'] = $categoryModel->getAll();

        // Nếu có ID (sửa), thì tải thông tin sản phẩm
        if (isset($_GET['id'])) {
            $productModel = new Product($this->pdo);
            $data['product'] = $productModel->getById($_GET['id']);
        }

        return 'views/admin/products/form.php';
    }

    /**
     * [POST] Xử lý lưu (Thêm mới hoặc Cập nhật)
     * (Đã cập nhật đầy đủ cho CSDL mới)
     */
    public function save()
    {
        $productModel = new Product($this->pdo);
        $id = $_POST['id_san_pham'] ?? null;

        // Chuẩn bị mảng data cơ bản
        $data = [
            'id_danh_muc' => $_POST['id_danh_muc'] ?? 1,
            'ten_san_pham' => $_POST['ten_san_pham'] ?? '',
            'mo_ta' => $_POST['mo_ta'] ?? null,
            'gia_goc' => $_POST['gia_goc'] ?? 0,
            'gia_ban' => $_POST['gia_ban'] ?? 0,
            'ton_kho' => $_POST['ton_kho'] ?? 0,
            'ma_san_pham' => $_POST['ma_san_pham'] ?? null,
            'mo_ta_ngan' => $_POST['mo_ta_ngan'] ?? null,
            'phan_tram_giam' => $_POST['phan_tram_giam'] ?? 0,
            'nguong_ton_kho' => $_POST['nguong_ton_kho'] ?? 10,
            'trang_thai' => $_POST['trang_thai'] ?? 0,
            'noi_bat' => $_POST['noi_bat'] ?? 0,
            'la_san_pham_hot' => $_POST['la_san_pham_hot'] ?? 0,
            'tags' => $_POST['tags'] ?? null
        ];

        // Xử lý upload ảnh
        if (isset($_FILES['hinh_anh_chinh']) && $_FILES['hinh_anh_chinh']['error'] === 0) {
            $target_dir = "assets/images/products/";

            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $image_name = time() . '_' . basename($_FILES['hinh_anh_chinh']['name']);
            $target_file = $target_dir . $image_name;

            if (move_uploaded_file($_FILES['hinh_anh_chinh']['tmp_name'], $target_file)) {
                $data['hinh_anh_chinh'] = $target_file;
            }
        }

        if ($id) {
            $productModel->update($id, $data);
        } else {
            $productModel->create($data);
        }

        header('Location: index.php?page=admin_products');
        exit;
    }

    /**
     * [GET] Xử lý xóa
     */
    public function delete()
    {
        if (isset($_GET['id'])) {
            $productModel = new Product($this->pdo);
            // (Nên thêm: Xóa file ảnh cũ)
            $productModel->delete($_GET['id']);
        }
        header('Location: index.php?page=admin_products');
        exit;
    }
}
