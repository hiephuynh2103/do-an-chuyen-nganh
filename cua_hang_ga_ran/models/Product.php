<?php
require_once 'BaseModel.php';

class Product extends BaseModel
{
    public function __construct($pdo)
    {
        parent::__construct($pdo);
        $this->table_name = 'san_pham';
        $this->primary_key = 'id_san_pham';
    }

    public function getAll()
    {
        $sql = 'SELECT sp.*, dm.ten_danh_muc 
                FROM san_pham sp
                LEFT JOIN danh_muc dm ON sp.id_danh_muc = dm.id_danh_muc
                ORDER BY sp.id_san_pham DESC';

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
