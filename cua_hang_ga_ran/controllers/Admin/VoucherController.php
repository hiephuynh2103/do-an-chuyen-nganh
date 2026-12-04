<?php
require_once 'models/Voucher.php';

class VoucherController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * [GET] Hiển thị danh sách voucher
     */
    public function list() {
        $voucherModel = new Voucher($this->pdo);
        global $data;
        $data['vouchers'] = $voucherModel->getAll();
        return 'views/admin/vouchers/list.php';
    }

    /**
     * [GET] Hiển thị form thêm/sửa
     */
    public function form() {
        global $data;
        $data['voucher'] = null; // Mặc định là form thêm mới

        if (isset($_GET['id'])) {
            $voucherModel = new Voucher($this->pdo);
            $data['voucher'] = $voucherModel->getById($_GET['id']);
        }
        
        return 'views/admin/vouchers/form.php';
    }

    /**
     * [POST] Xử lý lưu (Thêm mới hoặc Cập nhật)
     */
    public function save() {
        $voucherModel = new Voucher($this->pdo);
        $id = $_POST['id_voucher'] ?? null;

        // Chuẩn bị mảng data để bind (khớp với CSDL)
        $data = [
            'ma_voucher' => $_POST['ma_voucher'],
            'ten_voucher' => $_POST['ten_voucher'],
            'mo_ta' => $_POST['mo_ta'] ?? null,
            'loai_giam' => $_POST['loai_giam'],
            'gia_tri_giam' => $_POST['gia_tri_giam'],
            'giam_toi_da' => ($_POST['loai_giam'] == 'phan_tram') ? $_POST['giam_toi_da'] : null,
            'don_toi_thieu' => $_POST['don_toi_thieu'] ?? null,
            'so_luong' => $_POST['so_luong'],
            'ngay_bat_dau' => $_POST['ngay_bat_dau'],
            'ngay_ket_thuc' => $_POST['ngay_ket_thuc'],
            'trang_thai' => $_POST['trang_thai'] ?? 0
        ];

        if ($id) {
            // Cập nhật
            $voucherModel->update($id, $data);
        } else {
            // Thêm mới
            $voucherModel->create($data);
        }

        header('Location: index.php?page=admin_vouchers');
        exit;
    }

    /**
     * [GET] Xử lý xóa
     */
    public function delete() {
        if (isset($_GET['id'])) {
            $voucherModel = new Voucher($this->pdo);
            $voucherModel->delete($_GET['id']);
        }
        header('Location: index.php?page=admin_vouchers');
        exit;
    }
}
?>