<?php
require_once __DIR__ . '/BaseModel.php';

class Order extends BaseModel
{
    public function __construct($pdo)
    {
        parent::__construct($pdo);
        $this->table_name = 'don_hang';
        $this->primary_key = 'id_don_hang';
    }

    // =========================================================
    // 1. CHO ADMIN
    // =========================================================

    public function getAll()
    {
        $sql = "SELECT dh.*, kh.ho_ten, kh.so_dien_thoai 
                FROM {$this->table_name} dh
                LEFT JOIN khach_hang kh ON dh.id_khach_hang = kh.id_khach_hang
                ORDER BY dh.ngay_dat_hang DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT dh.*, kh.ho_ten, kh.email, kh.so_dien_thoai 
                FROM {$this->table_name} dh
                LEFT JOIN khach_hang kh ON dh.id_khach_hang = kh.id_khach_hang
                WHERE dh.{$this->primary_key} = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatus($order_id, $status)
    {
        $sql = "UPDATE {$this->table_name} 
                SET trang_thai = ? 
                WHERE {$this->primary_key} = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$status, $order_id]);
    }

    public function updatePaymentStatus($order_id, $payment_status)
    {
        $sql = "UPDATE {$this->table_name} 
                SET trang_thai_thanh_toan = ? 
                WHERE {$this->primary_key} = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$payment_status, $order_id]);
    }

    // =========================================================
    // 2. CHO CHECKOUT
    // =========================================================

    public function createAndGetId($data)
    {
        if ($this->create($data)) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }

    public function addDetail($data)
    {
        $columns = implode(", ", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        $sql = "INSERT INTO chi_tiet_don_hang ($columns) VALUES ($placeholders)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function getByCode($orderCode)
    {
        $sql = "SELECT dh.*, kh.ho_ten, kh.email
                FROM {$this->table_name} dh
                LEFT JOIN khach_hang kh ON dh.id_khach_hang = kh.id_khach_hang
                WHERE dh.ma_don_hang = ?
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$orderCode]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // =========================================================
    // 3. CHO KHÁCH HÀNG
    // =========================================================

    public function getOrdersByCustomerId($customer_id)
    {
        $sql = "SELECT * 
                FROM don_hang 
                WHERE id_khach_hang = ? 
                ORDER BY ngay_dat_hang DESC, id_don_hang DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$customer_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderByIdAndCustomer($order_id, $customer_id)
    {
        $sql = "SELECT * 
                FROM don_hang 
                WHERE id_don_hang = ? AND id_khach_hang = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$order_id, $customer_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getOrderDetails($order_id)
    {
        $sql = "SELECT ct.*, 
                       COALESCE(sp.hinh_anh_chinh, cb.hinh_anh) AS hinh_anh_hien_thi,
                       COALESCE(sp.ten_san_pham, cb.ten_combo) AS ten_hien_thi
                FROM chi_tiet_don_hang ct
                LEFT JOIN san_pham sp ON ct.id_san_pham = sp.id_san_pham
                LEFT JOIN combo cb ON ct.id_combo = cb.id_combo
                WHERE ct.id_don_hang = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$order_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =========================================================
    // 4. CHO DASHBOARD
    // =========================================================

    public function sumRevenue()
    {
        $sql = "SELECT SUM(thanh_tien) 
                FROM {$this->table_name} 
                WHERE trang_thai = 'hoan_thanh'";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchColumn() ?? 0;
    }

    public function getRecent($limit = 5)
    {
        $sql = "SELECT dh.*, kh.ho_ten 
                FROM {$this->table_name} dh
                LEFT JOIN khach_hang kh ON dh.id_khach_hang = kh.id_khach_hang
                ORDER BY dh.ngay_dat_hang DESC
                LIMIT " . (int)$limit;
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
