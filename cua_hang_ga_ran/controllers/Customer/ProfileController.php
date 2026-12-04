<?php
require_once 'models/Customer.php';
require_once 'models/Order.php';

class ProfileController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    private function checkAuth()
    {
        if (!isset($_SESSION['customer_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để tiếp tục.';
            header('Location: index.php?page=customer_login');
            exit;
        }
    }

    public function index()
    {
        $this->checkAuth();
        $id = $_SESSION['customer_id'];

        $customerModel = new Customer($this->pdo);
        $orderModel = new Order($this->pdo);

        global $data;

        $data['user'] = $customerModel->getById($id);
        $data['orders'] = $orderModel->getOrdersByCustomerId($id);
        $data['title'] = 'Thông tin tài khoản';

        return 'views/customer/profile.php';
    }

    public function orderDetail()
    {
        $this->checkAuth();
        $customer_id = $_SESSION['customer_id'];
        $order_id = $_GET['id'] ?? 0;

        $orderModel = new Order($this->pdo);

        $order = $orderModel->getOrderByIdAndCustomer($order_id, $customer_id);

        if (!$order) {
            $_SESSION['error'] = 'Đơn hàng không tồn tại hoặc bạn không có quyền xem.';
            header('Location: index.php?page=profile#order-history');
            exit;
        }

        $items = $orderModel->getOrderDetails($order_id);

        global $data;
        $data['order'] = $order;
        $data['items'] = $items;
        $data['title'] = 'Chi tiết đơn hàng';

        return 'views/customer/orders/detail.php';
    }

    public function updateInfo()
    {
        $this->checkAuth();
        $id = $_SESSION['customer_id'];
        $customerModel = new Customer($this->pdo);

        $payload = [
            'ho_ten' => $_POST['ho_ten'] ?? '',
            'so_dien_thoai' => $_POST['so_dien_thoai'] ?? '',
            'gioi_tinh' => $_POST['gioi_tinh'] ?? null,
            'ngay_sinh' => $_POST['ngay_sinh'] ?? null
        ];

        if ($customerModel->update($id, $payload)) {
            $_SESSION['customer_name'] = $payload['ho_ten'];
            $_SESSION['customer_phone'] = $payload['so_dien_thoai'];
            $_SESSION['success'] = 'Cập nhật thông tin thành công!';
        } else {
            $_SESSION['error'] = 'Có lỗi xảy ra, vui lòng thử lại.';
        }

        header('Location: index.php?page=profile');
        exit;
    }

    public function changePassword()
    {
        $this->checkAuth();
        $id = $_SESSION['customer_id'];

        $old_pass = $_POST['old_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';

        $customerModel = new Customer($this->pdo);
        $user = $customerModel->getById($id);

        if (!$user) {
            $_SESSION['error'] = 'Không tìm thấy tài khoản.';
            header('Location: index.php?page=profile');
            exit;
        }

        $currentPassword = $user['mat_khau'] ?? '';
        $isOldPasswordValid = false;

        if (!empty($currentPassword)) {
            if (password_verify($old_pass, $currentPassword)) {
                $isOldPasswordValid = true;
            } elseif ($old_pass === $currentPassword) {
                // fallback nếu dữ liệu cũ đang lưu plain text
                $isOldPasswordValid = true;
            }
        }

        if (!$isOldPasswordValid) {
            $_SESSION['error'] = 'Mật khẩu cũ không chính xác!';
            header('Location: index.php?page=profile');
            exit;
        }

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

        $payload = [
            'mat_khau' => password_hash($new_pass, PASSWORD_DEFAULT)
        ];

        if ($customerModel->update($id, $payload)) {
            $_SESSION['success'] = 'Đổi mật khẩu thành công!';
        } else {
            $_SESSION['error'] = 'Lỗi hệ thống, không thể đổi mật khẩu.';
        }

        header('Location: index.php?page=profile');
        exit;
    }
}
