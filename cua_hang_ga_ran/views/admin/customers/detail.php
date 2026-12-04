<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$customerData = $customer ?? [];
$customerOrders = $orders ?? [];
$name = $customerData['ho_ten'] ?? $customerData['ten_khach_hang'] ?? 'Khách hàng';
$initial = mb_strtoupper(mb_substr(trim((string)$name), 0, 1));
$totalOrders = is_array($customerOrders) ? count($customerOrders) : 0;
$totalSpent = 0;

foreach ($customerOrders as $order) {
    $totalSpent += (float)($order['thanh_tien'] ?? $order['tong_tien'] ?? $order['total_amount'] ?? 0);
}

$rank = $customerData['hang_thanh_vien'] ?? 'Đồng';
$points = (int)($customerData['diem_tich_luy'] ?? 0);
$createdAt = $customerData['ngay_tao'] ?? $customerData['created_at'] ?? $customerData['ngay_dang_ky'] ?? '—';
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

    .hn-hero {
        background: linear-gradient(135deg, #fffdf9 0%, #f4eadb 100%);
        border: 1px solid rgba(200, 154, 83, .16);
        border-radius: 26px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 18px;
        box-shadow: 0 14px 28px rgba(36, 23, 18, .05);
    }

    .hn-avatar {
        width: 74px;
        height: 74px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #d9bb84, #b78542);
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-weight: 800;
        font-size: 26px;
        flex-shrink: 0;
    }

    .hn-hero h2 {
        margin: 0 0 8px;
        font-family: 'Inter', sans-serif;
        font-size: 26px;
        color: #241712;
        font-weight: 800;
    }

    .hn-hero p {
        margin: 0;
        color: #6c625d;
        font-size: 15px;
        line-height: 1.7;
    }

    .hn-rank-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 30px;
        padding: 0 14px;
        border-radius: 999px;
        background: #f4efe8;
        color: #6c625d;
        font-size: 12px;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        margin-top: 10px;
    }

    .hn-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .hn-stat-card {
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 22px;
        padding: 20px 22px;
        box-shadow: 0 10px 24px rgba(36, 23, 18, .05);
    }

    .hn-stat-label {
        font-size: 13px;
        color: #8c7d74;
        margin-bottom: 10px;
    }

    .hn-stat-value {
        font-family: 'Inter', sans-serif;
        font-size: 28px;
        line-height: 1;
        font-weight: 800;
        color: #241712;
    }

    .hn-grid {
        display: grid;
        grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr);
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

    .hn-orders {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .hn-order-item {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        padding: 16px;
        background: #fbf7f1;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 18px;
    }

    .hn-order-id {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #241712;
        margin-bottom: 6px;
    }

    .hn-order-meta {
        color: #7d736d;
        font-size: 13px;
        line-height: 1.6;
    }

    .hn-order-price {
        text-align: right;
        white-space: nowrap;
    }

    .hn-order-price strong {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        color: #241712;
        margin-bottom: 4px;
    }

    .hn-empty-note {
        color: #7d736d;
        line-height: 1.7;
    }

    @media (max-width: 1000px) {
        .hn-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 780px) {
        .hn-stats {
            grid-template-columns: 1fr;
        }

        .hn-hero {
            flex-direction: column;
            align-items: flex-start;
        }

        .hn-order-item {
            flex-direction: column;
        }

        .hn-order-price {
            text-align: left;
        }
    }
</style>

<div class="hn-page">
    <div class="hn-topbar">
        <div>
            <h1>Chi tiết khách hàng</h1>
            <p>Xem hồ sơ cơ bản, hạng thành viên và lịch sử đơn hàng của khách trong hệ thống.</p>
        </div>

        <a href="index.php?page=admin_customers" class="hn-back-link">
            <i class="fas fa-arrow-left"></i>
            <span>Quay lại danh sách khách hàng</span>
        </a>
    </div>

    <div class="hn-hero">
        <div class="hn-avatar"><?= h($initial ?: 'K') ?></div>
        <div>
            <h2><?= h($name) ?></h2>
            <p><?= h($customerData['email'] ?? 'Chưa có email') ?> · <?= h($customerData['so_dien_thoai'] ?? 'Chưa có số điện thoại') ?></p>
            <div class="hn-rank-chip"><?= h($rank) ?> Member</div>
        </div>
    </div>

    <div class="hn-stats">
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tổng đơn hàng</div>
            <div class="hn-stat-value"><?= $totalOrders ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tổng chi tiêu</div>
            <div class="hn-stat-value"><?= number_format($totalSpent, 0, ',', '.') ?>đ</div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Điểm tích lũy</div>
            <div class="hn-stat-value"><?= number_format($points, 0, ',', '.') ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Mã khách hàng</div>
            <div class="hn-stat-value">#<?= (int)($customerData['id_khach_hang'] ?? $customerData['id'] ?? 0) ?></div>
        </div>
    </div>

    <div class="hn-grid">
        <div class="hn-card">
            <div class="hn-card-head">
                <h2>Thông tin cá nhân</h2>
            </div>

            <div class="hn-card-body">
                <div class="hn-info-list">
                    <div class="hn-info-item">
                        <span class="hn-info-label">Họ tên</span>
                        <div class="hn-info-value"><?= h($name) ?></div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Email</span>
                        <div class="hn-info-value"><?= h($customerData['email'] ?? '—') ?></div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Số điện thoại</span>
                        <div class="hn-info-value"><?= h($customerData['so_dien_thoai'] ?? '—') ?></div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Hạng thành viên</span>
                        <div class="hn-info-value"><?= h($rank) ?></div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Điểm tích lũy</span>
                        <div class="hn-info-value"><?= number_format($points, 0, ',', '.') ?> điểm</div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Địa chỉ</span>
                        <div class="hn-info-value"><?= h($customerData['dia_chi'] ?? $customerData['dia_chi_mac_dinh'] ?? '—') ?></div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Ngày tạo tài khoản</span>
                        <div class="hn-info-value"><?= h($createdAt) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hn-card">
            <div class="hn-card-head">
                <h2>Lịch sử đơn hàng</h2>
            </div>

            <div class="hn-card-body">
                <?php if (!empty($customerOrders)): ?>
                    <div class="hn-orders">
                        <?php foreach ($customerOrders as $order): ?>
                            <?php
                            $orderId = (int)($order['id_don_hang'] ?? $order['id'] ?? 0);
                            $orderCode = $order['ma_don_hang'] ?? ('#' . $orderId);
                            $orderDate = $order['ngay_dat_hang'] ?? $order['ngay_dat'] ?? $order['created_at'] ?? $order['ngay_tao'] ?? '—';
                            $orderAmount = (float)($order['thanh_tien'] ?? $order['tong_tien'] ?? $order['total_amount'] ?? 0);
                            $status = $order['trang_thai'] ?? $order['status'] ?? '—';
                            ?>
                            <div class="hn-order-item">
                                <div>
                                    <div class="hn-order-id"><?= h($orderCode) ?></div>
                                    <div class="hn-order-meta">
                                        Ngày đặt: <?= h($orderDate) ?><br>
                                        Trạng thái: <?= h($status) ?>
                                    </div>
                                </div>
                                <div class="hn-order-price">
                                    <strong><?= number_format($orderAmount, 0, ',', '.') ?>đ</strong>
                                    <a href="index.php?page=admin_order_detail&id=<?= $orderId ?>" style="color:#2b6fd6;text-decoration:none;font-weight:600;">Xem đơn hàng</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="hn-empty-note">
                        Khách hàng này chưa phát sinh đơn hàng nào trong hệ thống.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>