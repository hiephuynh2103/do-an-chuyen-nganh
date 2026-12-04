<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$ordersData = $orders ?? [];
$totalOrders = is_array($ordersData) ? count($ordersData) : 0;
$pendingOrders = 0;
$completedOrders = 0;
$totalRevenue = 0;

foreach ($ordersData as $order) {
    $status = strtolower((string)($order['trang_thai'] ?? $order['status'] ?? ''));
    $amount = (float)($order['thanh_tien'] ?? $order['tong_tien'] ?? $order['total_amount'] ?? 0);

    if (in_array($status, ['cho_xac_nhan', 'pending', 'moi', 'đang xử lý', 'dang_xu_ly'], true)) {
        $pendingOrders++;
    }

    if (in_array($status, ['da_giao', 'hoan_thanh', 'completed', 'success'], true)) {
        $completedOrders++;
    }

    $totalRevenue += $amount;
}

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

    .hn-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .hn-stat-card {
        background: linear-gradient(180deg, #fffdf9 0%, #f6efe4 100%);
        border: 1px solid rgba(200, 154, 83, .18);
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
        font-size: 30px;
        line-height: 1;
        font-weight: 800;
        color: #241712;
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
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .hn-card-head h2 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 20px;
        color: #241712;
        font-weight: 700;
    }

    .hn-card-head span {
        color: #8a7b71;
        font-size: 14px;
    }

    .hn-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .hn-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 980px;
    }

    .hn-table thead th {
        background: #fbf7f1;
        color: #6c625d;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        padding: 14px 18px;
        text-align: left;
    }

    .hn-table tbody td {
        padding: 16px 18px;
        border-top: 1px solid rgba(36, 23, 18, .06);
        vertical-align: middle;
        color: #372923;
        font-size: 14px;
    }

    .hn-order-id {
        font-family: 'Inter', sans-serif;
        font-weight: 800;
        color: #241712;
    }

    .hn-customer-name {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        color: #241712;
        margin-bottom: 4px;
    }

    .hn-customer-meta {
        color: #7d736d;
        font-size: 13px;
        line-height: 1.6;
    }

    .hn-price {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 800;
        color: #241712;
    }

    .hn-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 0 12px;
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

    .hn-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .hn-action {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: .2s ease;
    }

    .hn-action-view {
        background: #eef5ff;
        color: #2b6fd6;
    }

    .hn-action:hover {
        transform: translateY(-1px);
    }

    .hn-empty {
        padding: 56px 24px;
        text-align: center;
        color: #7f746d;
    }

    .hn-empty i {
        font-size: 42px;
        color: #c89a53;
        margin-bottom: 12px;
        display: inline-block;
    }

    .hn-empty h3 {
        margin: 0 0 8px;
        font-family: 'Inter', sans-serif;
        color: #241712;
    }

    @media (max-width: 1100px) {
        .hn-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 700px) {
        .hn-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-page">
    <div class="hn-topbar">
        <div></div>
    </div>

    <div class="hn-stats">
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tổng đơn hàng</div>
            <div class="hn-stat-value"><?= $totalOrders ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Chờ xác nhận</div>
            <div class="hn-stat-value"><?= $pendingOrders ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Hoàn thành</div>
            <div class="hn-stat-value"><?= $completedOrders ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tổng doanh thu</div>
            <div class="hn-stat-value"><?= number_format($totalRevenue, 0, ',', '.') ?>đ</div>
        </div>
    </div>

    <div class="hn-card">
        <div class="hn-card-head">
            <div>
                <h2>Danh sách đơn hàng</h2>
                <span><?= $totalOrders ?> đơn trong hệ thống</span>
            </div>
        </div>

        <?php if (!empty($ordersData)): ?>
            <div class="hn-table-wrap">
                <table class="hn-table">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th style="width: 90px;">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ordersData as $order): ?>
                            <?php
                            $id = (int)($order['id_don_hang'] ?? $order['id'] ?? 0);
                            $orderCode = $order['ma_don_hang'] ?? ('#' . $id);
                            $customerName = $order['ten_khach_hang'] ?? $order['ho_ten'] ?? $order['ten_nguoi_nhan'] ?? 'Khách hàng';
                            $phone = $order['so_dien_thoai'] ?? $order['so_dien_thoai_nguoi_nhan'] ?? '';
                            $createdAt = $order['ngay_dat_hang'] ?? $order['ngay_dat'] ?? $order['created_at'] ?? $order['ngay_tao'] ?? '';
                            $amount = (float)($order['thanh_tien'] ?? $order['tong_tien'] ?? $order['total_amount'] ?? 0);
                            $status = $order['trang_thai'] ?? $order['status'] ?? 'Không rõ';
                            ?>
                            <tr>
                                <td>
                                    <div class="hn-order-id"><?= h($orderCode) ?></div>
                                </td>
                                <td>
                                    <div class="hn-customer-name"><?= h($customerName) ?></div>
                                    <div class="hn-customer-meta"><?= h($phone ?: 'Chưa có số điện thoại') ?></div>
                                </td>
                                <td><?= h($createdAt ?: '—') ?></td>
                                <td>
                                    <div class="hn-price"><?= number_format($amount, 0, ',', '.') ?>đ</div>
                                </td>
                                <td><?= orderStatusBadge($status) ?></td>
                                <td>
                                    <div class="hn-actions">
                                        <a class="hn-action hn-action-view"
                                            href="index.php?page=admin_order_detail&id=<?= $id ?>"
                                            title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="hn-empty">
                <i class="fas fa-receipt"></i>
                <h3>Chưa có đơn hàng nào</h3>
                <p>Dữ liệu đơn hàng sẽ xuất hiện tại đây khi khách bắt đầu đặt món.</p>
            </div>
        <?php endif; ?>
    </div>
</div>