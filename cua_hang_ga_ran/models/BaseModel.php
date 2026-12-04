<?php
/**
 * BASE MODEL - LỚP TRỪU TƯỢNG CHUNG CHO CÁC MODEL
 */
abstract class BaseModel {                  // Khai báo class trừu tượng (không thể tạo object trực tiếp từ nó)
    protected $pdo;                         // Biến lưu kết nối CSDL (PDO object)
    protected $table_name;                  // Biến lưu tên bảng (sẽ được set giá trị ở Model con)
    protected $primary_key;                 // Biến lưu tên cột khóa chính (sẽ được set giá trị ở Model con)

    public function __construct($pdo) {     // Hàm khởi tạo, chạy ngay khi tạo mới đối tượng (new Model)
        $this->pdo = $pdo;                  // Nhận kết nối $pdo từ bên ngoài (Controller) và lưu vào biến của class
    }

    // =================================================================
    // 1. LẤY DỮ LIỆU 
    // =================================================================

    public function getAll() {
        $sql = "SELECT * FROM {$this->table_name}";            // Tạo câu SQL: Chọn tất cả từ bảng [tên_bảng]
        $stmt = $this->pdo->prepare($sql);                     // Chuẩn bị câu lệnh SQL (giúp bảo mật, tránh SQL Injection)
        $stmt->execute();                                      // Thực thi câu lệnh SQL
        return $stmt->fetchAll(PDO::FETCH_ASSOC);              // Trả về kết quả dưới dạng mảng kết hợp (key là tên cột)
    }

    public function getById($id) {
        $sql = "SELECT * FROM {$this->table_name} WHERE {$this->primary_key} = ?"; // Tạo SQL: Chọn dòng có [khóa_chính] bằng dấu hỏi (?)
        $stmt = $this->pdo->prepare($sql);                     // Chuẩn bị câu lệnh SQL
        $stmt->execute([$id]);                                 // Thực thi và điền giá trị $id vào dấu hỏi (?)
        return $stmt->fetch(PDO::FETCH_ASSOC);                 // Trả về 1 dòng kết quả duy nhất
    }

    public function findOneBy($column, $value) {
        $sql = "SELECT * FROM {$this->table_name} WHERE {$column} = ? LIMIT 1"; // Tạo SQL: Tìm theo cột [$column], chỉ lấy 1 dòng
        $stmt = $this->pdo->prepare($sql);                     // Chuẩn bị câu lệnh
        $stmt->execute([$value]);                              // Thực thi, điền $value vào dấu hỏi (?)
        return $stmt->fetch(PDO::FETCH_ASSOC);                 // Trả về 1 dòng kết quả
    }

    public function findAllBy($column, $value) {
        $sql = "SELECT * FROM {$this->table_name} WHERE {$column} = ?"; // Tạo SQL: Tìm tất cả dòng theo cột [$column]
        $stmt = $this->pdo->prepare($sql);                     // Chuẩn bị câu lệnh
        $stmt->execute([$value]);                              // Thực thi, điền $value vào dấu hỏi (?)
        return $stmt->fetchAll(PDO::FETCH_ASSOC);              // Trả về danh sách tất cả các dòng tìm được
    }

    // =================================================================
    // 2. THÊM / SỬA / XÓA (WRITE - GENERIC)
    // =================================================================

    /**
     * Tự động tạo câu lệnh INSERT từ mảng $data
     */
    public function create($data) {
        // Ví dụ $data = ['ten' => 'Gà', 'gia' => 50k]
        $columns = implode(", ", array_keys($data));           // Lấy danh sách key nối thành chuỗi: "ten, gia"
        $placeholders = ":" . implode(", :", array_keys($data)); // Tạo chuỗi giữ chỗ: ":ten, :gia"

        $sql = "INSERT INTO {$this->table_name} ($columns) VALUES ($placeholders)"; // Ghép thành: INSERT INTO [bang] (ten, gia) VALUES (:ten, :gia)
        
        $stmt = $this->pdo->prepare($sql);                     // Chuẩn bị câu lệnh SQL vừa tạo
        return $stmt->execute($data);                          // Thực thi: PDO tự động lấy giá trị trong mảng $data điền vào :ten, :gia tương ứng
    }

    /**
     * Tự động tạo câu lệnh UPDATE từ mảng $data
     */
    public function update($id, $data) {
        $sets = [];                                            // Tạo mảng rỗng để chứa các cặp "cột = :placeholder"
        foreach ($data as $key => $value) {                    // Duyệt qua từng phần tử của dữ liệu gửi vào
            $sets[] = "$key = :$key";                          // Tạo chuỗi dạng "ten = :ten" và thêm vào mảng
        }
        $setString = implode(", ", $sets);                     // Nối mảng thành chuỗi cách nhau dấu phẩy: "ten = :ten, gia = :gia"

        // Thêm ID vào mảng data để lát nữa bind vào câu SQL
        $data['primary_key_id'] = $id;                         // Đặt tên key là 'primary_key_id' để tránh trùng với tên cột trong bảng

        $sql = "UPDATE {$this->table_name} SET $setString WHERE {$this->primary_key} = :primary_key_id"; // Ghép câu SQL hoàn chỉnh

        $stmt = $this->pdo->prepare($sql);                     // Chuẩn bị câu lệnh
        return $stmt->execute($data);                          // Thực thi: PDO tự điền toàn bộ dữ liệu (bao gồm cả ID) vào câu lệnh
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table_name} WHERE {$this->primary_key} = ?"; // Tạo SQL: Xóa dòng có [khóa_chính] bằng ?
        $stmt = $this->pdo->prepare($sql);                     // Chuẩn bị câu lệnh
        return $stmt->execute([$id]);                          // Thực thi, điền $id vào dấu hỏi (?)
    }

    // =================================================================
    // 3. PHÂN TRANG & THỐNG KÊ
    // =================================================================

    public function countAll() {
        $sql = "SELECT COUNT(*) FROM {$this->table_name}";     // Tạo SQL: Đếm tất cả dòng
        $stmt = $this->pdo->query($sql);                       // Thực thi câu lệnh query trực tiếp (không cần prepare vì không có tham số)
        return $stmt->fetchColumn();                           // Lấy giá trị của cột đầu tiên (chính là số lượng) trả về
    }

    public function paginate($page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;                        // Tính vị trí bắt đầu (Ví dụ trang 2, mỗi trang 10 => bắt đầu từ 10)
        $sql = "SELECT * FROM {$this->table_name} LIMIT :limit OFFSET :offset"; // Tạo SQL: Lấy dữ liệu có giới hạn số lượng và vị trí bắt đầu
        
        $stmt = $this->pdo->prepare($sql);                     // Chuẩn bị câu lệnh
        
        // Lưu ý: Limit và Offset trong MySQL yêu cầu số nguyên (Integer)
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);   // Gán giá trị giới hạn, ép kiểu về số nguyên
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT); // Gán giá trị bắt đầu, ép kiểu về số nguyên
        
        $stmt->execute();                                      // Thực thi câu lệnh
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);              // Trả về danh sách kết quả
    }
}
?>