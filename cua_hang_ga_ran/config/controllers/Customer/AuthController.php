<?php
require_once 'models/Customer.php';

class CustomerAuthController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // --- 1. ĐĂNG KÝ ---
    
    public function registerForm() {
        return 'views/customer/auth/register.php';
    }

    public function handleRegister() {
        $name = $_POST['ho_ten'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['so_dien_thoai'] ?? '';
        $password = $_POST['mat_khau'] ?? '';
        $confirm_password = $_POST['xac_nhan_mat_khau'] ?? '';

        // Validate cơ bản
        if ($password !== $confirm_password) {
            $_SESSION['error'] = 'Mật khẩu xác nhận không khớp!';
            header('Location: index.php?page=register');
            exit;
        }

        $customerModel = new Customer($this->pdo);

        // Kiểm tra email đã tồn tại chưa (Dùng hàm findOneBy của BaseModel)
        if ($customerModel->findOneBy('email', $email)) {
            $_SESSION['error'] = 'Email này đã được đăng ký!';
            header('Location: index.php?page=register');
            exit;
        }

        // Chuẩn bị dữ liệu (Khớp với bảng khach_hang)
        $data = [
            'ho_ten' => $name,
            'email' => $email,
            'so_dien_thoai' => $phone,
            'mat_khau' => password_hash($password, PASSWORD_DEFAULT), // Mã hóa mật khẩu
            'trang_thai' => 1, // Mặc định kích hoạt
            'hang_thanh_vien' => 'Đồng',
            'diem_tich_luy' => 0
        ];

        $customerModel->create($data);

        $_SESSION['success'] = 'Đăng ký thành công! Vui lòng đăng nhập.';
        header('Location: index.php?page=customer_login');
        exit;
    }

    // --- 2. ĐĂNG NHẬP ---

    public function loginForm() {
        return 'views/customer/auth/login.php';
    }

    public function handleLogin() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['mat_khau'] ?? '';

        $customerModel = new Customer($this->pdo);
        $customer = $customerModel->findOneBy('email', $email);

        if ($customer && password_verify($password, $customer['mat_khau'])) {
            if ($customer['trang_thai'] == 0) {
                $_SESSION['error'] = 'Tài khoản của bạn đã bị khóa.';
                header('Location: index.php?page=customer_login');
                exit;
            }

            // Lưu session KHÁCH HÀNG (khác với session Admin)
            $_SESSION['customer_id'] = $customer['id_khach_hang'];
            $_SESSION['customer_name'] = $customer['ho_ten'];
            $_SESSION['customer_email'] = $customer['email'];

            header('Location: index.php?page=home'); // Về trang chủ
            exit;
        } else {
            $_SESSION['error'] = 'Email hoặc mật khẩu không đúng.';
            header('Location: index.php?page=customer_login');
            exit;
        }
    }

    // --- 3. ĐĂNG XUẤT ---
    public function logout() {
        // Chỉ xóa session của khách hàng
        unset($_SESSION['customer_id']);
        unset($_SESSION['customer_name']);
        unset($_SESSION['customer_email']);
        
        header('Location: index.php?page=home');
        exit;
    }
}
?>