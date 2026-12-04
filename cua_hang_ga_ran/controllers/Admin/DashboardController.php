<?php
// Tải các Model cần thiết cho Dashboard
require_once 'models/Order.php';
require_once 'models/Product.php';
require_once 'models/User.php';

class DashboardController {
    private $pdo;

    // Nhận kết nối CSDL ($pdo) từ file index.php
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Hiển thị trang Dashboard
     * Hàm này được gọi bởi 'page=admin_dashboard' trong index.php
     */
    public function index() {
        // 1. Khởi tạo các Model
        $orderModel = new Order($this->pdo);
        $productModel = new Product($this->pdo);
        $userModel = new User($this->pdo);

        // 2. Gọi Model để lấy số liệu thống kê
        // (Bạn sẽ cần tạo các hàm này trong Model)
        $totalRevenue = $orderModel->sumRevenue();
        $totalOrders = $orderModel->countAll();
        $totalProducts = $productModel->countAll();
        $totalUsers = $userModel->countCustomers();
        
        // Lấy 5 đơn hàng mới nhất
        $recentOrders = $orderModel->getRecent(5); 

        // 3. Chuẩn bị dữ liệu để truyền ra View
        // (Sử dụng biến $data toàn cục đã khai báo trong index.php)
        global $data;
        $data['totalRevenue'] = $totalRevenue;
        $data['totalOrders'] = $totalOrders;
        $data['totalProducts'] = $totalProducts;
        $data['totalUsers'] = $totalUsers;
        $data['recentOrders'] = $recentOrders;

        // 4. Trả về tên file "Ruột" (View)
        return 'views/admin/dashboard.php';
    }
}