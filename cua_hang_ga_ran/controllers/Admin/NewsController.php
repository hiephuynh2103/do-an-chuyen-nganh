<?php
require_once 'models/News.php';

class NewsController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * [GET] Danh sách bài viết
     */
    public function index()
    {
        $newsModel = new News($this->pdo);

        global $data;
        $data['news'] = $newsModel->getAll();

        return 'views/admin/news/list.php';
    }

    /**
     * [GET] Form thêm/sửa
     */
    public function form()
    {
        $newsModel = new News($this->pdo);

        global $data;
        $data['news'] = null;

        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $data['news'] = $newsModel->getById($_GET['id']);
        }

        return 'views/admin/news/form.php';
    }

    /**
     * [POST] Lưu bài viết
     */
    public function save()
    {
        $newsModel = new News($this->pdo);
        $id = $_POST['id_tin_tuc'] ?? null;

        $tieu_de = trim($_POST['tieu_de'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $tom_tat = trim($_POST['tom_tat'] ?? '');
        $noi_dung = trim($_POST['noi_dung'] ?? '');

        if ($tieu_de === '' || $noi_dung === '') {
            header('Location: index.php?page=admin_news');
            exit;
        }

        if ($slug === '') {
            $slug = News::slugify($tieu_de);
        } else {
            $slug = News::slugify($slug);
        }

        $slug = $newsModel->makeUniqueSlug($slug, $id);

        $anh_dai_dien = null;

        // Nếu là edit thì giữ ảnh cũ nếu không upload ảnh mới
        if ($id) {
            $oldNews = $newsModel->getById($id);
            $anh_dai_dien = $oldNews['anh_dai_dien'] ?? null;
        }

        // Upload ảnh mới nếu có
        if (isset($_FILES['anh_dai_dien']) && $_FILES['anh_dai_dien']['error'] === 0) {
            $target_dir = "assets/images/news/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $image_name = basename($_FILES["anh_dai_dien"]["name"]);
            $target_file = $target_dir . time() . '_' . $image_name;

            if (move_uploaded_file($_FILES["anh_dai_dien"]["tmp_name"], $target_file)) {
                $anh_dai_dien = $target_file;
            }
        }

        $payload = [
            'tieu_de' => $tieu_de,
            'slug' => $slug,
            'tom_tat' => $tom_tat ?: null,
            'noi_dung' => $noi_dung,
            'anh_dai_dien' => $anh_dai_dien,
            'trang_thai' => $_POST['trang_thai'] ?? 0,
            'noi_bat' => $_POST['noi_bat'] ?? 0,
            'id_admin' => $_SESSION['id_admin'] ?? null
        ];

        if ($id) {
            $newsModel->update($id, $payload);
        } else {
            $newsModel->create($payload);
        }

        header('Location: index.php?page=admin_news');
        exit;
    }

    /**
     * [GET] Xóa bài viết
     */
    public function delete()
    {
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $newsModel = new News($this->pdo);
            $newsModel->delete($_GET['id']);
        }

        header('Location: index.php?page=admin_news');
        exit;
    }
}
