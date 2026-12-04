<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$orderData = $order ?? [];
$orderItems = $order_items ?? $items ?? [];

if (!function_exists('orderStatusBadge')) {
    function orderStatusBadge($statusRaw)
    {
        $status = strtolower((string)$statusRaw);

        $map = [
            'cho_xac_nhan' => ['Chờ xác nhận', 'warning'],
            'pending' => ['Chờ xác nhận', 'warning'],
            'dang_xu_ly' => ['Đang xử lý', 'info'],
            'processing' => ['Đang xử lý', 'info'],
            'dang_giao' => ['Đang giao', 'soft'],
            'shipping' => ['Đang giao', 'soft'],
            'da_giao' => ['Hoàn thành', 'success'],
            'hoan_thanh' => ['Hoàn thành', 'success'],
            'completed' => ['Hoàn thành', 'success'],
            'success' => ['Hoàn thành', 'success'],
            'da_huy' => ['Đã hủy', 'danger'],
            'cancelled' => ['Đã hủy', 'danger'],
        ];

        [$label, $type] = $map[$status] ?? [ucwords(str_replace('_', ' ', $statusRaw ?: 'Không rõ')), 'muted'];
        return '<span class="hn-badge hn-badge-' . $type . '">' . h($label) . '</span>';
    }
}

$totalAmount = (float)($orderData['thanh_tien'] ?? $orderData['tong_tien'] ?? $orderData['total_amount'] ?? 0);
$shippingFee = (float)($orderData['phi_van_chuyen'] ?? 0);
$discount = (float)($orderData['giam_gia'] ?? 0);
$subTotal = max(0, $totalAmount - $shippingFee + $discount);
$orderCode = $orderData['ma_don_hang'] ?? ('#' . (int)($orderData['id_don_hang'] ?? $orderData['id'] ?? 0));
$orderDate = $orderData['ngay_dat_hang'] ?? $orderData['ngay_dat'] ?? $orderData['created_at'] ?? $orderData['ngay_tao'] ?? '—';
?>

<style>
    .hn-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .hn-topbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }

    .hn-topbar h1 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 30px;
        line-height: 1.15;
        color: #241712;
        font-weight: 800;
    }

    .hn-topbar p {
        margin: 8px 0 0;
        color: #6c625d;
        font-size: 15px;
        line-height: 1.7;
    }

    .hn-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: #7b6d63;
        font-weight: 600;
        font-size: 14px;
    }

    .hn-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(320px, .75fr);
        gap: 24px;
    }

    .hn-stack {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .hn-card {
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 24px;
        box-shadow: 0 14px 28px rgba(36, 23, 18, .05);
        overflow: hidden;
    }

    .hn-card-head {
        padding: 20px 22px;
        border-bottom: 1px solid rgba(36, 23, 18, .06);
        background: linear-gradient(180deg, #fffdf9 0%, #f8f1e8 100%);
    }

    .hn-card-head h2 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 20px;
        color: #241712;
        font-weight: 700;
    }

    .hn-card-body {
        padding: 22px;
    }

    .hn-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 30px;
        padding: 0 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
    }

    .hn-badge-success {
        background: #eaf7ee;
        color: #1f8f4d;
    }

    .hn-badge-warning {
        background: #fff6e8;
        color: #c07d18;
    }

    .hn-badge-info {
        background: #eef5ff;
        color: #2b6fd6;
    }

    .hn-badge-soft {
        background: #f4efe8;
        color: #6c625d;
    }

    .hn-badge-danger {
        background: #fff1ef;
        color: #d04d3f;
    }

    .hn-badge-muted {
        background: #f1ece6;
        color: #8a7b71;
    }

    .hn-order-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .hn-summary-box {
        background: #fbf7f1;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 18px;
        padding: 16px;
    }

    .hn-summary-box .label {
        font-size: 13px;
        color: #8a7b71;
        margin-bottom: 8px;
    }

    .hn-summary-box .value {
        font-family: 'Inter', sans-serif;
        font-size: 20px;
        font-weight: 800;
        color: #241712;
    }

    .hn-info-list {
        display: grid;
        gap: 16px;
    }

    .hn-info-item {
        padding-bottom: 14px;
        border-bottom: 1px dashed rgba(36, 23, 18, .10);
    }

    .hn-info-item:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .hn-info-label {
        display: block;
        font-size: 13px;
        color: #8a7b71;
        margin-bottom: 6px;
    }

    .hn-info-value {
        font-size: 15px;
        color: #2d211c;
        line-height: 1.7;
    }

    .hn-items {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .hn-item {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        padding: 16px;
        background: #fbf7f1;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 18px;
    }

    .hn-item-name {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #241712;
        margin-bottom: 6px;
    }

    .hn-item-meta {
        color: #7d736d;
        font-size: 13px;
        line-height: 1.6;
    }

    .hn-item-price {
        text-align: right;
        white-space: nowrap;
    }

    .hn-item-price strong {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        color: #241712;
        margin-bottom: 4px;
    }

    .hn-total-box {
        display: grid;
        gap: 12px;
    }

    .hn-total-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        font-size: 15px;
        color: #4b3f39;
    }

    .hn-total-row strong {
        font-family: 'Inter', sans-serif;
        color: #241712;
    }

    .hn-total-row.is-final {
        margin-top: 6px;
        padding-top: 12px;
        border-top: 1px solid rgba(36, 23, 18, .08);
        font-size: 17px;
    }

    .hn-status-form {
        margin-top: 18px;
        display: grid;
        gap: 12px;
    }

    .hn-select {
        width: 100%;
        border: 1px solid #e4d8c9;
        background: #fffdf9;
        border-radius: 14px;
        padding: 12px 14px;
        font-size: 14px;
        color: #2e211b;
        outline: none;
    }

    .hn-btn-primary {
        min-height: 44px;
        padding: 0 18px;
        border-radius: 999px;
        border: none;
        background: linear-gradient(135deg, #c89a53, #a97d3f);
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    @media (max-width: 1100px) {
        .hn-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 780px) {
        .hn-order-summary {
            grid-template-columns: 1fr;
        }

        .hn-item {
            flex-direction: column;
        }

        .hn-item-price {
            text-align: left;
        }
    }
</style>

<div class="hn-page">
    <div class="hn-topbar">
        <div>
            <h1>Chi tiết đơn hàng <?= h($orderCode) ?></h1>
            <p>Xem thông tin khách hàng, sản phẩm đặt mua và giá trị thanh toán của đơn hàng.</p>
        </div>

        <a href="index.php?page=admin_orders" class="hn-back-link">
            <i class="fas fa-arrow-left"></i>
            <span>Quay lại danh sách đơn</span>
        </a>
    </div>

    <div class="hn-order-summary">
        <div class="hn-summary-box">
            <div class="label">Trạng thái đơn</div>
            <div class="value"><?= orderStatusBadge($orderData['trang_thai'] ?? $orderData['status'] ?? '') ?></div>
        </div>
        <div class="hn-summary-box">
            <div class="label">Ngày đặt</div>
            <div class="value" style="font-size:16px;"><?= h($orderDate) ?></div>
        </div>
        <div class="hn-summary-box">
            <div class="label">Tổng thanh toán</div>
            <div class="value"><?= number_format($totalAmount, 0, ',', '.') ?>đ</div>
        </div>
    </div>

    <div class="hn-grid">
        <div class="hn-stack">
            <div class="hn-card">
                <div class="hn-card-head">
                    <h2>Sản phẩm trong đơn</h2>
                </div>

                <div class="hn-card-body">
                    <?php if (!empty($orderItems)): ?>
                        <div class="hn-items">
                            <?php foreach ($orderItems as $item): ?>
                                <?php
                                $name = $item['ten_hien_thi'] ?? $item['ten_san_pham'] ?? $item['ten_combo'] ?? $item['ten_mon'] ?? 'Sản phẩm';
                                $qty = (int)($item['so_luong'] ?? 1);
                                $price = (float)($item['don_gia'] ?? $item['gia_ban'] ?? 0);
                                $lineTotal = (float)($item['thanh_tien'] ?? ($qty * $price));
                                ?>
                                <div class="hn-item">
                                    <div>
                                        <div class="hn-item-name"><?= h($name) ?></div>
                                        <div class="hn-item-meta">
                                            Số lượng: <?= $qty ?><br>
                                            Đơn giá: <?= number_format($price, 0, ',', '.') ?>đ
                                        </div>
                                    </div>

                                    <div class="hn-item-price">
                                        <strong><?= number_format($lineTotal, 0, ',', '.') ?>đ</strong>
                                        <span class="hn-item-meta">Thành tiền</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div style="color:#7d736d;">Chưa có chi tiết sản phẩm cho đơn hàng này.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="hn-stack">
            <div class="hn-card">
                <div class="hn-card-head">
                    <h2>Thông tin khách hàng</h2>
                </div>

                <div class="hn-card-body">
                    <div class="hn-info-list">
                        <div class="hn-info-item">
                            <span class="hn-info-label">Họ tên</span>
                            <div class="hn-info-value"><?= h($orderData['ten_khach_hang'] ?? $orderData['ho_ten'] ?? $orderData['ten_nguoi_nhan'] ?? 'Khách hàng') ?></div>
                        </div>

                        <div class="hn-info-item">
                            <span class="hn-info-label">Số điện thoại</span>
                            <div class="hn-info-value"><?= h($orderData['so_dien_thoai'] ?? $orderData['so_dien_thoai_nguoi_nhan'] ?? '—') ?></div>
                        </div>

                        <div class="hn-info-item">
                            <span class="hn-info-label">Email</span>
                            <div class="hn-info-value"><?= h($orderData['email'] ?? '—') ?></div>
                        </div>

                        <div class="hn-info-item">
                            <span class="hn-info-label">Địa chỉ giao hàng</span>
                            <div class="hn-info-value"><?= h($orderData['dia_chi_giao_hang'] ?? $orderData['dia_chi'] ?? '—') ?></div>
                        </div>

                        <div class="hn-info-item">
                            <span class="hn-info-label">Ghi chú</span>
                            <div class="hn-info-value"><?= h($orderData['ghi_chu'] ?? 'Không có ghi chú.') ?></div>
                        </div>
                    </div>

                    <form class="hn-status-form" action="index.php?page=admin_order_update_status" method="POST">
                        <input type="hidden" name="order_id" value="<?= (int)($orderData['id_don_hang'] ?? 0) ?>">

                        <select name="status" class="hn-select" required>
                            <option value="cho_xac_nhan" <?= (($orderData['trang_thai'] ?? '') === 'cho_xac_nhan') ? 'selected' : '' ?>>Chờ xác nhận</option>
                            <option value="dang_xu_ly" <?= (($orderData['trang_thai'] ?? '') === 'dang_xu_ly') ? 'selected' : '' ?>>Đang xử lý</option>
                            <option value="dang_giao" <?= (($orderData['trang_thai'] ?? '') === 'dang_giao') ? 'selected' : '' ?>>Đang giao</option>
                            <option value="hoan_thanh" <?= (($orderData['trang_thai'] ?? '') === 'hoan_thanh') ? 'selected' : '' ?>>Hoàn thành</option>
                            <option value="da_huy" <?= (($orderData['trang_thai'] ?? '') === 'da_huy') ? 'selected' : '' ?>>Đã hủy</option>
                        </select>

                        <button type="submit" class="hn-btn-primary">Cập nhật trạng thái</button>
                    </form>
                </div>
            </div>

            <div class="hn-card">
                <div class="hn-card-head">
                    <h2>Tổng kết thanh toán</h2>
                </div>

                <div class="hn-card-body">
                    <div class="hn-total-box">
                        <div class="hn-total-row">
                            <span>Tạm tính</span>
                            <strong><?= number_format($subTotal, 0, ',', '.') ?>đ</strong>
                        </div>
                        <div class="hn-total-row">
                            <span>Phí vận chuyển</span>
                            <strong><?= number_format($shippingFee, 0, ',', '.') ?>đ</strong>
                        </div>
                        <div class="hn-total-row">
                            <span>Giảm giá</span>
                            <strong>-<?= number_format($discount, 0, ',', '.') ?>đ</strong>
                        </div>
                        <div class="hn-total-row is-final">
                            <span>Tổng thanh toán</span>
                            <strong><?= number_format($totalAmount, 0, ',', '.') ?>đ</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>