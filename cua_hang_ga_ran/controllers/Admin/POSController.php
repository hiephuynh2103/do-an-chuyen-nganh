<?php
require_once 'models/Product.php';
require_once 'models/Combo.php';
require_once 'models/Order.php';
require_once 'models/Customer.php';
require_once 'models/Category.php';

class POSController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        if (!isset($_SESSION['admin_cart'])) {
            $_SESSION['admin_cart'] = [];
        }
    }

    public function index()
    {
        $productModel = new Product($this->pdo);
        $comboModel = new Combo($this->pdo);
        $customerModel = new Customer($this->pdo);
        $categoryModel = new Category($this->pdo);

        global $data;
        $data['products'] = $productModel->getAll();
        $data['combos'] = $comboModel->getAll();
        $data['customers'] = $customerModel->getAll();
        $data['categories'] = $categoryModel->getAll();
        $data['cart'] = $_SESSION['admin_cart'];

        $total = 0;
        foreach ($data['cart'] as $item) {
            $total += ((float)$item['price'] * (int)$item['qty']);
        }
        $data['total_money'] = $total;

        return 'views/admin/pos/index.php';
    }

    public function addToCart()
    {
        $id = (int)($_GET['id'] ?? 0);
        $type = $_GET['type'] ?? 'product';

        $itemData = null;

        if ($type === 'product') {
            $model = new Product($this->pdo);
            $product = $model->getById($id);

            if ($product) {
                $itemData = [
                    'id' => (int)$product['id_san_pham'],
                    'name' => $product['ten_san_pham'],
                    'price' => (float)$product['gia_ban'],
                    'image' => $product['hinh_anh_chinh'] ?? '',
                    'type' => 'san_pham'
                ];
            }
        } elseif ($type === 'combo') {
            $model = new Combo($this->pdo);
            $combo = $model->getById($id);

            if ($combo) {
                $itemData = [
                    'id' => (int)$combo['id_combo'],
                    'name' => $combo['ten_combo'],
                    'price' => (float)($combo['gia_combo'] ?? $combo['gia_ban'] ?? 0),
                    'image' => $combo['hinh_anh'] ?? '',
                    'type' => 'combo'
                ];
            }
        }

        if ($itemData) {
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

    public function increase()
    {
        $key = $_GET['key'] ?? '';

        if ($key !== '' && isset($_SESSION['admin_cart'][$key])) {
            $_SESSION['admin_cart'][$key]['qty']++;
        }

        header('Location: index.php?page=admin_pos');
        exit;
    }

    public function decrease()
    {
        $key = $_GET['key'] ?? '';

        if ($key !== '' && isset($_SESSION['admin_cart'][$key])) {
            $_SESSION['admin_cart'][$key]['qty']--;

            if ($_SESSION['admin_cart'][$key]['qty'] <= 0) {
                unset($_SESSION['admin_cart'][$key]);
            }
        }

        header('Location: index.php?page=admin_pos');
        exit;
    }

    public function remove()
    {
        $key = $_GET['key'] ?? '';

        if ($key !== '' && isset($_SESSION['admin_cart'][$key])) {
            unset($_SESSION['admin_cart'][$key]);
        }

        header('Location: index.php?page=admin_pos');
        exit;
    }

    public function clear()
    {
        $_SESSION['admin_cart'] = [];
        header('Location: index.php?page=admin_pos');
        exit;
    }

    public function checkout()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=admin_pos');
            exit;
        }

        if (empty($_SESSION['admin_cart'])) {
            header('Location: index.php?page=admin_pos');
            exit;
        }

        $customerMode = $_POST['customer_mode'] ?? 'guest';
        $selectedCustomerId = (int)($_POST['id_khach_hang'] ?? 0);

        $customerId = null;
        $receiverName = 'Khách vãng lai';
        $receiverPhone = '';
        $receiverEmail = '';
        $deliveryAddress = 'Tại quầy';

        if ($customerMode === 'member' && $selectedCustomerId > 0) {
            $customerModel = new Customer($this->pdo);
            $customer = $customerModel->getById($selectedCustomerId);

            if ($customer) {
                $customerId = (int)$customer['id_khach_hang'];
                $receiverName = $customer['ho_ten'] ?? 'Khách hàng';
                $receiverPhone = $customer['so_dien_thoai'] ?? '';
                $receiverEmail = $customer['email'] ?? '';
            }
        } else {
            $receiverName = trim($_POST['guest_name'] ?? '') ?: 'Khách vãng lai';
            $receiverPhone = trim($_POST['guest_phone'] ?? '');
            $receiverEmail = trim($_POST['guest_email'] ?? '');
        }

        $orderModel = new Order($this->pdo);
        $total = 0;

        foreach ($_SESSION['admin_cart'] as $item) {
            $total += ((float)$item['price'] * (int)$item['qty']);
        }

        $orderData = [
            'ma_don_hang' => 'POS' . time(),
            'id_khach_hang' => $customerId,
            'ten_nguoi_nhan' => $receiverName,
            'so_dien_thoai' => $receiverPhone,
            'dia_chi_giao_hang' => $deliveryAddress,
            'tong_tien' => $total,
            'thanh_tien' => $total,
            'trang_thai' => 'hoan_thanh',
            'phuong_thuc_thanh_toan' => 'tien_mat',
            'trang_thai_thanh_toan' => 'da_thanh_toan',
            'ghi_chu' => 'Đơn tạo tại POS quầy'
        ];

        $orderId = $orderModel->createAndGetId($orderData);

        if ($orderId) {
            foreach ($_SESSION['admin_cart'] as $item) {
                $detailData = [
                    'id_don_hang' => $orderId,
                    'id_san_pham' => ($item['type'] === 'san_pham') ? $item['id'] : null,
                    'id_combo' => ($item['type'] === 'combo') ? $item['id'] : null,
                    'loai_san_pham' => $item['type'],
                    'ten_san_pham' => $item['name'],
                    'so_luong' => $item['qty'],
                    'don_gia' => $item['price'],
                    'thanh_tien' => $item['price'] * $item['qty']
                ];
                $orderModel->addDetail($detailData);
            }

            $_SESSION['admin_cart'] = [];
            header('Location: index.php?page=admin_order_detail&id=' . $orderId);
            exit;
        }

        header('Location: index.php?page=admin_pos');
        exit;
    }
}
