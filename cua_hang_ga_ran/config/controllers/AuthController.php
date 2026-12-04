<?php
require_once 'models/User.php';

class AuthController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function loginForm() {
        return 'views/admin/login.php'; 
    }

    public function handleLogin() {
        // 1. Lấy dữ liệu từ form
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User($this->pdo);
        
        
        $admin = $userModel->findOneBy('ten_dang_nhap', $username);

        // 3. Kiểm tra đăng nhập kỹ càng hơn
        // Điều kiện:
        // - $admin: Tài khoản phải tồn tại
        // - $admin['trang_thai'] == 1: Tài khoản phải đang hoạt động (không bị khóa)
        // - password_verify: Mật khẩu phải khớp
        if ($admin && $admin['trang_thai'] == 1 && password_verify($password, $admin['mat_khau'])) {
            
            // --- Đăng nhập thành công ---
            $_SESSION['user_id'] = $admin['id_admin'];
            $_SESSION['username'] = $admin['ten_dang_nhap'];
            $_SESSION['is_admin'] = true;
            $_SESSION['role'] = $admin['vai_tro']; // Lưu thêm vai trò (Admin/Nhân viên)

            header('Location: index.php?page=admin_dashboard');
            exit;
        } else {
            // --- Đăng nhập thất bại ---
            $_SESSION['login_error'] = 'Tên đăng nhập, mật khẩu không đúng hoặc tài khoản đã bị khóa.';
            header('Location: index.php?page=login');
            exit;
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
}