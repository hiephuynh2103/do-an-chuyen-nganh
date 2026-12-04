<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$order = $order ?? [];
$orderDetails = $order_details ?? [];

$orderCode = $order['ma_don_hang'] ?? '';
$orderDate = $order['ngay_dat_hang'] ?? '';
$receiver = $order['ten_nguoi_nhan'] ?? '';
$phone = $order['so_dien_thoai'] ?? '';
$address = $order['dia_chi_giao_hang'] ?? '';
$note = $order['ghi_chu'] ?? '';
$paymentMethod = $order['phuong_thuc_thanh_toan'] ?? 'cod';
$paymentStatus = $order['trang_thai_thanh_toan'] ?? 'chua_thanh_toan';
$orderStatus = $order['trang_thai'] ?? 'cho_xac_nhan';

$subtotal = (float)($order['tong_tien'] ?? 0);
$shippingFee = (float)($order['phi_van_chuyen'] ?? 0);
$discount = (float)($order['giam_gia'] ?? 0);
$finalTotal = (float)($order['thanh_tien'] ?? 0);

function paymentMethodLabel($method)
{
    return match ($method) {
        'momo' => 'Ví MoMo',
        'cod' => 'Thanh toán khi nhận hàng',
        'tien_mat' => 'Tiền mặt',
        'chuyen_khoan' => 'Chuyển khoản',
        'the_atm' => 'Thẻ ATM',
        'vi_dien_tu' => 'Ví điện tử',
        'qr_code' => 'QR Code',
        default => ucfirst((string)$method),
    };
}

function paymentStatusLabel($status)
{
    return $status === 'da_thanh_toan' ? 'Đã thanh toán' : 'Chưa thanh toán';
}

function orderStatusLabel($status)
{
    return match ($status) {
        'cho_xac_nhan' => 'Chờ xác nhận',
        'dang_chuan_bi' => 'Đang chuẩn bị',
        'dang_giao' => 'Đang giao',
        'hoan_thanh' => 'Hoàn thành',
        'da_huy' => 'Đã hủy',
        default => ucfirst((string)$status),
    };
}
?>

<style>
    .success-page {
        background: #efefef;
        padding: 40px 20px 72px;
    }

    .success-container {
        max-width: 1180px;
        margin: 0 auto;
    }

    .success-hero {
        position: relative;
        overflow: hidden;
        border-radius: 30px;
        padding: 34px 34px 30px;
        background: linear-gradient(135deg, #2b1a14 0%, #43281d 100%);
        color: #fff;
        box-shadow: 0 16px 34px rgba(36, 23, 18, .12);
        margin-bottom: 24px;
    }

    .success-hero::after {
        content: "";
        position: absolute;
        right: -60px;
        top: -60px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .06);
    }

    .success-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(255, 255, 255, .12);
        font-family: 'Inter', sans-serif;
        font-size: .9rem;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .success-hero h1 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 2.2rem;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: .02em;
        max-width: 760px;
    }

    .success-hero p {
        margin-top: 12px;
        max-width: 760px;
        font-size: 1rem;
        line-height: 1.85;
        color: rgba(255, 255, 255, .86);
    }

    .success-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 22px;
    }

    .success-btn,
    .success-btn-soft {
        min-height: 48px;
        padding: 0 22px;
        border-radius: 999px;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-family: 'Inter', sans-serif;
        font-size: .92rem;
        font-weight: 700;
        transition: .2s ease;
    }

    .success-btn {
        background: linear-gradient(135deg, #c89a53, #a97d3f);
        color: #fff;
        box-shadow: 0 12px 24px rgba(169, 125, 63, .22);
    }

    .success-btn-soft {
        background: rgba(255, 255, 255, .12);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .14);
    }

    .success-btn:hover,
    .success-btn-soft:hover {
        transform: translateY(-1px);
    }

    .success-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(320px, .9fr);
        gap: 24px;
    }

    .success-card {
        background: #fff;
        border-radius: 26px;
        border: 1px solid rgba(36, 23, 18, .05);
        box-shadow: 0 14px 32px rgba(36, 23, 18, .06);
        overflow: hidden;
    }

    .success-card-head {
        padding: 20px 22px;
        border-bottom: 1px solid rgba(36, 23, 18, .06);
        background: linear-gradient(180deg, #fffdf9 0%, #f8f1e8 100%);
    }

    .success-card-head h2 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 1.1rem;
        font-weight: 700;
        color: #241712;
    }

    .success-card-body {
        padding: 22px;
    }

    .success-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .success-info-item {
        background: #fbf7f1;
        border: 1px solid rgba(36, 23, 18, .05);
        border-radius: 18px;
        padding: 14px 15px;
    }

    .success-info-label {
        display: block;
        margin-bottom: 6px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #9a8c82;
        font-family: 'Inter', sans-serif;
        font-weight: 700;
    }

    .success-info-value {
        font-size: .96rem;
        line-height: 1.7;
        color: #3f332e;
    }

    .success-bill-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .success-bill-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 14px;
        background: #fbf7f1;
        border: 1px solid rgba(36, 23, 18, .05);
        border-radius: 18px;
    }

    .success-bill-thumb {
        width: 72px;
        height: 72px;
        border-radius: 16px;
        overflow: hidden;
        background: #ece3d7;
        flex-shrink: 0;
    }

    .success-bill-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .success-bill-main {
        flex: 1;
        min-width: 0;
    }

    .success-bill-main strong {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: .98rem;
        font-weight: 700;
        color: #241712;
        margin-bottom: 4px;
        line-height: 1.45;
    }

    .success-bill-main span {
        display: block;
        color: #746a63;
        font-size: .9rem;
        line-height: 1.6;
    }

    .success-bill-price {
        text-align: right;
        white-space: nowrap;
        font-family: 'Inter', sans-serif;
        font-size: .95rem;
        font-weight: 800;
        color: #241712;
    }

    .success-total-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .success-total-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        font-size: .97rem;
        color: #4b3f39;
    }

    .success-total-row strong {
        font-family: 'Inter', sans-serif;
        color: #241712;
    }

    .success-total-row.final {
        margin-top: 4px;
        padding-top: 12px;
        border-top: 1px solid rgba(36, 23, 18, .08);
        font-size: 1.08rem;
    }

    .success-note {
        margin-top: 16px;
        background: #fffaf0;
        border: 1px dashed rgba(200, 154, 83, .35);
        border-radius: 16px;
        padding: 14px 15px;
        font-size: .92rem;
        line-height: 1.75;
        color: #6e5e52;
    }

    @media (max-width: 980px) {
        .success-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 720px) {
        .success-page {
            padding: 28px 14px 56px;
        }

        .success-hero {
            padding: 24px 18px 22px;
            border-radius: 22px;
        }

        .success-hero h1 {
            font-size: 1.55rem;
        }

        .success-info-grid {
            grid-template-columns: 1fr;
        }

        .success-bill-item {
            flex-direction: column;
        }

        .success-bill-price {
            text-align: left;
        }
    }
</style>

<section class="success-page">
    <div class="success-container">

        <div class="success-hero">
            <div class="success-badge">
                <i class="fas fa-circle-check"></i>
                <span>Order Successfully Placed</span>
            </div>

            <h1>Đặt hàng thành công, Haneul đang chuẩn bị đơn của bạn!</h1>
            <p>
                Cảm ơn bạn đã tin tưởng Haneul Chicken. Đơn hàng của bạn đã được ghi nhận thành công và sẽ sớm được xác nhận bởi hệ thống.
                Vui lòng lưu lại mã đơn để tiện theo dõi.
            </p>

            <div class="success-actions">
                <a href="index.php?page=home" class="success-btn">
                    <i class="fas fa-house"></i>
                    <span>Về trang chủ</span>
                </a>

                <a href="index.php?page=profile#orders" class="success-btn-soft">
                    <i class="fas fa-receipt"></i>
                    <span>Xem lịch sử đơn hàng</span>
                </a>
            </div>
        </div>

        <div class="success-grid">
            <div class="success-card">
                <div class="success-card-head">
                    <h2>Thông tin đơn hàng</h2>
                </div>

                <div class="success-card-body">
                    <div class="success-info-grid">
                        <div class="success-info-item">
                            <span class="success-info-label">Mã đơn hàng</span>
                            <div class="success-info-value"><strong><?= h($orderCode) ?></strong></div>
                        </div>

                        <div class="success-info-item">
                            <span class="success-info-label">Ngày đặt</span>
                            <div class="success-info-value"><?= h($orderDate) ?></div>
                        </div>

                        <div class="success-info-item">
                            <span class="success-info-label">Người nhận</span>
                            <div class="success-info-value"><?= h($receiver) ?></div>
                        </div>

                        <div class="success-info-item">
                            <span class="success-info-label">Số điện thoại</span>
                            <div class="success-info-value"><?= h($phone) ?></div>
                        </div>

                        <div class="success-info-item">
                            <span class="success-info-label">Thanh toán</span>
                            <div class="success-info-value"><?= h(paymentMethodLabel($paymentMethod)) ?></div>
                        </div>

                        <div class="success-info-item">
                            <span class="success-info-label">Trạng thái thanh toán</span>
                            <div class="success-info-value"><?= h(paymentStatusLabel($paymentStatus)) ?></div>
                        </div>

                        <div class="success-info-item" style="grid-column: 1 / -1;">
                            <span class="success-info-label">Địa chỉ giao hàng</span>
                            <div class="success-info-value"><?= h($address) ?></div>
                        </div>

                        <?php if (!empty($note)): ?>
                            <div class="success-info-item" style="grid-column: 1 / -1;">
                                <span class="success-info-label">Ghi chú</span>
                                <div class="success-info-value"><?= h($note) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="success-note">
                        Trạng thái hiện tại: <strong><?= h(orderStatusLabel($orderStatus)) ?></strong>.
                        Hệ thống sẽ cập nhật tiếp khi đơn được chuẩn bị và giao đi.
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:24px;">
                <div class="success-card">
                    <div class="success-card-head">
                        <h2>Món đã đặt</h2>
                    </div>

                    <div class="success-card-body">
                        <div class="success-bill-list">
                            <?php foreach ($orderDetails as $item): ?>
                                <?php
                                $img = $item['hinh_anh_hien_thi'] ?? 'assets/images/placeholder.jpg';
                                $name = $item['ten_hien_thi'] ?? $item['ten_san_pham'] ?? 'Sản phẩm';
                                $qty = (int)($item['so_luong'] ?? 1);
                                $price = (float)($item['thanh_tien'] ?? 0);
                                ?>
                                <div class="success-bill-item">
                                    <div class="success-bill-thumb">
                                        <img src="<?= h($img) ?>" alt="<?= h($name) ?>">
                                    </div>

                                    <div class="success-bill-main">
                                        <strong><?= h($name) ?></strong>
                                        <span>Số lượng: <?= $qty ?></span>
                                    </div>

                                    <div class="success-bill-price">
                                        <?= number_format($price, 0, ',', '.') ?>đ
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="success-card">
                    <div class="success-card-head">
                        <h2>Tổng thanh toán</h2>
                    </div>

                    <div class="success-card-body">
                        <div class="success-total-list">
                            <div class="success-total-row">
                                <span>Tạm tính</span>
                                <strong><?= number_format($subtotal, 0, ',', '.') ?>đ</strong>
                            </div>

                            <div class="success-total-row">
                                <span>Phí vận chuyển</span>
                                <strong><?= number_format($shippingFee, 0, ',', '.') ?>đ</strong>
                            </div>

                            <div class="success-total-row">
                                <span>Giảm giá</span>
                                <strong>-<?= number_format($discount, 0, ',', '.') ?>đ</strong>
                            </div>

                            <div class="success-total-row final">
                                <span>Tổng cộng</span>
                                <strong><?= number_format($finalTotal, 0, ',', '.') ?>đ</strong>
                            </div>
                        </div>

                        <div class="success-note">
                            Nếu bạn đã thanh toán online, hệ thống sẽ ghi nhận ngay sau khi cổng thanh toán trả kết quả.
                            Nếu bạn chọn COD, vui lòng chuẩn bị đúng số tiền khi nhận hàng.
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>