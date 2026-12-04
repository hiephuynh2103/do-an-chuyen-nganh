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

$discount = (float)($discount ?? 0);
$shippingFee = (float)($shipping_fee ?? 30000);
$finalTotal = (float)($final_total ?? ($cartTotal + $shippingFee - $discount));
$currentVoucher = $_SESSION['voucher']['code'] ?? '';

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);

$customerInfo = $customer_info ?? [];

$prefillName = $customerInfo['ho_ten'] ?? '';
$prefillPhone = $customerInfo['so_dien_thoai'] ?? '';
$prefillEmail = $customerInfo['email'] ?? '';
?>

<section class="checkout-page">
    <section class="checkout-hero">
        <div class="checkout-hero-overlay"></div>
        <div class="checkout-hero-content">
            <h1>Oder Confirm</h1>
            <span class="checkout-hero-line"></span>
        </div>
    </section>
    <section class="checkout-shell">
        <div class="checkout-container">
            <div class="checkout-page-head">
                <p class="checkout-page-kicker">HANEUL CHICKEN</p>
                <h1>Xác nhận đơn hàng</h1>
            </div>

            <?php if ($success): ?>
                <div class="checkout-alert checkout-alert-success"><?= h($success) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="checkout-alert checkout-alert-error"><?= h($error) ?></div>
            <?php endif; ?>

            <?php if (empty($cartItems)): ?>
                <div class="checkout-empty">
                    <h2>Giỏ hàng của bạn đang trống</h2>
                    <p>Hãy quay lại thực đơn để chọn món trước khi tiến hành thanh toán.</p>
                    <a href="index.php?page=menu" class="checkout-main-btn">Khám phá thực đơn</a>
                </div>
            <?php else: ?>
                <form action="index.php?page=checkout_process" method="POST" class="checkout-layout">
                    <div class="checkout-main">
                        <section class="checkout-card checkout-form-card">
                            <div class="checkout-card-head">
                                <h2>Thông tin nhận hàng</h2>
                            </div>

                            <div class="checkout-grid">
                                <div class="checkout-field checkout-field-full">
                                    <label for="ten_nguoi_nhan">Họ và tên *</label>
                                    <input
                                        type="text"
                                        id="ten_nguoi_nhan"
                                        name="ten_nguoi_nhan"
                                        placeholder="Nhập họ và tên người nhận"
                                        value="<?= h($prefillName) ?>"
                                        required>
                                </div>

                                <div class="checkout-field">
                                    <label for="so_dien_thoai">Số điện thoại *</label>
                                    <input
                                        type="text"
                                        id="so_dien_thoai"
                                        name="so_dien_thoai"
                                        placeholder="Ví dụ: 09xxxxxxxx"
                                        value="<?= h($prefillPhone) ?>"
                                        required>
                                </div>

                                <div class="checkout-field">
                                    <label for="email">Email (nhận hóa đơn)</label>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        placeholder="example@email.com"
                                        value="<?= h($prefillEmail) ?>">
                                </div>

                                <div class="checkout-field checkout-field-full">
                                    <label for="dia_chi">Địa chỉ giao hàng *</label>
                                    <textarea
                                        id="dia_chi"
                                        name="dia_chi"
                                        rows="4"
                                        placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố"
                                        required></textarea>
                                </div>

                                <div class="checkout-field checkout-field-full">
                                    <label for="ghi_chu">Ghi chú</label>
                                    <textarea
                                        id="ghi_chu"
                                        name="ghi_chu"
                                        rows="4"
                                        placeholder="Ví dụ: Giao giờ hành chính, ít cay, gọi trước khi giao..."></textarea>
                                </div>
                            </div>
                        </section>
                    </div>

                    <aside class="checkout-side">
                        <section class="checkout-card checkout-voucher-card">
                            <div class="checkout-card-head">
                                <h3>Mã giảm giá</h3>
                            </div>

                            <div class="voucher-box">
                                <div class="voucher-row">
                                    <input
                                        type="text"
                                        id="voucher_code"
                                        name="voucher_code"
                                        value="<?= h($currentVoucher) ?>"
                                        placeholder="Nhập mã khuyến mãi">
                                    <button type="submit" formaction="index.php?page=checkout_apply_voucher">Áp dụng</button>
                                </div>

                                <?php if (!empty($_SESSION['voucher'])): ?>
                                    <div class="voucher-active">
                                        <span>Đang dùng: <strong><?= h($_SESSION['voucher']['code']) ?></strong></span>
                                        <a href="index.php?page=checkout_remove_voucher">Bỏ mã</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </section>

                        <section class="checkout-card checkout-summary-card">
                            <div class="checkout-card-head">
                                <h3>Đơn hàng của bạn</h3>
                            </div>

                            <div class="checkout-summary-items">
                                <?php foreach ($cartItems as $item): ?>
                                    <?php
                                    $qty = (int)($item['qty'] ?? $item['quantity'] ?? 1);
                                    $price = (float)($item['price'] ?? 0);
                                    $lineTotal = $price * $qty;
                                    $name = $item['name'] ?? 'Món ăn';
                                    ?>
                                    <div class="checkout-summary-item">
                                        <div class="checkout-summary-item-info">
                                            <strong><?= h($name) ?></strong>
                                            <span>Số lượng: <?= $qty ?></span>
                                        </div>
                                        <div class="checkout-summary-item-price">
                                            <?= number_format($lineTotal, 0, ',', '.') ?>đ
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="checkout-summary-totals">
                                <div class="checkout-total-row">
                                    <span>Tạm tính</span>
                                    <strong><?= number_format($cartTotal, 0, ',', '.') ?>đ</strong>
                                </div>

                                <div class="checkout-total-row">
                                    <span>Phí vận chuyển</span>
                                    <strong><?= number_format($shippingFee, 0, ',', '.') ?>đ</strong>
                                </div>

                                <div class="checkout-total-row checkout-total-discount">
                                    <span>Giảm giá</span>
                                    <strong>-<?= number_format($discount, 0, ',', '.') ?>đ</strong>
                                </div>

                                <div class="checkout-total-divider"></div>

                                <div class="checkout-total-row checkout-total-grand">
                                    <span>Tổng cộng</span>
                                    <strong><?= number_format($finalTotal, 0, ',', '.') ?>đ</strong>
                                </div>
                            </div>
                        </section>

                        <section class="checkout-card checkout-payment-card">
                            <div class="checkout-card-head">
                                <h3>Phương thức thanh toán</h3>
                            </div>

                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="cod" checked>
                                    <span class="payment-option-ui"></span>
                                    <span class="payment-option-label">Thanh toán khi nhận hàng (COD)</span>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="momo">
                                    <span class="payment-option-ui"></span>
                                    <span class="payment-option-label">Thanh toán qua ví MoMo</span>
                                </label>
                            </div>

                            <div class="momo-demo" id="momoDemo">
                                <div class="momo-demo-qr">
                                    <div class="momo-demo-qr-inner">QR</div>
                                </div>
                                <div class="momo-demo-text">
                                    <p>Quét mã QR bằng ứng dụng MoMo để thanh toán</p>
                                </div>
                            </div>
                        </section>

                        <div class="checkout-action">
                            <button type="submit" class="checkout-main-btn">Đặt hàng ngay</button>
                        </div>
                    </aside>
                </form>
            <?php endif; ?>
        </div>
    </section>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentInputs = document.querySelectorAll('input[name="payment_method"]');
        const momoDemo = document.getElementById('momoDemo');

        function syncPaymentState() {
            const selected = document.querySelector('input[name="payment_method"]:checked');
            if (!selected) return;

            if (selected.value === 'momo') {
                momoDemo?.classList.add('is-show');
            } else {
                momoDemo?.classList.remove('is-show');
            }
        }

        paymentInputs.forEach((input) => {
            input.addEventListener('change', syncPaymentState);
        });

        syncPaymentState();
    });
</script>