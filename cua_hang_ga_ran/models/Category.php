<?php
require_once 'BaseModel.php';

class Category extends BaseModel {
    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->table_name = 'danh_muc';
        $this->primary_key = 'id_danh_muc';
    }
}
?>