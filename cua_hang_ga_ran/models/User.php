<?php
require_once 'BaseModel.php';

class User extends BaseModel {
    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->table_name = 'quan_tri_vien';
        $this->primary_key = 'id_admin';
    }

    // Hàm riêng: Đếm khách hàng (Vì BaseModel chỉ đếm được bảng quan_tri_vien thôi)
    public function countCustomers() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM khach_hang WHERE trang_thai = 1");
        return $stmt->fetchColumn() ?? 0;
    }
    
    public function findLoginUser($username) {
        $stmt = $this->pdo->prepare('SELECT * FROM quan_tri_vien WHERE ten_dang_nhap = ? AND trang_thai = 1');
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>