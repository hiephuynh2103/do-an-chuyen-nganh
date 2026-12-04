<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('formatReviewDate')) {
    function formatReviewDate($date)
    {
        if (!$date) return '';
        $ts = strtotime($date);
        if (!$ts) return '';
        return date('F d, Y', $ts);
    }
}

if (!function_exists('reviewInitials')) {
    function reviewInitials($name)
    {
        $initials = '';
        foreach (explode(' ', trim((string)$name)) as $part) {
            if ($part !== '') {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
            }
        }
        return mb_substr($initials ?: 'KH', 0, 2, 'UTF-8');
    }
}

$avgRating = (float)($reviewSummary['avg_rating'] ?? 0);
$totalReviews = (int)($reviewSummary['total_reviews'] ?? 0);
?>

<section class="reviews-page">
    <section class="reviews-hero">
        <div class="reviews-hero-overlay"></div>
        <div class="reviews-hero-content">
            <h1>Customer Reviews</h1>
            <span class="reviews-hero-line"></span>
        </div>
    </section>

    <section class="reviews-page-section">
        <div class="reviews-page-container">

            <section class="reviews-summary-box">
                <div class="reviews-summary-left">
                    <h2>Trusted by Our Customers</h2>
                    <p>Những chia sẻ chân thật từ khách hàng sau khi thưởng thức Haneul Chicken.</p>
                </div>

                <div class="reviews-summary-right">
                    <strong><?= number_format($avgRating, 1) ?>/5</strong>
                    <div class="reviews-summary-stars">★★★★★</div>
                    <span><?= $totalReviews ?> đánh giá đã được hiển thị</span>
                </div>
            </section>

            <?php if (!empty($featuredReviews)): ?>
                <section class="reviews-featured">
                    <div class="reviews-section-head">
                        <h3>Đánh giá nổi bật</h3>
                        <span class="reviews-section-line"></span>
                    </div>

                    <div class="reviews-featured-grid">
                        <?php foreach ($featuredReviews as $review): ?>
                            <?php
                            $name = $review['ho_ten'] ?? 'Khách hàng';
                            $rating = (int)($review['so_sao'] ?? 5);
                            $content = $review['noi_dung'] ?? '';
                            ?>
                            <article class="review-featured-card">
                                <div class="review-card-top">
                                    <div class="review-card-avatar"><?= h(reviewInitials($name)) ?></div>
                                    <div class="review-card-meta">
                                        <h4><?= h($name) ?></h4>
                                        <span><?= str_repeat('★', max(0, min(5, $rating))) ?></span>
                                    </div>
                                </div>

                                <p><?= h($content) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <section class="reviews-list-block">
                <div class="reviews-section-head">
                    <h3>Tất cả đánh giá</h3>
                    <span class="reviews-section-line"></span>
                </div>

                <div class="reviews-list-grid">
                    <?php foreach (($reviewList ?? []) as $review): ?>
                        <?php
                        $name = $review['ho_ten'] ?? 'Khách hàng';
                        $rating = (int)($review['so_sao'] ?? 5);
                        $content = $review['noi_dung'] ?? '';
                        $date = $review['ngay_danh_gia'] ?? null;
                        ?>
                        <article class="review-list-item">
                            <div class="review-list-top">
                                <div class="review-card-avatar"><?= h(reviewInitials($name)) ?></div>

                                <div class="review-list-meta">
                                    <h4><?= h($name) ?></h4>
                                    <div class="review-list-rating"><?= str_repeat('★', max(0, min(5, $rating))) ?></div>
                                    <?php if ($date): ?>
                                        <span><?= h(formatReviewDate($date)) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <p><?= h($content) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

        </div>
    </section>
</section>