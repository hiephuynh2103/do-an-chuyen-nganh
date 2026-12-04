<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('formatNewsDate')) {
    function formatNewsDate($date)
    {
        if (!$date) return '';
        $ts = strtotime($date);
        if (!$ts) return '';
        return date('F d, Y', $ts);
    }
}
?>

<section class="news-detail-page">
    <section class="news-detail-hero">
        <div class="news-detail-hero-overlay"></div>
        <div class="news-detail-hero-content">
            <h1>Promotion & Updates</h1>
            <span class="news-detail-hero-line"></span>
        </div>
    </section>

    <section class="news-detail-section">
        <div class="news-detail-container">
            <?php if (empty($article)): ?>
                <div class="news-detail-empty">
                    <h2>Không tìm thấy bài viết</h2>
                    <p>Bài viết này không tồn tại hoặc đã bị ẩn.</p>
                    <a href="index.php?page=news" class="news-back-btn">Quay lại tin tức</a>
                </div>
            <?php else: ?>
                <?php
                $articleTitle = $article['tieu_de'] ?? 'Chi tiết bài viết';
                $articleImage = $article['anh_dai_dien'] ?? '/cua_hang_ga_ran/assets/images/placeholder.jpg';
                $articleType  = $article['loai_tin'] ?? 'Promotions';
                $articleDate  = $article['ngay_dang'] ?? null;
                $articleBody  = $article['noi_dung'] ?? '';
                ?>

                <article class="news-article">
                    <header class="news-article-head">
                        <h2><?= h($articleTitle) ?></h2>

                        <div class="news-article-meta">
                            <?php if ($articleDate): ?>
                                <span><?= h(formatNewsDate($articleDate)) ?></span>
                            <?php endif; ?>
                            <span>IN <?= h(strtoupper($articleType)) ?></span>
                        </div>
                    </header>

                    <div class="news-article-cover">
                        <img src="<?= h($articleImage) ?>" alt="<?= h($articleTitle) ?>">
                    </div>

                    <div class="news-article-body">
                        <?= nl2br(h($articleBody)) ?>
                    </div>
                </article>

                <?php if (!empty($relatedNews)): ?>
                    <section class="news-related">
                        <div class="news-related-head">
                            <h3>Tin liên quan</h3>
                            <span class="news-related-line"></span>
                        </div>

                        <div class="news-related-grid">
                            <?php foreach ($relatedNews as $news): ?>
                                <?php
                                $link = !empty($news['slug'])
                                    ? 'index.php?page=news_detail&slug=' . urlencode($news['slug'])
                                    : 'index.php?page=news_detail&id=' . (int)$news['id_tin_tuc'];

                                $image = $news['anh_dai_dien'] ?? '/cua_hang_ga_ran/assets/images/placeholder.jpg';
                                $title = $news['tieu_de'] ?? 'Bài viết';
                                ?>
                                <article class="news-related-card">
                                    <a href="<?= h($link) ?>" class="news-related-thumb">
                                        <img src="<?= h($image) ?>" alt="<?= h($title) ?>">
                                    </a>
                                    <h4><a href="<?= h($link) ?>"><?= h($title) ?></a></h4>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
</section>