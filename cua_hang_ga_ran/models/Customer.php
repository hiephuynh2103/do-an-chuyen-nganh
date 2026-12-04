<?php
require_once __DIR__ . '/BaseModel.php';

class Customer extends BaseModel
{
    public function __construct($pdo)
    {
        parent::__construct($pdo);
        $this->table_name = 'khach_hang';
        $this->primary_key = 'id_khach_hang';
    }

    public function getAddressesByCustomerId($customer_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT * 
            FROM dia_chi_khach_hang 
            WHERE id_khach_hang = ? 
            ORDER BY mac_dinh DESC, id_dia_chi DESC
        ");
        $stmt->execute([$customer_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByEmail($email)
    {
        $stmt = $this->pdo->prepare("
            SELECT * 
            FROM khach_hang 
            WHERE email = ? 
            LIMIT 1
        ");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function emailExists($email, $excludeId = null)
    {
        if ($excludeId) {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) 
                FROM khach_hang 
                WHERE email = ? AND id_khach_hang != ?
            ");
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) 
                FROM khach_hang 
                WHERE email = ?
            ");
            $stmt->execute([$email]);
        }

        return (int)$stmt->fetchColumn() > 0;
    }

    public function findByPhone($phone, $excludeId = null)
    {
        if ($excludeId) {
            $stmt = $this->pdo->prepare("
                SELECT * 
                FROM khach_hang 
                WHERE so_dien_thoai = ? AND id_khach_hang != ?
                LIMIT 1
            ");
            $stmt->execute([$phone, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("
                SELECT * 
                FROM khach_hang 
                WHERE so_dien_thoai = ?
                LIMIT 1
            ");
            $stmt->execute([$phone]);
        }

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addPoints($customer_id, $total_money)
    {
        $customer = $this->getById($customer_id);
        if (!$customer) {
            return false;
        }

        $points_added = floor((float)$total_money / 10000);
        $new_points = (int)($customer['diem_tich_luy'] ?? 0) + $points_added;

        $new_rank = 'Đồng';
        if ($new_points >= 2000) {
            $new_rank = 'Kim Cương';
        } elseif ($new_points >= 500) {
            $new_rank = 'Vàng';
        } elseif ($new_points >= 100) {
            $new_rank = 'Bạc';
        }

        $sql = "
            UPDATE khach_hang 
            SET diem_tich_luy = ?, hang_thanh_vien = ?
            WHERE id_khach_hang = ?
        ";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$new_points, $new_rank, $customer_id]);
    }
    public function getAllForAdmin()
    {
        $sql = "SELECT 
                kh.*,
                kh.hang_thanh_vien,
                kh.diem_tich_luy,
                COALESCE(kh.ngay_tao, kh.created_at, kh.ngay_dang_ky) AS ngay_tao_hien_thi
            FROM khach_hang kh
            ORDER BY kh.id_khach_hang DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByIdForAdmin($id)
    {
        $sql = "SELECT 
                kh.*,
                kh.hang_thanh_vien,
                kh.diem_tich_luy,
                COALESCE(kh.ngay_tao, kh.created_at, kh.ngay_dang_ky) AS ngay_tao_hien_thi
            FROM khach_hang kh
            WHERE kh.id_khach_hang = ?
            LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
