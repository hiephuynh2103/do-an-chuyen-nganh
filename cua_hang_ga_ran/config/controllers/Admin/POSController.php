<?php
require_once 'models/Product.php';
require_once 'models/Combo.php'; // <--- THÊM MODEL COMBO
require_once 'models/Order.php';
require_once 'models/Customer.php';

class POSController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        if (!isset($_SESSION['admin_cart'])) {
            $_SESSION['admin_cart'] = [];
        }
    }

    public function index() {
        $productModel = new Product($this->pdo);
        $comboModel = new Combo($this->pdo); // <--- KHỞI TẠO
        $customerModel = new Customer($this->pdo);
        
        global $data;
        $data['products'] = $productModel->getAll();
        $data['combos'] = $comboModel->getAll(); // <--- LẤY DATA COMBO
        $data['customers'] = $customerModel->getAll();
        $data['cart'] = $_SESSION['admin_cart'];
        
        $total = 0;
        foreach ($data['cart'] as $item) {
            $total += $item['price'] * $item['qty'];
        }
        $data['total_money'] = $total;

        return 'views/admin/pos/index.php';
    }

    /**
     * [POST] Thêm vào giỏ (Xử lý cả Sản phẩm và Combo)
     * URL: index.php?page=admin_pos_add&id=1&type=combo
     */
    public function addToCart() {
        $id = $_GET['id'] ?? 0;
        $type = $_GET['type'] ?? 'product'; // Mặc định là product

        $itemData = null;

        if ($type == 'product') {
            $model = new Product($this->pdo);
            $product = $model->getById($id);
            if ($product) {
                $itemData = [
                    'id' => $product['id_san_pham'],
                    'name' => $product['ten_san_pham'],
                    'price' => $product['gia_ban'],
                    'image' => $product['hinh_anh_chinh'],
                    'type' => 'san_pham'
                ];
            }
        } elseif ($type == 'combo') {
            $model = new Combo($this->pdo);
            $combo = $model->getById($id);
            if ($combo) {
                $itemData = [
                    'id' => $combo['id_combo'],
                    'name' => $combo['ten_combo'], // Tên combo
                    'price' => $combo['gia_combo'], // Giá combo
                    'image' => $combo['hinh_anh'],
                    'type' => 'combo'
                ];
            }
        }

        if ($itemData) {
            // Tạo key riêng biệt để không bị trùng ID giữa Product và Combo
            // Ví dụ: product_1 và combo_1
            $cartKey = $type . '_' . $id;

            if (isset($_SESSION['admin_cart'][$cartKey])) {
                $_SESSION['admin_cart'][$cartKey]['qty']++;
            } else {
                $_SESSION['admin_cart'][$cartKey] = $itemData;
                $_SESSION['admin_cart'][$cartKey]['qty'] = 1;
            }
        }

        header('Location: index.php?page=admin_pos');
        exit;
    }

    public function remove() {
        // Key bây giờ là dạng 'product_1' hoặc 'combo_2'
        $key = $_GET['key'] ?? ''; 
        if (isset($_SESSION['admin_cart'][$key])) {
            unset($_SESSION['admin_cart'][$key]);
        }
        header('Location: index.php?page=admin_pos');
        exit;
    }

    public function clear() {
        $_SESSION['admin_cart'] = [];
        header('Location: index.php?page=admin_pos');
        exit;
    }

    public function checkout() {
        if (empty($_SESSION['admin_cart'])) {
            header('Location: index.php?page=admin_pos');
            exit;
        }

        $orderModel = new Order($this->pdo);
        $total = 0;
        foreach ($_SESSION['admin_cart'] as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $orderData = [
            'ma_don_hang' => 'POS' . time(),
            'id_khach_hang' => $_POST['id_khach_hang'] ?? 1,
            'ten_nguoi_nhan' => 'Khách tại quầy',
            'so_dien_thoai' => '',
            'dia_chi_giao_hang' => 'Tại quầy',
            'tong_tien' => $total,
            'thanh_tien' => $total,
            'trang_thai' => 'hoan_thanh',
            'phuong_thuc_thanh_toan' => 'tien_mat',
            'trang_thai_thanh_toan' => 'da_thanh_toan'
        ];

        $orderId = $orderModel->createAndGetId($orderData);

        if ($orderId) {
            foreach ($_SESSION['admin_cart'] as $item) {
                // Chuẩn bị dữ liệu chi tiết
                $detailData = [
                    'id_don_hang' => $orderId,
                    'id_san_pham' => ($item['type'] == 'san_pham') ? $item['id'] : null,
                    'id_combo'    => ($item['type'] == 'combo') ? $item['id'] : null,
                    'loai_san_pham' => $item['type'], // 'san_pham' hoặc 'combo'
                    'ten_san_pham' => $item['name'],
                    'so_luong' => $item['qty'],
                    'don_gia' => $item['price'],
                    'thanh_tien' => $item['price'] * $item['qty']
                ];
                $orderModel->addDetail($detailData);
            }

            $_SESSION['admin_cart'] = [];
            header("Location: index.php?page=admin_order_detail&id=$orderId");
            exit;
        }
    }
}
?>