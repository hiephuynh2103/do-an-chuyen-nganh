<?php $title = 'Trang chủ'; ?>
<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}
?>
<section class="hero">
    <div class="hero-track">
        <article class="hero-slide active">
            <img src="/cua_hang_ga_ran/assets/images/banner1.png" alt="Banner 1">
        </article>

        <article class="hero-slide">
            <img src="/cua_hang_ga_ran/assets/images/banner2.png" alt="Banner 2">
        </article>

        <article class="hero-slide">
            <img src="/cua_hang_ga_ran/assets/images/banner3.png" alt="Banner 3">
        </article>

        <article class="hero-slide">
            <img src="/cua_hang_ga_ran/assets/images/banner4.png" alt="Banner 4">
        </article>
    </div>

    <button class="hero-btn hero-prev" type="button" aria-label="Ảnh trước">‹</button>
    <button class="hero-btn hero-next" type="button" aria-label="Ảnh sau">›</button>

    <div class="hero-dots">
        <button class="hero-dot active" type="button" data-slide="0" aria-label="Slide 1"></button>
        <button class="hero-dot" type="button" data-slide="1" aria-label="Slide 2"></button>
        <button class="hero-dot" type="button" data-slide="2" aria-label="Slide 3"></button>
        <button class="hero-dot" type="button" data-slide="3" aria-label="Slide 4"></button>
    </div>
</section>

<section class="brand-section">
    <div class="promo-slider" data-promo-slider>
        <button class="promo-btn promo-prev" type="button" aria-label="Ảnh trước">‹</button>

        <div class="promo-track-wrap">
            <div class="promo-track">
                <?php foreach (($promoNews ?? []) as $news): ?>
                    <?php
                    $newsId = (int)($news['id_tin_tuc'] ?? 0);
                    $newsSlug = trim((string)($news['slug'] ?? ''));
                    $newsTitle = $news['tieu_de'] ?? 'Bản tin';
                    $newsImage = $news['anh_dai_dien'] ?? '/cua_hang_ga_ran/assets/images/placeholder.jpg';

                    $newsLink = $newsSlug !== ''
                        ? 'index.php?page=news_detail&slug=' . urlencode($newsSlug)
                        : 'index.php?page=news_detail&id=' . $newsId;
                    ?>
                    <a href="<?= h($newsLink) ?>" class="promo-card">
                        <img src="<?= h($newsImage) ?>" alt="<?= h($newsTitle) ?>">
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <button class="promo-btn promo-next" type="button" aria-label="Ảnh sau">›</button>
    </div>

    <div class="brand-heading">
        <h2>Haneul 1999 Korean Fried Chicken, Perfection In Every Bite</h2>
    </div>

    <div class="brand-info-grid">
        <div class="promise-card">
            <div class="founder-decor">
                <div class="founder-photo-box">
                    <img src="/cua_hang_ga_ran/assets/images/avt.png" alt="Bếp trưởng Park Jin-woo">
                </div>

                <div class="founder-meta">
                    <h3>Bếp trưởng Park Jin-woo (박진우)</h3>
                    <p>Nhà sáng lập &amp; Bếp trưởng điều hành Haneul Group.</p>
                </div>
            </div>

            <div class="promise-head">
                <h3>THREE PROMISES</h3>
                <p>세 가지 약속</p>
                <span class="promise-line"></span>
            </div>

            <div class="promise-list">
                <div class="promise-item">
                    <span class="promise-number">1</span>
                    <h4>Chỉ dùng gà tươi</h4>
                    <p>Chúng tôi tuyệt đối nói không với gà đông lạnh. 100% thịt gà tươi được nhập và tiêu thụ trong ngày.</p>
                </div>

                <div class="promise-item">
                    <span class="promise-number">2</span>
                    <h4>Dầu chiên thuần tự nhiên</h4>
                    <p>Sử dụng dầu hạt cải (Canola Oil) cao cấp và thay mới liên tục để đảm bảo sức khỏe cho thực khách.</p>
                </div>

                <div class="promise-item">
                    <span class="promise-number">3</span>
                    <h4>Hương vị nguyên bản</h4>
                    <p>Các loại nước sốt đặc trưng được lên men tự nhiên và nhập khẩu trực tiếp từ Hàn Quốc.</p>
                </div>
            </div>
        </div>

        <aside class="story-card">
            <div class="story-head">
                <h3>DO YOU KNOW?</h3>
                <span class="story-line"></span>
            </div>

            <h4>Hành trình từ một con hẻm nhỏ đến hương vị vươn tầm thế giới.</h4>

            <p>
                “Để tìm ra công thức gà rán hoàn hảo, Haneul Chicken không bắt đầu từ những nhà hàng sang trọng.
                Chúng tôi ra đời tại một gian bếp nhỏ nhộn nhịp ở khu chợ truyền thống Namdaemun, Seoul vào mùa đông năm 1999.
            </p>
            <p>
                ‘Haneul’ mang ý nghĩa là bầu trời – tượng trưng cho cam kết không giới hạn của chúng tôi về chất lượng
                và trải nghiệm ẩm thực..........”
            </p>
            <a href="#" class="story-btn">Our Story</a>
        </aside>
    </div>

</section>

<section class="menu-highlight-section">
    <div class="menu-highlight-heading">
        <h2>EXPLORE OUR SIGNATURE MENU</h2>
        <span class="menu-highlight-line"></span>
    </div>

    <div class="menu-highlight-wrap">
        <button class="menu-nav-btn menu-nav-prev" type="button" aria-label="Mục trước">‹</button>

        <div class="menu-highlight-grid">
            <?php foreach (array_slice($categories ?? [], 0, 4) as $index => $category): ?>
                <?php
                $cateId = (int)($category['id_danh_muc'] ?? 0);
                $cateName = $category['ten_danh_muc'] ?? 'Danh mục';
                $cateImage = $category['hinh_anh'] ?? '/cua_hang_ga_ran/assets/images/placeholder.jpg';
                $activeClass = $index === 0 ? 'menu-card-active' : '';
                ?>
                <a href="index.php?page=menu&cate_id=<?= $cateId ?>" class="menu-card <?= $activeClass ?>">
                    <div class="menu-card-image">
                        <img src="<?= h($cateImage) ?>" alt="<?= h($cateName) ?>">
                    </div>
                    <h3><?= h($cateName) ?></h3>
                </a>
            <?php endforeach; ?>
        </div>

        <button class="menu-nav-btn menu-nav-next" type="button" aria-label="Mục tiếp theo">›</button>
    </div>

    <div class="menu-highlight-action">
        <a href="index.php?page=menu" class="menu-all-btn">Explore All Menu</a>
    </div>
</section>
<section class="store-strip">
    <div class="store-strip-inner">
        <div class="store-strip-title">
            <h3>FIND OUTLETS NEAR YOU</h3>
            <span class="store-strip-line"></span>
        </div>

        <div class="store-strip-list">
            <div class="store-item">Haneul Chicken Quận 1</div>
            <div class="store-item">Haneul Chicken Phú Nhuận</div>
            <div class="store-item">Haneul Chicken Gò Vấp</div>
            <div class="store-item">Haneul Chicken Thủ Đức</div>
        </div>
    </div>
</section>

<section class="news-footer-section">

    <!-- ====== NEWS / BAN TIN ====== -->
    <section class="news-section">
        <div class="news-container">
            <div class="news-heading">
                <h2>PROMOTIONS &amp; UPDATES</h2>
                <span class="news-heading-line"></span>
            </div>

            <div class="news-grid">
                <?php foreach (($newsList ?? []) as $news): ?>
                    <?php
                    $newsId = (int)($news['id_tin_tuc'] ?? 0);
                    $newsSlug = trim((string)($news['slug'] ?? ''));
                    $newsTitle = $news['tieu_de'] ?? 'Bài viết';
                    $newsDesc = $news['tom_tat'] ?? '';
                    $newsImage = $news['anh_dai_dien'] ?? '/cua_hang_ga_ran/assets/images/placeholder.jpg';
                    $newsType = $news['loai_tin'] ?? 'Promotions';

                    $newsLink = $newsSlug !== ''
                        ? 'index.php?page=news_detail&slug=' . urlencode($newsSlug)
                        : 'index.php?page=news_detail&id=' . $newsId;
                    ?>
                    <article class="news-item">
                        <div class="news-thumb">
                            <a href="<?= h($newsLink) ?>">
                                <img src="<?= h($newsImage) ?>" alt="<?= h($newsTitle) ?>">
                            </a>
                        </div>

                        <div class="news-content">
                            <h3>
                                <a href="<?= h($newsLink) ?>"><?= h($newsTitle) ?></a>
                            </h3>

                            <p><?= h($newsDesc) ?></p>

                            <span class="news-tag"><?= h($newsType) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="news-action">
                <a href="index.php?page=news" class="news-view-all-btn">View All News</a>
            </div>
        </div>
    </section>

    <!-- ====== CUSTOMER REVIEWS ====== -->
    <section class="reviews-section">
        <div class="reviews-container">
            <div class="reviews-box">

                <div class="reviews-head">
                    <div class="reviews-head-left">
                        <h2>Customer Reviews</h2>
                        <span class="reviews-line"></span>
                        <p>
                            Những chia sẻ thật từ khách hàng sau khi trải nghiệm món ăn và dịch vụ tại Haneul Chicken.
                        </p>
                    </div>

                    <div class="reviews-score">
                        <strong>4.9/5</strong>
                        <div class="reviews-stars">★★★★★</div>
                        <span>Dựa trên đánh giá nổi bật từ khách hàng</span>
                    </div>
                </div>

                <div class="reviews-grid">
                    <?php foreach (($reviews ?? []) as $review): ?>
                        <?php
                        $reviewName = $review['ten_khach_hang'] ?? $review['ho_ten'] ?? $review['ten'] ?? 'Khách hàng';
                        $reviewRole = $review['vai_tro_hien_thi'] ?? 'Khách hàng';
                        $reviewText = $review['noi_dung'] ?? $review['binh_luan'] ?? $review['comment'] ?? '';
                        $reviewRate = (int)($review['so_sao'] ?? $review['rating'] ?? 5);

                        $initials = '';
                        foreach (explode(' ', trim($reviewName)) as $part) {
                            if ($part !== '') {
                                $initials .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
                            }
                        }
                        $initials = mb_substr($initials, 0, 2, 'UTF-8');
                        ?>
                        <article class="review-card">
                            <div class="review-top">
                                <div class="review-avatar"><?= h($initials) ?></div>
                                <div class="review-meta">
                                    <h3><?= h($reviewName) ?></h3>
                                    <span><?= h($reviewRole) ?></span>
                                </div>
                            </div>

                            <div class="review-rating">
                                <?= str_repeat('★', max(0, min(5, $reviewRate))) ?>
                            </div>

                            <p><?= h($reviewText) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="review-action">
                    <a href="index.php?page=reviews" class="review-btn">Read More Reviews</a>
                </div>

            </div>
        </div>
    </section>

</section>