<?php

/**
 * TẬP TIN TRUNG TÂM ĐIỀU KHIỂN (FRONT CONTROLLER)
 * Tất cả request đều đi qua file này.
 */

// --- 1. KHỞI TẠO & CẤU HÌNH ---

// Bật hiển thị lỗi (dùng khi lập trình, tắt khi public)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Bắt đầu session để xử lý đăng nhập
session_start();

// Tải file kết nối CSDL
require_once 'models/database.php';

// Lấy kết nối PDO (Singleton)
$pdo = database::getConnection();


// --- 2. BỘ ĐỊNH TUYẾN (ROUTER) ---

// Lấy trang yêu cầu từ URL (ví dụ: index.php?page=admin_dashboard)
// Nếu không có, mặc định là trang 'login'
$page = $_GET['page'] ?? 'home';

// Tải Controller xác thực (luôn cần)
require_once 'controllers/AuthController.php';
$authController = new AuthController($pdo);


// --- 3. BẢO VỆ (KIỂM TRA ĐĂNG NHẬP) ---

// Danh sách các trang CÔNG KHAI
$public_pages = [
    'home',
    'menu',
    'cart_view',
    'cart_add',
    'cart_remove',
    'cart_update',

    'login',
    'handle_login',
    'logout',

    'admin',
    'news',
    'news_detail',
    'reviews',

    'checkout',
    'checkout_apply_voucher',
    'checkout_remove_voucher',
    'checkout_process',
    'order_success',
    'momo_return',

    'customer_login',
    'handle_customer_login',
    'register',
    'handle_register',
    'customer_logout',
];

// Các trang yêu cầu đăng nhập CUSTOMER
$customer_private_pages = [
    'profile',
    'profile_update_info',
    'profile_change_pass',
    'order_detail',
    'submit_review',
];

// Các trang yêu cầu đăng nhập ADMIN
$isAdminPage = str_starts_with($page, 'admin_');

// Nếu là trang admin -> bắt đăng nhập admin
if ($isAdminPage) {
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        header('Location: index.php?page=login');
        exit;
    }
}

// Nếu là trang customer private -> bắt đăng nhập customer
if (in_array($page, $customer_private_pages, true)) {
    if (!isset($_SESSION['is_customer']) || $_SESSION['is_customer'] !== true) {
        $_SESSION['error'] = 'Vui lòng đăng nhập để tiếp tục.';
        header('Location: index.php?page=customer_login');
        exit;
    }
}


// --- 4. GỌI CONTROLLER TƯƠNG ỨNG ---

$viewFile = ''; // Biến chứa tên file "Ruột" (View)
$layoutFile = 'views/layouts/admin.php'; // Mặc định là layout admin
$data = []; // Mảng chứa dữ liệu (Controller sẽ nhồi vào)

switch ($page) {

    // FNB_CUSTOMER_CHAT_ROUTES
    case 'admin_customer_support':
        require_once __DIR__ . '/controllers/CustomerChatController.php';
        $viewFile = (new CustomerChatController($pdo))->index();
        break;
    case 'admin_customer_support_api':
    case 'customer_support_api':
        require_once __DIR__ . '/controllers/CustomerChatController.php';
        (new CustomerChatController($pdo))->api($page === 'admin_customer_support_api');
        exit;


    // FNB_OPS_ASSISTANT_ROUTES
    case 'admin_ops_assistant':
        require_once __DIR__ . '/controllers/Admin/OpsAssistantController.php';
        $viewFile = (new OpsAssistantController($pdo))->index();
        break;
    case 'admin_ops_assistant_api':
        require_once __DIR__ . '/controllers/Admin/OpsAssistantController.php';
        (new OpsAssistantController($pdo))->api();
        exit;


    // FNB_BUSINESS_ASSISTANT_ROUTE
    case 'admin_analytics_ai':
        require_once 'controllers/Admin/BusinessAssistantController.php';
        $controller = new BusinessAssistantController();
        $controller->ask();
        break;


    // FNB_ANALYTICS_ROUTES
    case 'admin_analytics':
        require_once 'controllers/Admin/AnalyticsController.php';
        $controller = new AnalyticsController();
        $viewFile = $controller->index();
        break;
    case 'admin_analytics_data':
        require_once 'controllers/Admin/AnalyticsController.php';
        $controller = new AnalyticsController();
        $controller->data();
        break;


    // FNB_PIPELINE_MONITOR_ROUTES
    case 'admin_pipeline':
        require_once 'controllers/Admin/PipelineController.php';
        $controller = new PipelineController();
        $viewFile = $controller->index();
        break;
    case 'admin_pipeline_status':
        require_once 'controllers/Admin/PipelineController.php';
        $controller = new PipelineController();
        $controller->status();
        break;

    // ==================== TRANG PUBLIC (KHÁCH HÀNG) ==================

    // --- 1. TRANG CHỦ & MENU ---
    case 'home':
        require_once 'controllers/Customer/HomeController.php';
        $controller = new HomeController($pdo);
        $viewFile = $controller->index();
        $layoutFile = 'views/layouts/customer.php';
        break;
    //==news==
    case 'news':
        require_once 'controllers/Customer/NewsController.php';
        $controller = new CustomerNewsController($pdo);
        $viewFile = $controller->index();
        $layoutFile = 'views/layouts/customer.php';
        break;

    case 'news_detail':
        require_once 'controllers/Customer/NewsController.php';
        $controller = new CustomerNewsController($pdo);
        $viewFile = $controller->detail();
        $layoutFile = 'views/layouts/customer.php';
        break;
    //== ĐÁNH GIÁ SẢN PHẨM ==
    case 'reviews':
        require_once 'controllers/Customer/ReviewPageController.php';
        $controller = new ReviewPageController($pdo);
        $viewFile = $controller->index();
        $layoutFile = 'views/layouts/customer.php';
        break;
    // ===TRANG MENU===
    case 'menu':
        require_once 'controllers/Customer/HomeController.php';
        $controller = new HomeController($pdo);
        $viewFile = $controller->index();
        $layoutFile = 'views/layouts/customer.php';
        break;
    // === TRANG CÁ NHÂN (PROFILE) ===
    case 'profile':
        require_once 'controllers/Customer/ProfileController.php';
        $controller = new ProfileController($pdo);
        $viewFile = $controller->index();
        $layoutFile = 'views/layouts/customer.php';
        break;

    case 'profile_update_info':
        require_once 'controllers/Customer/ProfileController.php';
        $controller = new ProfileController($pdo);
        $controller->updateInfo();
        break;

    case 'profile_change_pass':
        require_once 'controllers/Customer/ProfileController.php';
        $controller = new ProfileController($pdo);
        $controller->changePassword();
        break;
    //== ĐÁNH GIÁ SẢN PHẨM ==
    case 'order_detail': // Xem chi tiết đơn hàng
        require_once 'controllers/Customer/ProfileController.php';
        $controller = new ProfileController($pdo);
        $viewFile = $controller->orderDetail();
        $layoutFile = 'views/layouts/customer.php';
        break;

    case 'submit_review': // Gửi đánh giá
        require_once 'controllers/Customer/CustomerReviewController.php';
        $controller = new CustomerReviewController($pdo);
        $controller->submit();
        break;
    //=== Tin Tức===
    // === LỊCH SỬ ĐƠN HÀNG ===
    case 'order_history':
        // Vì trang lịch sử đã gộp vào Profile, ta chuyển hướng khách về đó luôn
        header('Location: index.php?page=profile#orders');
        exit;

    case 'order_detail':
        require_once 'controllers/Customer/ProfileController.php';
        $controller = new ProfileController($pdo);
        $viewFile = $controller->orderDetail();
        $layoutFile = 'views/layouts/customer.php';
        break;
    // --- 2. TÀI KHOẢN KHÁCH HÀNG (AUTH) ---
    case 'customer_login': // Form đăng nhập
        require_once 'controllers/Customer/AuthController.php';
        $controller = new CustomerAuthController($pdo);
        $viewFile = $controller->loginForm();
        $layoutFile = 'views/layouts/customer.php';
        break;

    case 'handle_customer_login': // Xử lý đăng nhập
        require_once 'controllers/Customer/AuthController.php';
        $controller = new CustomerAuthController($pdo);
        $controller->handleLogin();
        break;

    case 'register': // Form đăng ký
        require_once 'controllers/Customer/AuthController.php';
        $controller = new CustomerAuthController($pdo);
        $viewFile = $controller->registerForm();
        $layoutFile = 'views/layouts/customer.php';
        break;

    case 'handle_register': // Xử lý đăng ký
        require_once 'controllers/Customer/AuthController.php';
        $controller = new CustomerAuthController($pdo);
        $controller->handleRegister();
        break;

    case 'customer_logout': // Đăng xuất
        require_once 'controllers/Customer/AuthController.php';
        $controller = new CustomerAuthController($pdo);
        $controller->logout();
        break;

    // --- 3. GIỎ HÀNG (CART) ---
    case 'cart_view':
        require_once 'controllers/Customer/CartController.php';
        $controller = new CartController($pdo);
        $viewFile = $controller->view();
        $layoutFile = 'views/layouts/customer.php';
        break;

    case 'cart_add':
        require_once 'controllers/Customer/CartController.php';
        $controller = new CartController($pdo);
        $controller->add(); // Tự redirect
        break;

    case 'cart_update':
        require_once 'controllers/Customer/CartController.php';
        $controller = new CartController($pdo);
        $controller->update(); // Tự redirect
        break;

    case 'cart_remove':
        require_once 'controllers/Customer/CartController.php';
        $controller = new CartController($pdo);
        $controller->remove(); // Tự redirect
        break;

    // --- 4. THANH TOÁN & ĐẶT HÀNG (CHECKOUT) ---
    case 'checkout': // Trang thanh toán
        require_once 'controllers/Customer/CheckoutController.php';
        $controller = new CheckoutController($pdo);
        $viewFile = $controller->index();
        $layoutFile = 'views/layouts/customer.php';
        break;

    case 'checkout_apply_voucher': // Áp dụng mã giảm giá
        require_once 'controllers/Customer/CheckoutController.php';
        $controller = new CheckoutController($pdo);
        $controller->applyVoucher();
        break;

    case 'checkout_remove_voucher': // Hủy mã giảm giá
        require_once 'controllers/Customer/CheckoutController.php';
        $controller = new CheckoutController($pdo);
        $controller->removeVoucher();
        break;

    case 'checkout_process': // Xử lý đặt hàng (COD hoặc chuyển hướng Momo)
        require_once 'controllers/Customer/CheckoutController.php';
        $controller = new CheckoutController($pdo);
        $controller->process();
        break;
    case 'order_success':
        require_once 'controllers/Customer/CheckoutController.php';
        $controller = new CheckoutController($pdo);
        $viewFile = $controller->success();
        $layoutFile = 'views/layouts/customer.php';
        break;

    case 'momo_return': // Xử lý khi Momo trả về (Thanh toán xong)
        require_once 'controllers/Customer/CheckoutController.php';
        $controller = new CheckoutController($pdo);
        $controller->momoReturn();
        break;

    // --- 5. QUẢN TRỊ VIÊN (ADMIN LOGIN - GIỮ NGUYÊN ĐỂ TRÁNH LỖI) ---
    // (Những case này dùng cho trang login của Admin, không dùng layout khách)
    case 'login':
        $viewFile = $authController->loginForm(); // Dùng Admin AuthController
        $layoutFile = null; // Tắt layout
        break;

    case 'handle_login':
        $authController->handleLogin();
        break;

    case 'logout':
        $authController->logout();
        break;
    //===============================TRANG ADMIN=========================================//
    // === Trang Dashboard ===
    case 'admin_dashboard':
        require_once 'controllers/Admin/DashboardController.php';
        $controller = new DashboardController($pdo);
        $viewFile = $controller->index();
        break;
    //----Tin tức----
    case 'admin_news':
        require_once 'controllers/Admin/NewsController.php';
        $controller = new NewsController($pdo);
        $viewFile = $controller->index();
        break;

    case 'admin_news_form':
        require_once 'controllers/Admin/NewsController.php';
        $controller = new NewsController($pdo);
        $viewFile = $controller->form();
        break;

    case 'admin_news_save':
        require_once 'controllers/Admin/NewsController.php';
        $controller = new NewsController($pdo);
        $controller->save();
        break;

    case 'admin_news_delete':
        require_once 'controllers/Admin/NewsController.php';
        $controller = new NewsController($pdo);
        $controller->delete();
        break;

    // === XỬ LÝ ĐƯỜNG DẪN TẮT 'ADMIN' ===
    case 'admin':
        if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
            // Đã đăng nhập -> Vào Dashboard
            header('Location: index.php?page=admin_dashboard');
        } else {
            // Chưa đăng nhập -> Vào trang Login
            header('Location: index.php?page=login');
        }
        exit;
        break;
    // === Trang Products  ===
    case 'admin_products':
        require_once 'controllers/Admin/ProductController.php';
        $controller = new ProductController($pdo);
        $viewFile = $controller->list();
        break;

    case 'admin_products_form': // Hiển thị form (Add/Edit)
        require_once 'controllers/Admin/ProductController.php';
        $controller = new ProductController($pdo);
        $viewFile = $controller->form();
        break;

    case 'admin_products_save': // Xử lý [POST] (Thêm/Sửa)
        require_once 'controllers/Admin/ProductController.php';
        $controller = new ProductController($pdo);
        $controller->save(); // Tự động redirect
        break;

    case 'admin_products_delete': // Xử lý [GET] (Xóa)
        require_once 'controllers/Admin/ProductController.php';
        $controller = new ProductController($pdo);
        $controller->delete(); // Tự động redirect
        break;

    // === Trang Orders ===
    case 'admin_orders':
        require_once 'controllers/Admin/OrderController.php';
        $controller = new OrderController($pdo);
        $viewFile = $controller->list();
        break;

    case 'admin_order_detail': // Xem chi tiết
        require_once 'controllers/Admin/OrderController.php';
        $controller = new OrderController($pdo);
        $viewFile = $controller->detail();
        break;

    case 'admin_order_update_status': // Xử lý [POST] (Cập nhật trạng thái)
        require_once 'controllers/Admin/OrderController.php';
        $controller = new OrderController($pdo);
        $controller->updateStatus(); // Tự động redirect
        break;
    // === Trang Categories  ===
    case 'admin_categories':
        require_once 'controllers/Admin/CategoryController.php';
        $controller = new CategoryController($pdo);
        $viewFile = $controller->list();
        break;

    case 'admin_categories_form':
        require_once 'controllers/Admin/CategoryController.php';
        $controller = new CategoryController($pdo);
        $viewFile = $controller->form();
        break;

    case 'admin_categories_save':
        require_once 'controllers/Admin/CategoryController.php';
        $controller = new CategoryController($pdo);
        $controller->save(); // Tự redirect
        break;

    case 'admin_categories_delete':
        require_once 'controllers/Admin/CategoryController.php';
        $controller = new CategoryController($pdo);
        $controller->delete(); // Tự redirect
        break;
    // === Trang Combo ===
    case 'admin_combos':
        require_once 'controllers/Admin/ComboController.php';
        $controller = new ComboController($pdo);
        $viewFile = $controller->list();
        break;

    case 'admin_combos_form':
        require_once 'controllers/Admin/ComboController.php';
        $controller = new ComboController($pdo);
        $viewFile = $controller->form();
        break;

    case 'admin_combos_save':
        require_once 'controllers/Admin/ComboController.php';
        $controller = new ComboController($pdo);
        $controller->save(); // Tự redirect
        break;

    case 'admin_combos_delete':
        require_once 'controllers/Admin/ComboController.php';
        $controller = new ComboController($pdo);
        $controller->delete(); // Tự redirect
        break;
    // === Trang Customers  ===
    case 'admin_customers':
        require_once 'controllers/Admin/CustomerController.php';
        $controller = new CustomerController($pdo);
        $viewFile = $controller->list();
        break;

    case 'admin_customer_detail':
        require_once 'controllers/Admin/CustomerController.php';
        $controller = new CustomerController($pdo);
        $viewFile = $controller->detail();
        break;

    case 'admin_customer_status':
        require_once 'controllers/Admin/CustomerController.php';
        $controller = new CustomerController($pdo);
        $controller->updateStatus(); // Tự redirect
        break;
    // === Trang Vouchers ===
    case 'admin_vouchers':
        require_once 'controllers/Admin/VoucherController.php';
        $controller = new VoucherController($pdo);
        $viewFile = $controller->list();
        break;

    case 'admin_vouchers_form':
        require_once 'controllers/Admin/VoucherController.php';
        $controller = new VoucherController($pdo);
        $viewFile = $controller->form();
        break;

    case 'admin_vouchers_save':
        require_once 'controllers/Admin/VoucherController.php';
        $controller = new VoucherController($pdo);
        $controller->save(); // Tự redirect
        break;

    case 'admin_vouchers_delete':
        require_once 'controllers/Admin/VoucherController.php';
        $controller = new VoucherController($pdo);
        $controller->delete(); // Tự redirect
        break;
    // === Trang Reviews (ĐÁNH GIÁ) ===
    case 'admin_reviews':
        require_once 'controllers/Admin/ReviewController.php';
        $controller = new ReviewController($pdo);
        $viewFile = $controller->list();
        break;
    case 'admin_review_detail':
        require_once 'controllers/Admin/ReviewController.php';
        $controller = new ReviewController($pdo);
        $viewFile = $controller->detail();
        break;
    case 'admin_review_status':
        require_once 'controllers/Admin/ReviewController.php';
        $controller = new ReviewController($pdo);
        $controller->updateStatus();
        break;
    case 'admin_review_delete':
        require_once 'controllers/Admin/ReviewController.php';
        $controller = new ReviewController($pdo);
        $controller->delete();
        break;
    // === Trang Admin Users ===
    case 'admin_users':
        require_once 'controllers/Admin/AdminUserController.php';
        $controller = new AdminUserController($pdo);
        $viewFile = $controller->list();
        break;

    case 'admin_users_form':
        require_once 'controllers/Admin/AdminUserController.php';
        $controller = new AdminUserController($pdo);
        $viewFile = $controller->form();
        break;

    case 'admin_users_save':
        require_once 'controllers/Admin/AdminUserController.php';
        $controller = new AdminUserController($pdo);
        $controller->save(); // Tự redirect
        break;

    case 'admin_users_delete':
        require_once 'controllers/Admin/AdminUserController.php';
        $controller = new AdminUserController($pdo);
        $controller->delete(); // Tự redirect
        break;
    // === POS (Giỏ Hàng) ===
    case 'admin_pos':
        require_once 'controllers/Admin/POSController.php';
        $controller = new POSController($pdo);
        $viewFile = $controller->index();
        break;
    case 'admin_pos_add':
        require_once 'controllers/Admin/POSController.php';
        $controller = new POSController($pdo);
        $controller->addToCart();
        break;
    case 'admin_pos_remove':
        require_once 'controllers/Admin/POSController.php';
        $controller = new POSController($pdo);
        $controller->remove();
        break;
    case 'admin_pos_clear':
        require_once 'controllers/Admin/POSController.php';
        $controller = new POSController($pdo);
        $controller->clear();
        break;
    case 'admin_pos_checkout':
        require_once 'controllers/Admin/POSController.php';
        $controller = new POSController($pdo);
        $controller->checkout();
        break;
    case 'admin_pos_increase':
        require_once 'controllers/Admin/POSController.php';
        $controller = new POSController($pdo);
        $controller->increase();
        break;

    case 'admin_pos_decrease':
        require_once 'controllers/Admin/POSController.php';
        $controller = new POSController($pdo);
        $controller->decrease();
        break;
    // === Trang Mặc định ===
    default:
        // Nếu đã đăng nhập, về dashboard. Nếu chưa, về login.
        if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
            header('Location: index.php?page=admin_dashboard');
        } else {
            header('Location: index.php?page=login');
        }
        exit;
}
//================================================================//

// --- 5. TẢI GIAO DIỆN (LAYOUT & VIEW) ---

if ($layoutFile) {
    // Nếu trang này CÓ DÙNG layout (tất cả trang admin)

    if (file_exists($layoutFile)) {

        // 1. "Giải nén" mảng $data thành các biến riêng lẻ
        // (ví dụ: $data['products'] -> $products)
        // Các biến này sẽ có sẵn cho cả file Vỏ và file Ruột
        if (isset($data) && is_array($data)) {
            extract($data);
        }

        // 2. Tải file "Vỏ" (layout)
        // File "Vỏ" sẽ tự `include` file "Ruột" ($viewFile) ở bên trong nó
        include $layoutFile;
    } else {
        die("Lỗi: Không tìm thấy file layout '$layoutFile'.");
    }
} else {
    // Nếu trang này KHÔNG DÙNG layout (ví dụ: trang login)

    if (file_exists($viewFile)) {
        // Chỉ tải file "Ruột"
        include $viewFile;
    } else {
        die("Lỗi: Không tìm thấy file view '$viewFile'.");
    }
}
