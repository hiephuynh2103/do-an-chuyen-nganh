<?php
require_once 'BaseModel.php';

class Voucher extends BaseModel {
    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->table_name = 'voucher';
        $this->primary_key = 'id_voucher';
    }
public function getAvailableVouchers() {
        // Lấy voucher đang bật (trang_thai=1), chưa hết hạn, và còn số lượng
        $sql = "SELECT * FROM voucher 
                WHERE trang_thai = 1 
                AND ngay_ket_thuc >= CURDATE() 
                AND so_luong > da_su_dung 
                ORDER BY ngay_ket_thuc ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
}