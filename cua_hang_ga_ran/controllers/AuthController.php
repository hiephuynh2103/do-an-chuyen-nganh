<?php
require_once 'models/User.php';

class AuthController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function loginForm()
    {
        return 'views/admin/login.php';
    }

    public function handleLogin()
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new User($this->pdo);
        $admin = $userModel->findOneBy('ten_dang_nhap', $username);

        if ($admin && $admin['trang_thai'] == 1 && password_verify($password, $admin['mat_khau'])) {
            $_SESSION['user_id'] = $admin['id_admin'];
            $_SESSION['username'] = $admin['ten_dang_nhap'];
            $_SESSION['is_admin'] = true;
            $_SESSION['role'] = $admin['vai_tro'];

            header('Location: index.php?page=admin_dashboard');
            exit;
        }

        $_SESSION['login_error'] = 'Tên đăng nhập, mật khẩu không đúng hoặc tài khoản đã bị khóa.';
        header('Location: index.php?page=login');
        exit;
    }

    public function logout()
    {
        session_unset();
        session_destroy();

        header('Location: index.php?page=login');
        exit;
    }
}
