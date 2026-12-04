<?php
// Dùng model 'User' (đã kế thừa BaseModel)
require_once 'models/User.php';

class AdminUserController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * [GET] Hiển thị danh sách admin
     */
    public function list() {
        $userModel = new User($this->pdo);
        global $data;
        // SỬA: Dùng getAll() thay vì getAllAdmins()
        $data['admins'] = $userModel->getAll(); 
        return 'views/admin/admins/list.php';
    }

    /**
     * [GET] Hiển thị form thêm/sửa
     */
    public function form() {
        global $data;
        $data['admin_user'] = null; 

        if (isset($_GET['id'])) {
            $userModel = new User($this->pdo);
            // SỬA: Dùng getById() thay vì getAdminById()
            $data['admin_user'] = $userModel->getById($_GET['id']);
        }
        
        return 'views/admin/admins/form.php';
    }

    /**
     * [POST] Xử lý lưu (Thêm mới hoặc Cập nhật)
     */
    public function save() {
        $userModel = new User($this->pdo);
        $id = $_POST['id_admin'] ?? null;

        // Chuẩn bị mảng data (Khớp tên cột trong CSDL)
        $data = [
            'ten_dang_nhap' => $_POST['ten_dang_nhap'],
            'ho_ten'        => $_POST['ho_ten'],
            'email'         => $_POST['email'],
            'so_dien_thoai' => $_POST['so_dien_thoai'] ?? null,
            'vai_tro'       => $_POST['vai_tro'],
            'trang_thai'    => $_POST['trang_thai'] ?? 0,
            'mat_khau'      => $_POST['mat_khau'] 
        ];

        if ($id) {
            // --- CẬP NHẬT ---
            
            // Xử lý mật khẩu khi cập nhật:
            // Nếu ô mật khẩu bỏ trống => Xóa key 'mat_khau' khỏi mảng data (để BaseModel không ghi đè thành rỗng)
            if (empty($data['mat_khau'])) {
                unset($data['mat_khau']);
            } else {
                // Nếu có nhập, thì hash mật khẩu mới
                $data['mat_khau'] = password_hash($data['mat_khau'], PASSWORD_DEFAULT);
            }

            // SỬA: Dùng update() thay vì updateAdmin()
            $userModel->update($id, $data);

        } else {
            // --- THÊM MỚI ---
            
            // Mật khẩu là bắt buộc
            if (empty($data['mat_khau'])) {
                 $_SESSION['form_error'] = 'Mật khẩu là bắt buộc khi tạo tài khoản mới.';
                 header('Location: index.php?page=admin_users_form');
                 exit;
            }
            
            // Hash mật khẩu
            $data['mat_khau'] = password_hash($data['mat_khau'], PASSWORD_DEFAULT);
            
            // SỬA: Dùng create() thay vì createAdmin()
            $userModel->create($data);
        }

        header('Location: index.php?page=admin_users');
        exit;
    }

    /**
     * [GET] Xử lý xóa
     */
    public function delete() {
        $id = $_GET['id'] ?? 0;
        
        // Ngăn admin tự xóa chính mình
        if ($id == $_SESSION['user_id']) {
            // (Có thể thêm thông báo lỗi vào session ở đây nếu muốn)
        } elseif ($id) {
            $userModel = new User($this->pdo);
            // SỬA: Dùng delete() thay vì deleteAdmin()
            $userModel->delete($id);
        }
        
        header('Location: index.php?page=admin_users');
        exit;
    }
}
?>