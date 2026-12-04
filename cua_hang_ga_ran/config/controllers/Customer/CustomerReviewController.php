<?php
require_once 'models/Review.php';

class CustomerReviewController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Xử lý gửi đánh giá từ khách hàng
     * Route: index.php?page=submit_review
     */
    public function submit()
    {
        // 1. Kiểm tra đăng nhập
        if (!isset($_SESSION['customer_id'])) {
            header('Location: index.php?page=customer_login');
            exit;
        }

        // Lấy ID từ form, nếu rỗng thì chuyển thành NULL (để không bị lỗi khóa ngoại SQL)
        $productId = !empty($_POST['product_id']) ? $_POST['product_id'] : null;
        $comboId   = !empty($_POST['combo_id']) ? $_POST['combo_id'] : null;
        // -------------------------------

        // 2. Chuẩn bị dữ liệu để lưu
        $data = [
            'id_khach_hang' => $_SESSION['customer_id'],
            'id_don_hang'   => $_POST['order_id'],

            // Bây giờ biến $productId và $comboId đã được định nghĩa ở trên
            'id_san_pham'   => $productId,
            'id_combo'      => $comboId,

            'so_sao'        => $_POST['rating'],
            'noi_dung'      => $_POST['content'],
            'trang_thai'    => 1 // Hiện luôn
        ];

        // 3. Gọi Model để lưu
        $reviewModel = new Review($this->pdo);
        $reviewModel->create($data);

        // 4. Thông báo và quay lại
        $_SESSION['success'] = 'Cảm ơn bạn đã đánh giá sản phẩm!';
        header('Location: index.php?page=order_detail&id=' . $_POST['order_id']);
        exit;
    }
}
