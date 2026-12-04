<?php
require_once dirname(__DIR__, 2) . '/models/WarehouseConnection.php';
require_once dirname(__DIR__, 2) . '/models/PipelineMonitor.php';
final class PipelineController
{
    public function index(): string
    {
        if (($_SESSION['is_admin'] ?? false) !== true) {
            header('Location: index.php?page=login');
            exit;
        }
        global $data;
        $data['title'] = 'Giám sát dữ liệu';
        return 'views/admin/pipeline.php';
    }
    public function status(): void
    {
        ini_set('display_errors', '0');
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, private');
        header('X-Content-Type-Options: nosniff');
        if (($_SESSION['is_admin'] ?? false) !== true) {
            http_response_code(401);
            echo json_encode(['ok'=>false,'code'=>'login_required','message'=>'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập admin.'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            echo json_encode(['ok'=>false,'message'=>'Chỉ hỗ trợ GET.'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        session_write_close();
        try {
            echo json_encode(PipelineMonitor::snapshot(WarehouseConnection::open()), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } catch (Throwable $e) {
            $messages = [
                'driver_missing'=>'PHP chưa bật PDO PostgreSQL. Trong XAMPP, mở PHP (php.ini), bật extension=pdo_pgsql rồi khởi động lại Apache.',
                'config_missing'=>'Chưa có config/warehouse.local.php. Sao chép từ warehouse.example.php và điền kết nối PostgreSQL.',
                'config_invalid'=>'Cấu hình warehouse.local.php chưa hợp lệ. Kiểm tra host, port, dbname, user và password.',
                'password_missing'=>'Bạn chưa thay CHANGE_ME bằng mật khẩu PostgreSQL trong warehouse.local.php.',
                'connection_failed'=>'Không kết nối được kho dữ liệu. Kiểm tra dịch vụ PostgreSQL, cổng và thông tin trong warehouse.local.php.',
            ];
            $code = array_key_exists($e->getMessage(), $messages) ? $e->getMessage() : 'query_failed';
            http_response_code(503);
            // Never return PDO exceptions, DSNs, passwords or file contents to the browser.
            echo json_encode(['ok'=>false,'code'=>$code,'message'=>$messages[$code] ??
                'Chưa đọc được bảng giám sát. Kiểm tra database fnb_dw đã chạy init và tài khoản có quyền SELECT các bảng dw/ops/raw.'], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }
}
