<?php
require_once 'models/Customer.php';

class CustomerController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * [GET] Hiển thị danh sách khách hàng
     */
    public function list() {
        $customerModel = new Customer($this->pdo);
        global $data;
        $data['customers'] = $customerModel->getAll();
        return 'views/admin/customers/list.php';
    }

    /**
     * [GET] Hiển thị chi tiết khách hàng (và địa chỉ)
     */
    public function detail() {
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            header('Location: index.php?page=admin_customers');
            exit;
        }

        $customerModel = new Customer($this->pdo);
        global $data;
        $data['customer'] = $customerModel->getById($id);
        $data['addresses'] = $customerModel->getAddressesByCustomerId($id);
        
        return 'views/admin/customers/detail.php';
    }

   public function updateStatus() {
        $id = $_GET['id'] ?? 0;
        $status = $_GET['status'] ?? 0; 

        if ($id) {
            $customerModel = new Customer($this->pdo);
            
            $customerModel->update($id, ['trang_thai' => $status]);
        }
        // Quay lại trang danh sách
        header('Location: index.php?page=admin_customers');
        exit;
    }
}
?>