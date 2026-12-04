<?php
require_once 'models/Customer.php';
require_once 'models/Order.php'; // Cần Model Order để lấy lịch sử

class ProfileController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Hàm kiểm tra đăng nhập (Private)
    // Nếu chưa đăng nhập thì đá về trang login
    private function checkAuth() {
        if (!isset($_SESSION['customer_id'])) {
            header('Location: index.php?page=customer_login');
            exit;
        }
    }

    /**
     * [GET] Hiển thị trang hồ sơ (Thông tin + Lịch sử đơn hàng)
     * Route: index.php?page=profile
     */
    public function index() {
        $this->checkAuth();
        $id = $_SESSION['customer_id'];
        
        $customerModel = new Customer($this->pdo);
        $orderModel = new Order($this->pdo);
        
        global $data;
        
        // 1. Lấy thông tin khách hàng mới nhất
        $data['user'] = $customerModel->getById($id);
        
        // 2. Lấy danh sách đơn hàng của khách đó
        $data['orders'] = $orderModel->getOrdersByCustomerId($id); 
        
        return 'views/customer/profile.php';
    }

    /**
     * [GET] Xem chi tiết một đơn hàng cụ thể
     * Route: index.php?page=order_detail&id=...
     */
    public function orderDetail() {
        $this->checkAuth();
        $customer_id = $_SESSION['customer_id'];
        $order_id = $_GET['id'] ?? 0;

        $orderModel = new Order($this->pdo);
        
        // 1. Lấy thông tin đơn hàng (kèm kiểm tra xem đơn này có phải của khách đang đăng nhập không)
        $order = $orderModel->getOrderByIdAndCustomer($order_id, $customer_id);
        
        if (!$order) {
            $_SESSION['error'] = 'Đơn hàng không tồn tại hoặc bạn không có quyền xem.';
            // Quay lại trang profile và mở tab orders
            header('Location: index.php?page=profile#orders');
            exit;
        }

        // 2. Lấy danh sách món ăn trong đơn
        $items = $orderModel->getOrderDetails($order_id);

        global $data;
        $data['order'] = $order;
        $data['items'] = $items;
        
        return 'views/customer/orders/detail.php';
    }

    /**
     * [POST] Cập nhật thông tin cá nhân
     * Route: index.php?page=profile_update_info
     */
    public function updateInfo() {
        $this->checkAuth();
        $id = $_SESSION['customer_id'];
        $customerModel = new Customer($this->pdo);

        // Chuẩn bị dữ liệu update (key trùng tên cột trong DB)
        $data = [
            'ho_ten' => $_POST['ho_ten'],
            'so_dien_thoai' => $_POST['so_dien_thoai'],
            'gioi_tinh' => $_POST['gioi_tinh'] ?? null,
            'ngay_sinh' => $_POST['ngay_sinh'] ?? null
        ];

        if ($customerModel->update($id, $data)) {
            // Cập nhật lại tên trong session để hiển thị trên menu ngay lập tức
            $_SESSION['customer_name'] = $_POST['ho_ten'];
            $_SESSION['success'] = 'Cập nhật thông tin thành công!';
        } else {
            $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại.';
        }

        header('Location: index.php?page=profile');
        exit;
    }

    /**
     * [POST] Đổi mật khẩu
     * Route: index.php?page=profile_change_pass
     */
    public function changePassword() {
        $this->checkAuth();
        $id = $_SESSION['customer_id'];
        
        $old_pass = $_POST['old_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];

        $customerModel = new Customer($this->pdo);
        $user = $customerModel->getById($id);

        // 1. Kiểm tra mật khẩu cũ
        if (!password_verify($old_pass, $user['mat_khau'])) {
            $_SESSION['error'] = 'Mật khẩu cũ không chính xác!';
            header('Location: index.php?page=profile');
            exit;
        }

        // 2. Kiểm tra mật khẩu mới
        if ($new_pass !== $confirm_pass) {
            $_SESSION['error'] = 'Mật khẩu xác nhận không khớp!';
            header('Location: index.php?page=profile');
            exit;
        }

        if (strlen($new_pass) < 6) {
            $_SESSION['error'] = 'Mật khẩu mới phải có ít nhất 6 ký tự!';
            header('Location: index.php?page=profile');
            exit;
        }

        // 3. Cập nhật mật khẩu mới (Hash trước khi lưu)
        $data = ['mat_khau' => password_hash($new_pass, PASSWORD_DEFAULT)];
        
        if ($customerModel->update($id, $data)) {
            $_SESSION['success'] = 'Đổi mật khẩu thành công!';
        } else {
            $_SESSION['error'] = 'Lỗi hệ thống, không thể đổi mật khẩu.';
        }

        header('Location: index.php?page=profile');
        exit;
    }
}
?>