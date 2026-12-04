<?php
require_once 'models/Category.php';

class CategoryController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * [GET] Hiển thị danh sách danh mục
     */
    public function list()
    {
        $categoryModel = new Category($this->pdo);
        global $data;
        $data['categories'] = $categoryModel->getAll();
        return 'views/admin/categories/list.php';
    }

    /**
     * [GET] Hiển thị form thêm/sửa
     */
    public function form()
    {
        global $data;
        $data['category'] = null; // Mặc định là form thêm mới

        if (isset($_GET['id'])) {
            $categoryModel = new Category($this->pdo);
            $data['category'] = $categoryModel->getById($_GET['id']);
        }

        return 'views/admin/categories/form.php';
    }

    /**
     * [POST] Xử lý lưu (Thêm mới hoặc Cập nhật)
     */
    public function save()
    {
        $categoryModel = new Category($this->pdo);
        $id = $_POST['id_danh_muc'] ?? null;

        // Chuẩn bị mảng data cơ bản
        $data = [
            'ten_danh_muc' => $_POST['ten_danh_muc'] ?? '',
            'mo_ta' => $_POST['mo_ta'] ?? null,
            'thu_tu' => $_POST['thu_tu'] ?? 0,
            'trang_thai' => $_POST['trang_thai'] ?? 0
        ];

        // Xử lý upload ảnh
        if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === 0) {
            $target_dir = "assets/images/categories/";

            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $image_name = time() . '_' . basename($_FILES['hinh_anh']['name']);
            $target_file = $target_dir . $image_name;

            if (move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target_file)) {
                $data['hinh_anh'] = $target_file;
            }
        }

        if ($id) {
            $categoryModel->update($id, $data);
        } else {
            $categoryModel->create($data);
        }

        header('Location: index.php?page=admin_categories');
        exit;
    }
    /**
     * [GET] Xử lý xóa
     */
    public function delete()
    {
        if (isset($_GET['id'])) {
            $categoryModel = new Category($this->pdo);
            // (Nên thêm: Xóa file ảnh cũ)
            $categoryModel->delete($_GET['id']);
        }
        header('Location: index.php?page=admin_categories');
        exit;
    }
}
