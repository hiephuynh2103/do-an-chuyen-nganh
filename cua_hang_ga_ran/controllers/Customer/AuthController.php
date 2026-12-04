<?php

class CustomerAuthController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function loginForm()
    {
        global $data;
        $data['title'] = 'Đăng nhập';
        return 'views/customer/auth/login.php';
    }

    public function registerForm()
    {
        global $data;
        $data['title'] = 'Đăng ký tài khoản';
        return 'views/customer/auth/register.php';
    }

    public function handleLogin()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['mat_khau'] ?? '';

        if ($email === '' || $password === '') {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ email và mật khẩu.';
            header('Location: index.php?page=customer_login');
            exit;
        }

        $sql = "SELECT * FROM khach_hang WHERE email = ? LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$customer) {
            $_SESSION['error'] = 'Email hoặc mật khẩu không đúng.';
            header('Location: index.php?page=customer_login');
            exit;
        }

        if ((int)$customer['trang_thai'] !== 1) {
            $_SESSION['error'] = 'Tài khoản của bạn đang bị khóa.';
            header('Location: index.php?page=customer_login');
            exit;
        }

        $dbPassword = $customer['mat_khau'] ?? '';
        $isPasswordValid = false;

        if (!empty($dbPassword)) {
            if (password_verify($password, $dbPassword)) {
                $isPasswordValid = true;
            } elseif ($password === $dbPassword) {
                $isPasswordValid = true;
            }
        }

        if (!$isPasswordValid) {
            $_SESSION['error'] = 'Email hoặc mật khẩu không đúng.';
            header('Location: index.php?page=customer_login');
            exit;
        }

        $_SESSION['is_customer'] = true;
        $_SESSION['customer_id'] = $customer['id_khach_hang'];
        $_SESSION['customer_name'] = $customer['ho_ten'] ?? 'Khách hàng';
        $_SESSION['customer_email'] = $customer['email'] ?? '';
        $_SESSION['customer_phone'] = $customer['so_dien_thoai'] ?? '';
        $_SESSION['customer_rank'] = $customer['hang_thanh_vien'] ?? 'Đồng';
        $_SESSION['customer_points'] = $customer['diem_tich_luy'] ?? 0;

        $_SESSION['success'] = 'Đăng nhập thành công.';
        header('Location: index.php?page=profile');
        exit;
    }

    public function handleRegister()
    {
        $hoTen = trim($_POST['ho_ten'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $soDienThoai = trim($_POST['so_dien_thoai'] ?? '');
        $matKhau = $_POST['mat_khau'] ?? '';
        $xacNhanMatKhau = $_POST['xac_nhan_mat_khau'] ?? '';
        $gioiTinh = $_POST['gioi_tinh'] ?? null;
        $ngaySinh = $_POST['ngay_sinh'] ?? null;

        if ($hoTen === '' || $email === '' || $soDienThoai === '' || $matKhau === '' || $xacNhanMatKhau === '') {
            $_SESSION['error'] = 'Vui lòng nhập đầy đủ thông tin bắt buộc.';
            header('Location: index.php?page=register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Email không hợp lệ.';
            header('Location: index.php?page=register');
            exit;
        }

        if (strlen($matKhau) < 6) {
            $_SESSION['error'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
            header('Location: index.php?page=register');
            exit;
        }

        if ($matKhau !== $xacNhanMatKhau) {
            $_SESSION['error'] = 'Mật khẩu xác nhận không khớp.';
            header('Location: index.php?page=register');
            exit;
        }

        if ($gioiTinh === '') {
            $gioiTinh = null;
        }

        if ($ngaySinh === '') {
            $ngaySinh = null;
        }

        $checkEmail = $this->pdo->prepare("SELECT id_khach_hang FROM khach_hang WHERE email = ? LIMIT 1");
        $checkEmail->execute([$email]);

        if ($checkEmail->fetch()) {
            $_SESSION['error'] = 'Email này đã được sử dụng.';
            header('Location: index.php?page=register');
            exit;
        }

        $checkPhone = $this->pdo->prepare("SELECT id_khach_hang FROM khach_hang WHERE so_dien_thoai = ? LIMIT 1");
        $checkPhone->execute([$soDienThoai]);

        if ($checkPhone->fetch()) {
            $_SESSION['error'] = 'Số điện thoại này đã được sử dụng.';
            header('Location: index.php?page=register');
            exit;
        }

        $hashedPassword = password_hash($matKhau, PASSWORD_DEFAULT);

        $sql = "
            INSERT INTO khach_hang
            (
                ho_ten,
                email,
                so_dien_thoai,
                mat_khau,
                gioi_tinh,
                ngay_sinh,
                diem_tich_luy,
                hang_thanh_vien,
                trang_thai,
                ngay_dang_ky,
                ngay_cap_nhat
            )
            VALUES
            (
                :ho_ten,
                :email,
                :so_dien_thoai,
                :mat_khau,
                :gioi_tinh,
                :ngay_sinh,
                0,
                'Đồng',
                1,
                NOW(),
                NOW()
            )
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':ho_ten' => $hoTen,
            ':email' => $email,
            ':so_dien_thoai' => $soDienThoai,
            ':mat_khau' => $hashedPassword,
            ':gioi_tinh' => $gioiTinh,
            ':ngay_sinh' => $ngaySinh
        ]);

        $customerId = $this->pdo->lastInsertId();

        $_SESSION['is_customer'] = true;
        $_SESSION['customer_id'] = $customerId;
        $_SESSION['customer_name'] = $hoTen;
        $_SESSION['customer_email'] = $email;
        $_SESSION['customer_phone'] = $soDienThoai;
        $_SESSION['customer_rank'] = 'Đồng';
        $_SESSION['customer_points'] = 0;

        $_SESSION['success'] = 'Đăng ký tài khoản thành công.';
        header('Location: index.php?page=profile');
        exit;
    }

    public function logout()
    {
        unset(
            $_SESSION['is_customer'],
            $_SESSION['customer_id'],
            $_SESSION['customer_name'],
            $_SESSION['customer_email'],
            $_SESSION['customer_phone'],
            $_SESSION['customer_rank'],
            $_SESSION['customer_points']
        );

        $_SESSION['success'] = 'Bạn đã đăng xuất tài khoản khách hàng.';
        header('Location: index.php?page=home');
        exit;
    }

    public function requireCustomerLogin()
    {
        if (!isset($_SESSION['is_customer']) || $_SESSION['is_customer'] !== true) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để tiếp tục.';
            header('Location: index.php?page=customer_login');
            exit;
        }
    }
}
