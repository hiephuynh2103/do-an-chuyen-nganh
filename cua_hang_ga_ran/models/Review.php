<?php
require_once __DIR__ . '/BaseModel.php';

class Review extends BaseModel
{
    public function __construct($pdo)
    {
        parent::__construct($pdo);
        $this->table_name = 'danh_gia';
        $this->primary_key = 'id_danh_gia';
    }

    /**
     * Lấy tất cả đánh giá cho admin
     */
    public function getAll()
    {
        $sql = "SELECT dg.*, 
                       COALESCE(sp.ten_san_pham, cb.ten_combo) AS ten_mon,
                       kh.ho_ten
                FROM danh_gia dg
                LEFT JOIN san_pham sp ON dg.id_san_pham = sp.id_san_pham
                LEFT JOIN combo cb ON dg.id_combo = cb.id_combo
                JOIN khach_hang kh ON dg.id_khach_hang = kh.id_khach_hang
                ORDER BY dg.ngay_danh_gia DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy chi tiết 1 đánh giá
     */
    public function getById($id)
    {
        $sql = "SELECT dg.*, 
                       COALESCE(sp.ten_san_pham, cb.ten_combo) AS ten_mon,
                       COALESCE(sp.hinh_anh_chinh, cb.hinh_anh) AS hinh_anh_mon,
                       kh.ho_ten
                FROM danh_gia dg
                LEFT JOIN san_pham sp ON dg.id_san_pham = sp.id_san_pham
                LEFT JOIN combo cb ON dg.id_combo = cb.id_combo
                JOIN khach_hang kh ON dg.id_khach_hang = kh.id_khach_hang
                WHERE dg.id_danh_gia = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy review tốt cho trang chủ
     */
    public function getGoodReviews($limit = 5)
    {
        $sql = "SELECT dg.*, 
                       COALESCE(sp.ten_san_pham, cb.ten_combo) AS ten_mon,
                       kh.ho_ten, kh.hang_thanh_vien 
                FROM danh_gia dg
                LEFT JOIN san_pham sp ON dg.id_san_pham = sp.id_san_pham
                LEFT JOIN combo cb ON dg.id_combo = cb.id_combo
                JOIN khach_hang kh ON dg.id_khach_hang = kh.id_khach_hang
                WHERE dg.trang_thai = 1 AND dg.so_sao >= 4
                ORDER BY dg.ngay_danh_gia DESC 
                LIMIT " . (int)$limit;
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Kiểm tra món/combo trong đơn đã được đánh giá chưa
     */
    public function checkReviewed($order_id, $product_id = null, $combo_id = null)
    {
        $sql = "SELECT COUNT(*) 
                FROM danh_gia 
                WHERE id_don_hang = ?";
        $params = [$order_id];

        if ($product_id) {
            $sql .= " AND id_san_pham = ?";
            $params[] = $product_id;
        } elseif ($combo_id) {
            $sql .= " AND id_combo = ?";
            $params[] = $combo_id;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Tạo đánh giá mới
     */
    public function createReview($data)
    {
        $columns = implode(", ", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        $sql = "INSERT INTO danh_gia ($columns) VALUES ($placeholders)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Lấy review public
     */
    public function getPublishedReviews($limit = null)
    {
        $sql = "SELECT dg.so_sao, dg.noi_dung, dg.ngay_danh_gia, kh.ho_ten
                FROM danh_gia dg
                JOIN khach_hang kh ON dg.id_khach_hang = kh.id_khach_hang
                WHERE dg.trang_thai = 1
                ORDER BY dg.ngay_danh_gia DESC, dg.id_danh_gia DESC";

        if ($limit !== null) {
            $sql .= " LIMIT " . (int)$limit;
        }

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Tóm tắt review public
     */
    public function getReviewSummary()
    {
        $sql = "SELECT 
                    COUNT(*) AS total_reviews,
                    COALESCE(AVG(so_sao), 0) AS avg_rating
                FROM danh_gia
                WHERE trang_thai = 1";
        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }
}
