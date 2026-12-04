<?php
require_once 'models/Review.php';

class ReviewController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function list()
    {
        $reviewModel = new Review($this->pdo);

        global $data;
        $data['reviews'] = $reviewModel->getAll();
        $data['title'] = 'Quản lý đánh giá';

        return 'views/admin/reviews/list.php';
    }

    public function detail()
    {
        $id = $_GET['id'] ?? 0;

        if (!$id) {
            header('Location: index.php?page=admin_reviews');
            exit;
        }

        $reviewModel = new Review($this->pdo);
        $review = $reviewModel->getById($id);

        if (!$review) {
            header('Location: index.php?page=admin_reviews');
            exit;
        }

        global $data;
        $data['review'] = $review;
        $data['title'] = 'Chi tiết đánh giá';

        return 'views/admin/reviews/detail.php';
    }

    public function updateStatus()
    {
        $id = $_GET['id'] ?? 0;
        $status = $_GET['status'] ?? null;

        if ($id !== 0 && $status !== null) {
            $reviewModel = new Review($this->pdo);
            $reviewModel->update($id, ['trang_thai' => (int)$status]);
        }

        header('Location: index.php?page=admin_review_detail&id=' . (int)$id);
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? 0;

        if ($id) {
            $reviewModel = new Review($this->pdo);
            $reviewModel->delete($id);
        }

        header('Location: index.php?page=admin_reviews');
        exit;
    }
}
