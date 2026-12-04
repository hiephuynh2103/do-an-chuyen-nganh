<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$cart = $_SESSION['cart'] ?? [];
$cartItems = array_values($cart);

$cartTotal = 0;
$cartCount = 0;

foreach ($cartItems as $item) {
    $qty = (int)($item['qty'] ?? $item['quantity'] ?? 1);
    $price = (float)($item['price'] ?? 0);
    $cartTotal += $price * $qty;
    $cartCount += $qty;
}

$shippingFee = 30000;
$previewTotal = $cartTotal + $shippingFee;

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>

<section class="cart-page">
    <section class="cart-hero">
        <div class="cart-hero-overlay"></div>
        <div class="cart-hero-content">
            <h1>View Order</h1>
            <span class="cart-hero-line"></span>
        </div>
    </section>

    <section class="cart-section">
        <div class="cart-container">
            <?php if ($success): ?>
                <div class="cart-alert cart-alert-success"><?= h($success) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="cart-alert cart-alert-error"><?= h($error) ?></div>
            <?php endif; ?>

            <?php if (empty($cartItems)): ?>
                <div class="cart-empty">
                    <h2>Giỏ hàng của bạn đang trống</h2>
                    <p>Hãy quay lại menu để chọn món và thêm vào giỏ hàng.</p>
                    <a href="index.php?page=menu" class="cart-primary-btn">Explore Menu</a>
                </div>
            <?php else: ?>
                <div class="cart-layout">
                    <div class="cart-list-wrap">
                        <div class="cart-list-head">
                            <h2>Giỏ Hàng</h2>
                            <span><?= $cartCount ?> món</span>
                        </div>

                        <div class="cart-list">
                            <?php foreach ($cart as $key => $item): ?>
                                <?php
                                $qty = (int)($item['qty'] ?? $item['quantity'] ?? 1);
                                $price = (float)($item['price'] ?? 0);
                                $lineTotal = $price * $qty;
                                $image = $item['image'] ?? '/cua_hang_ga_ran/assets/images/placeholder.jpg';
                                $name = $item['name'] ?? 'Món ăn';
                                ?>
                                <article class="cart-item">
                                    <div class="cart-item-thumb">
                                        <img src="<?= h($image) ?>" alt="<?= h($name) ?>">
                                    </div>

                                    <div class="cart-item-body">
                                        <div class="cart-item-top">
                                            <div>
                                                <h3><?= h($name) ?></h3>
                                                <span class="cart-item-type">
                                                    <?= h(($item['type'] ?? 'product') === 'combo' ? 'Combo' : 'Món lẻ') ?>
                                                </span>
                                            </div>

                                            <a href="index.php?page=cart_remove&key=<?= urlencode($key) ?>"
                                                class="cart-remove-btn"
                                                aria-label="Xóa món này">
                                                ×
                                            </a>
                                        </div>

                                        <div class="cart-item-bottom">
                                            <div class="cart-qty-box">
                                                <a href="index.php?page=cart_update&key=<?= urlencode($key) ?>&action=down" class="cart-qty-btn">−</a>
                                                <span><?= $qty ?></span>
                                                <a href="index.php?page=cart_update&key=<?= urlencode($key) ?>&action=up" class="cart-qty-btn">+</a>
                                            </div>

                                            <div class="cart-prices">
                                                <strong><?= number_format($lineTotal, 0, ',', '.') ?>đ</strong>
                                                <small><?= number_format($price, 0, ',', '.') ?>đ / phần</small>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <aside class="cart-summary">
                        <div class="cart-summary-card">
                            <h3>Tổng hóa đơn</h3>

                            <div class="cart-summary-row">
                                <span>Tạm tính</span>
                                <strong><?= number_format($cartTotal, 0, ',', '.') ?>đ</strong>
                            </div>

                            <div class="cart-summary-row">
                                <span>Phí giao hàng</span>
                                <strong><?= number_format($shippingFee, 0, ',', '.') ?>đ</strong>
                            </div>

                            <div class="cart-summary-divider"></div>

                            <div class="cart-summary-row total">
                                <span>Tổng dự kiến</span>
                                <strong><?= number_format($previewTotal, 0, ',', '.') ?>đ</strong>
                            </div>

                            <a href="index.php?page=checkout" class="cart-primary-btn cart-primary-btn-block">
                                Tiến Hành thanh toán
                            </a>

                            <a href="index.php?page=menu" class="cart-secondary-btn cart-primary-btn-block">
                                Tiếp tục mua sắm
                            </a>
                        </div>
                    </aside>
                </div>
            <?php endif; ?>
        </div>
    </section>
</section>