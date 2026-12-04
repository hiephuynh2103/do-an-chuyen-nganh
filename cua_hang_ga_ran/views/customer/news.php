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

<section class="news-page">
    <section class="news-hero">
        <div class="news-hero-overlay"></div>
        <div class="news-hero-content">
            <h1 class="news-hero-title">Latest News</h1>
            <span class="news-hero-line"></span>
        </div>
    </section>

    <section class="news-list-section">
        <div class="news-list-container">

            <?php if (!empty($featuredNews)): ?>
                <?php
                $featureLink = !empty($featuredNews['slug'])
                    ? 'index.php?page=news_detail&slug=' . urlencode($featuredNews['slug'])
                    : 'index.php?page=news_detail&id=' . (int)$featuredNews['id_tin_tuc'];

                $featureImage = $featuredNews['anh_dai_dien'] ?? '/cua_hang_ga_ran/assets/images/placeholder.jpg';
                $featureTitle = $featuredNews['tieu_de'] ?? 'Bài viết nổi bật';
                $featureDesc  = $featuredNews['tom_tat'] ?? '';
                $featureType  = $featuredNews['loai_tin'] ?? 'Promotions';
                $featureDate  = $featuredNews['ngay_dang'] ?? null;
                ?>
                <article class="news-featured-card">
                    <a href="<?= h($featureLink) ?>" class="news-featured-thumb">
                        <img src="<?= h($featureImage) ?>" alt="<?= h($featureTitle) ?>">
                    </a>

                    <div class="news-featured-body">
                        <h2>
                            <a href="<?= h($featureLink) ?>"><?= h($featureTitle) ?></a>
                        </h2>

                        <div class="news-featured-meta">
                            <?php if ($featureDate): ?>
                                <span><?= h(formatNewsDate($featureDate)) ?></span>
                            <?php endif; ?>
                            <span>IN <?= h(strtoupper($featureType)) ?></span>
                        </div>

                        <p><?= h($featureDesc) ?></p>

                        <a href="<?= h($featureLink) ?>" class="news-readmore-btn">Read More</a>
                    </div>
                </article>
            <?php endif; ?>

            <div class="news-rows">
                <?php foreach (($newsList ?? []) as $news): ?>
                    <?php
                    $link = !empty($news['slug'])
                        ? 'index.php?page=news_detail&slug=' . urlencode($news['slug'])
                        : 'index.php?page=news_detail&id=' . (int)$news['id_tin_tuc'];

                    $image = $news['anh_dai_dien'] ?? '/cua_hang_ga_ran/assets/images/placeholder.jpg';
                    $title = $news['tieu_de'] ?? 'Bài viết';
                    $desc  = $news['tom_tat'] ?? '';
                    $type  = $news['loai_tin'] ?? 'Promotions';
                    ?>
                    <article class="news-row-item">
                        <a href="<?= h($link) ?>" class="news-row-thumb">
                            <img src="<?= h($image) ?>" alt="<?= h($title) ?>">
                        </a>

                        <div class="news-row-content">
                            <h3>
                                <a href="<?= h($link) ?>"><?= h($title) ?></a>
                            </h3>

                            <p><?= h($desc) ?></p>

                            <span class="news-row-tag"><?= h(strtoupper($type)) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        </div>
    </section>
</section>