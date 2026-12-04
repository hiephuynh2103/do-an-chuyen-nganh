<?php
require_once 'models/News.php';

class CustomerNewsController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        $newsModel = new News($this->pdo);

        $allNews = $newsModel->getPublished();
        $featuredNews = [];
        $regularNews = [];

        foreach ($allNews as $item) {
            if ((int)($item['noi_bat'] ?? 0) === 1 && empty($featuredNews)) {
                $featuredNews = $item;
            } else {
                $regularNews[] = $item;
            }
        }

        if (empty($featuredNews) && !empty($regularNews)) {
            $featuredNews = array_shift($regularNews);
        }

        global $data;
        $data['title'] = 'Tin tức';
        $data['featuredNews'] = $featuredNews;
        $data['newsList'] = $regularNews;

        return 'views/customer/news.php';
    }

    public function detail()
    {
        $newsModel = new News($this->pdo);

        $slug = $_GET['slug'] ?? null;
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;

        $article = null;

        if ($slug) {
            $article = $newsModel->getPublishedBySlug($slug);
        } elseif ($id) {
            $article = $newsModel->getPublishedById($id);
        }

        if (!$article) {
            header('HTTP/1.0 404 Not Found');
            global $data;
            $data['title'] = 'Không tìm thấy bài viết';
            $data['article'] = null;
            $data['relatedNews'] = [];
            return 'views/customer/news_detail.php';
        }

        $newsModel->incrementViews((int)$article['id_tin_tuc']);

        $allNews = $newsModel->getPublished(6);
        $relatedNews = array_values(array_filter($allNews, function ($item) use ($article) {
            return (int)$item['id_tin_tuc'] !== (int)$article['id_tin_tuc'];
        }));

        global $data;
        $data['title'] = $article['tieu_de'] ?? 'Chi tiết tin tức';
        $data['article'] = $article;
        $data['relatedNews'] = array_slice($relatedNews, 0, 4);

        return 'views/customer/news_detail.php';
    }
}
