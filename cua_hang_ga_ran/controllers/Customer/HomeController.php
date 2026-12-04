<?php
require_once 'models/Product.php';
require_once 'models/Category.php';
require_once 'models/Combo.php';
require_once 'models/Voucher.php';
require_once 'models/Review.php';
require_once 'models/News.php';

class HomeController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        $productModel = new Product($this->pdo);
        $categoryModel = new Category($this->pdo);
        $comboModel = new Combo($this->pdo);
        $voucherModel = new Voucher($this->pdo);
        $reviewModel = new Review($this->pdo);
        $newsModel = new News($this->pdo);

        $page = $_GET['page'] ?? 'home';
        $cate_id = isset($_GET['cate_id']) ? (int)$_GET['cate_id'] : null;
        $type = $_GET['type'] ?? null;
        $keyword = $_GET['q'] ?? ''; // demo sql injection

        $categories = $categoryModel->getAll();
        $products = [];
        $vouchers = [];
        $reviews = $reviewModel->getGoodReviews(3);
        $promoNews = $newsModel->getPublished(6);
        $newsList = $newsModel->getPublished(4);
        $currentCategory = null;

        // =========================
        // TRANG MENU
        // =========================
        if ($page === 'menu') {
            // Chỉ lấy danh mục đang bật
            $categories = array_values(array_filter($categories, function ($category) {
                return (int)($category['trang_thai'] ?? 1) === 1;
            }));

            // Nếu có nhập ô tìm kiếm thì ưu tiên tìm kiếm
            if ($keyword !== '') {
                // DEMO SQL INJECTION: cố tình dùng hàm vulnerable để thực hành
                $products = $productModel->searchByNameVulnerable($keyword);

                $currentCategory = [
                    'ten_danh_muc' => 'Kết quả tìm kiếm',
                    'mo_ta' => 'Hiển thị kết quả tìm kiếm theo tên món ăn.'
                ];

                $cate_id = 0;
            } else {
                // Nếu chưa chọn danh mục thì lấy danh mục đầu tiên
                if (!$cate_id && !empty($categories)) {
                    $cate_id = (int)$categories[0]['id_danh_muc'];
                }

                foreach ($categories as $category) {
                    if ((int)$category['id_danh_muc'] === (int)$cate_id) {
                        $currentCategory = $category;
                        break;
                    }
                }

                if ($cate_id) {
                    $products = $productModel->findAllBy('id_danh_muc', $cate_id);

                    // Chỉ hiển thị sản phẩm đang bật
                    $products = array_values(array_filter($products, function ($product) {
                        return (int)($product['trang_thai'] ?? 1) === 1;
                    }));
                }
            }

            global $data;
            $data['title'] = 'Thực đơn';
            $data['categories'] = $categories;
            $data['products'] = $products;
            $data['currentCateId'] = $cate_id;
            $data['currentCategory'] = $currentCategory;
            $data['keyword'] = $keyword;
            return 'views/customer/menu.php';
        }

        // =========================
        // TRANG HOME
        // =========================

        if ($type === 'khuyen_mai') {
            $vouchers = $voucherModel->getAvailableVouchers();
        } elseif ($type === 'combo_1_nguoi') {
            $products = $comboModel->findAllBy('loai_combo', '1_nguoi');
        } elseif ($type === 'combo_nhom') {
            $products = $comboModel->findAllBy('loai_combo', 'nhom');
        } elseif ($cate_id) {
            $products = $productModel->findAllBy('id_danh_muc', $cate_id);
        } else {
            $products = $productModel->getAll();
        }

        // Chỉ lấy danh mục bật cho phần public
        $categories = array_values(array_filter($categories, function ($category) {
            return (int)($category['trang_thai'] ?? 1) === 1;
        }));

        // Chỉ lấy sản phẩm bật cho phần public
        if (!empty($products)) {
            $products = array_values(array_filter($products, function ($product) {
                return (int)($product['trang_thai'] ?? 1) === 1;
            }));
        }

        // Giới hạn sản phẩm cho block home nếu cần gọn hơn
        $featuredProducts = array_slice($products, 0, 8);

        global $data;
        $data['title'] = 'Trang chủ';
        $data['categories'] = $categories;
        $data['products'] = $products;
        $data['featuredProducts'] = $featuredProducts;
        $data['vouchers'] = $vouchers;
        $data['current_type'] = $type;
        $data['current_cate_id'] = $cate_id;
        $data['reviews'] = $reviews;
        $data['newsList'] = $newsList;
        $data['promoNews'] = $promoNews;
        return 'views/customer/home.php';
    }
}
