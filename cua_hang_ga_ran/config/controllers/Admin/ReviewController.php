<?php
require_once 'models/Review.php';

class ReviewController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * [GET] Hiển thị danh sách đánh giá
     */
    public function list() {
        $reviewModel = new Review($this->pdo);
        global $data;
        $data['reviews'] = $reviewModel->getAll();
        return 'views/admin/reviews/list.php';
    }

    /**
     * [GET] Hiển thị chi tiết một đánh giá
     * (HÀM BẠN ĐANG BỊ THIẾU LÀ HÀM NÀY)
     */
    public function detail() {
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            header('Location: index.php?page=admin_reviews');
            exit;
        }

        $reviewModel = new Review($this->pdo);
        global $data;
        $data['review'] = $reviewModel->getById($id);
        
        return 'views/admin/reviews/detail.php';
    }


    /**
     * [GET] Cập nhật trạng thái (Duyệt / Ẩn)
     */
  public function updateStatus() {
        $id = $_GET['id'] ?? 0;
        $status = $_GET['status'] ?? 0; 

        if ($id) {
            $reviewModel = new Review($this->pdo);
            $reviewModel->update($id, ['trang_thai' => $status]);
        }
        
        header('Location: index.php?page=admin_reviews');
        exit;
    }

    /**
     * [GET] Xử lý xóa
     */
    public function delete() {
        if (isset($_GET['id'])) {
            $reviewModel = new Review($this->pdo);
            $reviewModel->delete($_GET['id']);
        }
        header('Location: index.php?page=admin_reviews');
        exit;
    }
}
?>