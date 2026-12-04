<?php
// Tải Model Order
require_once 'models/Order.php';

class OrderController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Hiển thị trang Danh sách Đơn hàng
     * Được gọi bởi 'page=admin_orders'
     */
    public function list() {
        // 1. Khởi tạo Model
        $orderModel = new Order($this->pdo);

        // 2. Gọi Model để lấy tất cả đơn hàng
        $orders = $orderModel->getAll();

        // 3. Chuẩn bị dữ liệu cho View
        global $data;
        $data['orders'] = $orders;

        // 4. Trả về file "Ruột" (View)
        return 'views/admin/orders/list.php';
    }

    /**
     * Hiển thị trang Chi tiết Đơn hàng
     * Được gọi bởi 'page=admin_order_detail'
     */
    public function detail() {
        // 1. Lấy ID của đơn hàng từ URL
        $order_id = $_GET['id'] ?? 0;

        if (!$order_id) {
            // Nếu không có ID, quay về trang danh sách
            header('Location: index.php?page=admin_orders');
            exit;
        }

        // 2. Khởi tạo Model
        $orderModel = new Order($this->pdo);

        // 3. Gọi Model để lấy thông tin
        $order = $orderModel->getById($order_id);
        
        // --- SỬA LỖI TẠI ĐÂY: Đổi getItemsByOrderId thành getOrderDetails ---
        $items = $orderModel->getOrderDetails($order_id); 

        // 4. Chuẩn bị dữ liệu cho View
        global $data;
        $data['order'] = $order;
        $data['items'] = $items;

        // 5. Trả về file "Ruột" (View)
        return 'views/admin/orders/detail.php';
    }

    /**
     * Xử lý [POST] (Cập nhật trạng thái)
     * Được gọi bởi 'page=admin_order_update_status'
     */
    public function updateStatus() {
        // 1. Kiểm tra xem đây có phải là request POST không
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 2. Lấy dữ liệu từ form
            $order_id = $_POST['order_id'] ?? null;
            $status = $_POST['status'] ?? null;

            if ($order_id && $status) {
                // 3. Gọi Model để cập nhật CSDL
                $orderModel = new Order($this->pdo);
                // Dùng hàm update đa năng của BaseModel
                $orderModel->update($order_id, ['trang_thai' => $status]);
            }
            
            // 4. Quay lại trang chi tiết đơn hàng
            header('Location: index.php?page=admin_order_detail&id=' . $order_id);
            exit;
            
        } else {
            // Nếu không phải POST (truy cập trực tiếp), đá về trang danh sách
            header('Location: index.php?page=admin_orders');
            exit;
        }
    }

} // --- Hết Class ---
?>