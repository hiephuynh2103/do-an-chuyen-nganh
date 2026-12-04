<?php
$categories = $categories ?? [];
$products = $products ?? [];
$currentCateId = $currentCateId ?? 0;
$currentCategory = $currentCategory ?? null;
$cartSession = $_SESSION['cart'] ?? [];

if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('menuCategoryIcon')) {
    function menuCategoryIcon($name)
    {
        $name = mb_strtolower(trim((string)$name), 'UTF-8');

        if (str_contains($name, 'signature')) return 'fa-drumstick-bite';
        if (str_contains($name, 'set') || str_contains($name, 'combo')) return 'fa-box-open';
        if (str_contains($name, 'side')) return 'fa-bowl-food';
        if (str_contains($name, 'dessert')) return 'fa-ice-cream';
        if (str_contains($name, 'mocktail')) return 'fa-martini-glass-citrus';
        if (str_contains($name, 'beverage') || str_contains($name, 'drink')) return 'fa-mug-hot';
        if (str_contains($name, 'nước')) return 'fa-mug-hot';
        if (str_contains($name, 'món phụ')) return 'fa-bowl-food';

        return 'fa-utensils';
    }
}

$cartCount = 0;
foreach ($cartSession as $cartItem) {
    $cartCount += (int)($cartItem['qty'] ?? $cartItem['quantity'] ?? 1);
}

$menuIntroTitle = $currentCategory['ten_danh_muc'] ?? 'Signature';
$menuIntroHeading = 'Where Flavor Meets Mastery';
$menuIntroText = !empty($currentCategory['mo_ta'])
    ? $currentCategory['mo_ta']
    : 'Khám phá những món chủ lực mang dấu ấn riêng của cửa hàng với hương vị cân bằng, chỉn chu và hiện đại.';
?>

<section class="menu-page">
    <a href="index.php?page=cart_view"
        class="menu-cart-fab"
        id="menuCartFab"
        aria-label="Mở giỏ hàng">
        <span class="menu-cart-fab-badge" id="menuCartCount"><?= $cartCount ?></span>

        <span class="menu-cart-fab-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <path d="M3 5h2l1.2 5.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20 7H7" />
                <circle cx="10" cy="18" r="1.6" />
                <circle cx="17" cy="18" r="1.6" />
            </svg>
        </span>

        <span class="menu-cart-fab-text">GIỎ HÀNG</span>
    </a>

    <section class="menu-hero">
        <div class="menu-hero-overlay"></div>
        <div class="menu-hero-content">
            <h1 class="menu-hero-title"><?= h($currentCategory['ten_danh_muc'] ?? 'Thực đơn') ?></h1>
            <span class="menu-hero-line"></span>
        </div>
    </section>

    <section class="menu-tabs-section">
        <div class="menu-tabs-wrap">
            <div class="menu-tabs">
                <?php foreach ($categories as $category): ?>
                    <a href="index.php?page=menu&cate_id=<?= (int)$category['id_danh_muc'] ?>"
                        class="menu-tab <?= ((int)$currentCateId === (int)$category['id_danh_muc']) ? 'active' : '' ?>">
                        <i class="fas <?= h(menuCategoryIcon($category['ten_danh_muc'] ?? '')) ?>"></i>
                        <span><?= h($category['ten_danh_muc']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="menu-content">
        <div class="menu-intro">
            <div class="menu-intro-left">
                <h2><?= h($menuIntroTitle) ?></h2>
                <span class="menu-intro-line"></span>
            </div>

            <div class="menu-intro-right">
                <span class="menu-intro-quote menu-intro-quote-top">“</span>

                <div class="menu-intro-box">
                    <h3><?= h($menuIntroHeading) ?></h3>
                    <p><?= h($menuIntroText) ?></p>
                </div>

                <span class="menu-intro-quote menu-intro-quote-bottom">”</span>
            </div>
        </div>

        <?php if (!empty($products)): ?>
            <div class="menu-grid">
                <?php foreach ($products as $item): ?>
                    <?php
                    $itemImage = !empty($item['hinh_anh_chinh']) ? $item['hinh_anh_chinh'] : '/cua_hang_ga_ran/assets/images/placeholder.jpg';
                    $addUrl = 'index.php?page=cart_add&id=' . (int)$item['id_san_pham'] . '&type=product&ajax=1';
                    ?>
                    <article class="menu-item-card">
                        <div class="menu-item-thumb">
                            <img src="<?= h($itemImage) ?>" alt="<?= h($item['ten_san_pham']) ?>">
                        </div>

                        <div class="menu-item-body">
                            <h3 class="menu-item-name"><?= h($item['ten_san_pham']) ?></h3>

                            <div class="menu-item-desc">
                                <?= h($item['mo_ta'] ?? '') ?>
                            </div>

                            <div class="menu-item-bottom">
                                <span class="menu-item-price">
                                    <?= number_format((float)($item['gia_ban'] ?? 0), 0, ',', '.') ?>đ
                                </span>

                                <a class="menu-add-btn"
                                    href="<?= h($addUrl) ?>"
                                    data-add-to-cart
                                    data-item-image="<?= h($itemImage) ?>"
                                    title="Thêm vào giỏ hàng"
                                    aria-label="Thêm <?= h($item['ten_san_pham']) ?> vào giỏ hàng">
                                    <span class="menu-add-btn-plus">+</span>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="menu-empty">
                <p>Danh mục này hiện chưa có món nào để hiển thị.</p>
            </div>
        <?php endif; ?>
    </section>
</section>