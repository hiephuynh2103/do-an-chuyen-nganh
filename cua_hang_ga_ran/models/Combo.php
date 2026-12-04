<?php
require_once 'BaseModel.php';

class Combo extends BaseModel {
    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->table_name = 'combo';
        $this->primary_key = 'id_combo';
    }

    // Hàm riêng: Lấy chi tiết combo (JOIN bảng chi_tiet_combo)
    public function getItemsByComboId($combo_id) {
        $sql = 'SELECT ctc.*, sp.ten_san_pham 
                FROM chi_tiet_combo ctc
                JOIN san_pham sp ON ctc.id_san_pham = sp.id_san_pham
                WHERE ctc.id_combo = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$combo_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Hàm riêng: Xóa chi tiết combo (bảng phụ)
    public function clearItems($combo_id) {
        $stmt = $this->pdo->prepare('DELETE FROM chi_tiet_combo WHERE id_combo = ?');
        return $stmt->execute([$combo_id]);
    }

    // Hàm riêng: Thêm chi tiết combo (bảng phụ)
    public function addItem($combo_id, $product_id, $so_luong) {
        $sql = 'INSERT INTO chi_tiet_combo (id_combo, id_san_pham, so_luong) VALUES (?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$combo_id, $product_id, $so_luong]);
    }
}
?>