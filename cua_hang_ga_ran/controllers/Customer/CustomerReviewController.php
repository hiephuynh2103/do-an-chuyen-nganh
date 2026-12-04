<?php
require_once 'models/Review.php';

class CustomerReviewController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    private function checkAuth()
    {
        if (!isset($_SESSION['customer_id'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để tiếp tục.';
            header('Location: index.php?page=customer_login');
            exit;
        }
    }

    public function submit()
    {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=profile');
            exit;
        }

        $customerId = (int)($_SESSION['customer_id'] ?? 0);
        $orderId = (int)($_POST['id_don_hang'] ?? 0);
        $productId = (int)($_POST['id_san_pham'] ?? 0);
        $comboId = (int)($_POST['id_combo'] ?? 0);
        $rating = (int)($_POST['so_sao'] ?? 0);
        $content = trim($_POST['noi_dung'] ?? '');

        if ($orderId <= 0) {
            $_SESSION['error'] = 'Thiếu mã đơn hàng để gửi đánh giá.';
            header('Location: index.php?page=profile');
            exit;
        }

        if ($rating < 1 || $rating > 5) {
            $_SESSION['error'] = 'Vui lòng chọn số sao hợp lệ.';
            header('Location: index.php?page=order_detail&id=' . $orderId);
            exit;
        }

        if ($content === '') {
            $_SESSION['error'] = 'Vui lòng nhập nội dung đánh giá.';
            header('Location: index.php?page=order_detail&id=' . $orderId);
            exit;
        }

        if ($productId <= 0 && $comboId <= 0) {
            $_SESSION['error'] = 'Không xác định được sản phẩm hoặc combo cần đánh giá.';
            header('Location: index.php?page=order_detail&id=' . $orderId);
            exit;
        }

        $reviewModel = new Review($this->pdo);

        $alreadyReviewed = $reviewModel->checkReviewed(
            $orderId,
            $productId > 0 ? $productId : null,
            $comboId > 0 ? $comboId : null
        );

        if ($alreadyReviewed) {
            $_SESSION['error'] = 'Bạn đã đánh giá mục này rồi.';
            header('Location: index.php?page=order_detail&id=' . $orderId);
            exit;
        }

        $reviewData = [
            'id_khach_hang' => $customerId,
            'id_don_hang'   => $orderId,
            'id_san_pham'   => $productId > 0 ? $productId : null,
            'id_combo'      => $comboId > 0 ? $comboId : null,
            'so_sao'        => $rating,
            'noi_dung'      => $content,
            'hinh_anh'      => null,
            'trang_thai'    => 1,
            'ngay_danh_gia' => date('Y-m-d H:i:s'),
        ];

        if ($reviewModel->createReview($reviewData)) {
            $_SESSION['success'] = 'Gửi đánh giá thành công!';
        } else {
            $_SESSION['error'] = 'Không thể gửi đánh giá. Vui lòng thử lại.';
        }

        header('Location: index.php?page=order_detail&id=' . $orderId);
        exit;
    }
}
