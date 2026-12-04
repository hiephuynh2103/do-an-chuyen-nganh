<?php
require_once __DIR__ . '/BaseModel.php';

class News extends BaseModel
{
    public function __construct($pdo)
    {
        parent::__construct($pdo);
        $this->table_name = 'tin_tuc';
        $this->primary_key = 'id_tin_tuc';
    }

    /**
     * Lấy tất cả bài viết cho admin
     */
    public function getAll()
    {
        $sql = "SELECT tt.*, qtv.ho_ten AS ten_admin
                FROM tin_tuc tt
                LEFT JOIN quan_tri_vien qtv ON tt.id_admin = qtv.id_admin
                ORDER BY tt.ngay_dang DESC, tt.id_tin_tuc DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy tất cả bài đã đăng cho public
     */
    public function getPublished($limit = null)
    {
        $sql = "SELECT *
                FROM tin_tuc
                WHERE trang_thai = 1
                ORDER BY noi_bat DESC, ngay_dang DESC, id_tin_tuc DESC";

        if ($limit !== null) {
            $sql .= " LIMIT " . (int)$limit;
        }

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy 1 bài theo ID
     */
    public function getById($id)
    {
        $sql = "SELECT tt.*, qtv.ho_ten AS ten_admin
                FROM tin_tuc tt
                LEFT JOIN quan_tri_vien qtv ON tt.id_admin = qtv.id_admin
                WHERE tt.id_tin_tuc = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy 1 bài public theo ID
     */
    public function getPublishedById($id)
    {
        $sql = "SELECT *
                FROM tin_tuc
                WHERE id_tin_tuc = ? AND trang_thai = 1
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy 1 bài theo slug
     */
    public function getBySlug($slug)
    {
        $sql = "SELECT tt.*, qtv.ho_ten AS ten_admin
                FROM tin_tuc tt
                LEFT JOIN quan_tri_vien qtv ON tt.id_admin = qtv.id_admin
                WHERE tt.slug = ?
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy 1 bài public theo slug
     */
    public function getPublishedBySlug($slug)
    {
        $sql = "SELECT *
                FROM tin_tuc
                WHERE slug = ? AND trang_thai = 1
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Tăng lượt xem
     */
    public function incrementViews($id)
    {
        $sql = "UPDATE tin_tuc
                SET luot_xem = luot_xem + 1
                WHERE id_tin_tuc = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Kiểm tra slug đã tồn tại chưa
     */
    public function slugExists($slug, $excludeId = null)
    {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) FROM tin_tuc WHERE slug = ? AND id_tin_tuc != ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$slug, $excludeId]);
        } else {
            $sql = "SELECT COUNT(*) FROM tin_tuc WHERE slug = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$slug]);
        }

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Tạo slug duy nhất
     */
    public function makeUniqueSlug($slug, $excludeId = null)
    {
        $base = $slug;
        $counter = 1;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Chuyển tiếng Việt sang slug
     */
    public static function slugify($text)
    {
        $text = trim($text);

        $map = [
            'à' => 'a',
            'á' => 'a',
            'ạ' => 'a',
            'ả' => 'a',
            'ã' => 'a',
            'â' => 'a',
            'ầ' => 'a',
            'ấ' => 'a',
            'ậ' => 'a',
            'ẩ' => 'a',
            'ẫ' => 'a',
            'ă' => 'a',
            'ằ' => 'a',
            'ắ' => 'a',
            'ặ' => 'a',
            'ẳ' => 'a',
            'ẵ' => 'a',
            'è' => 'e',
            'é' => 'e',
            'ẹ' => 'e',
            'ẻ' => 'e',
            'ẽ' => 'e',
            'ê' => 'e',
            'ề' => 'e',
            'ế' => 'e',
            'ệ' => 'e',
            'ể' => 'e',
            'ễ' => 'e',
            'ì' => 'i',
            'í' => 'i',
            'ị' => 'i',
            'ỉ' => 'i',
            'ĩ' => 'i',
            'ò' => 'o',
            'ó' => 'o',
            'ọ' => 'o',
            'ỏ' => 'o',
            'õ' => 'o',
            'ô' => 'o',
            'ồ' => 'o',
            'ố' => 'o',
            'ộ' => 'o',
            'ổ' => 'o',
            'ỗ' => 'o',
            'ơ' => 'o',
            'ờ' => 'o',
            'ớ' => 'o',
            'ợ' => 'o',
            'ở' => 'o',
            'ỡ' => 'o',
            'ù' => 'u',
            'ú' => 'u',
            'ụ' => 'u',
            'ủ' => 'u',
            'ũ' => 'u',
            'ư' => 'u',
            'ừ' => 'u',
            'ứ' => 'u',
            'ự' => 'u',
            'ử' => 'u',
            'ữ' => 'u',
            'ỳ' => 'y',
            'ý' => 'y',
            'ỵ' => 'y',
            'ỷ' => 'y',
            'ỹ' => 'y',
            'đ' => 'd',
            'À' => 'a',
            'Á' => 'a',
            'Ạ' => 'a',
            'Ả' => 'a',
            'Ã' => 'a',
            'Â' => 'a',
            'Ầ' => 'a',
            'Ấ' => 'a',
            'Ậ' => 'a',
            'Ẩ' => 'a',
            'Ẫ' => 'a',
            'Ă' => 'a',
            'Ằ' => 'a',
            'Ắ' => 'a',
            'Ặ' => 'a',
            'Ẳ' => 'a',
            'Ẵ' => 'a',
            'È' => 'e',
            'É' => 'e',
            'Ẹ' => 'e',
            'Ẻ' => 'e',
            'Ẽ' => 'e',
            'Ê' => 'e',
            'Ề' => 'e',
            'Ế' => 'e',
            'Ệ' => 'e',
            'Ể' => 'e',
            'Ễ' => 'e',
            'Ì' => 'i',
            'Í' => 'i',
            'Ị' => 'i',
            'Ỉ' => 'i',
            'Ĩ' => 'i',
            'Ò' => 'o',
            'Ó' => 'o',
            'Ọ' => 'o',
            'Ỏ' => 'o',
            'Õ' => 'o',
            'Ô' => 'o',
            'Ồ' => 'o',
            'Ố' => 'o',
            'Ộ' => 'o',
            'Ổ' => 'o',
            'Ỗ' => 'o',
            'Ơ' => 'o',
            'Ờ' => 'o',
            'Ớ' => 'o',
            'Ợ' => 'o',
            'Ở' => 'o',
            'Ỡ' => 'o',
            'Ù' => 'u',
            'Ú' => 'u',
            'Ụ' => 'u',
            'Ủ' => 'u',
            'Ũ' => 'u',
            'Ư' => 'u',
            'Ừ' => 'u',
            'Ứ' => 'u',
            'Ự' => 'u',
            'Ử' => 'u',
            'Ữ' => 'u',
            'Ỳ' => 'y',
            'Ý' => 'y',
            'Ỵ' => 'y',
            'Ỷ' => 'y',
            'Ỹ' => 'y',
            'Đ' => 'd'
        ];

        $text = strtr($text, $map);
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
        $text = trim($text, '-');

        return $text ?: 'bai-viet';
    }
}
