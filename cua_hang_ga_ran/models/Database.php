<?php
// Tải file cấu hình chứa thông tin host, user, pass... (nằm ở thư mục cha/config)
require_once __DIR__ . '/../config/database.php'; 

class Database {
    // Biến tĩnh lưu trữ kết nối. Static để nó tồn tại xuyên suốt, không bị mất khi gọi xong hàm.
    // Ban đầu gán bằng null (nghĩa là chưa có kết nối nào).
    private static $pdo = null; 

    // Hàm khởi tạo là private để NGĂN CHẶN việc tạo mới đối tượng bằng 'new Database()'.
    // Đây là đặc điểm của mẫu thiết kế Singleton (Đơn lập).
    private function __construct() {} 

    // Hàm tĩnh để lấy kết nối. Có thể gọi trực tiếp bằng Database::getConnection() mà không cần 'new'.
    public static function getConnection() { 
        // Kiểm tra: Nếu biến $pdo vẫn là null (nghĩa là chưa kết nối lần nào)...
        if (self::$pdo === null) { 
            // ...thì lấy các biến cấu hình từ bên ngoài (file config) vào trong hàm này để dùng.
            global $db_host, $db_name, $db_user, $db_pass; 

            try { // Bắt đầu khối lệnh "Thử" (để bắt lỗi nếu kết nối thất bại)
                
                // Tạo chuỗi DSN (Data Source Name) chứa thông tin loại DB, host, tên DB, bảng mã chữ.
                $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4"; 
                
                // Tạo mới đối tượng PDO (kết nối thực sự) và lưu vào biến tĩnh $pdo.
                self::$pdo = new PDO($dsn, $db_user, $db_pass); 
                
                // Cài đặt chế độ báo lỗi: Nếu có lỗi SQL, hãy ném ra ngoại lệ (Exception) để dễ sửa.
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
                
                // Cài đặt chế độ lấy dữ liệu mặc định: Trả về mảng kết hợp (key là tên cột).
                self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); 
                
            } catch (PDOException $e) { // Nếu việc kết nối trong khối 'try' bị lỗi, khối này sẽ chạy.
                
                // Dừng ngay lập tức chương trình và in ra dòng thông báo lỗi cụ thể.
                die("Lỗi kết nối CSDL: " . $e->getMessage()); 
            }
        }
        // Nếu $pdo đã có giá trị (đã kết nối trước đó), hoặc vừa kết nối xong, thì trả về nó.
        // Lần sau gọi hàm này, nó sẽ nhảy thẳng xuống đây trả về luôn, không kết nối lại (Tiết kiệm tài nguyên).
        return self::$pdo; 
    }
}
?>