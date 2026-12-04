<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$vouchersData = $vouchers ?? [];
$totalVouchers = is_array($vouchersData) ? count($vouchersData) : 0;
$activeVouchers = 0;
$expiredVouchers = 0;

$today = date('Y-m-d H:i:s');

foreach ($vouchersData as $voucher) {
    $status = (int)($voucher['trang_thai'] ?? $voucher['status'] ?? 1);
    $endDate = $voucher['ngay_ket_thuc'] ?? $voucher['expired_at'] ?? null;

    if ($status === 1) $activeVouchers++;
    if (!empty($endDate) && $endDate < $today) $expiredVouchers++;
}

if (!function_exists('voucherStatusBadge')) {
    function voucherStatusBadge($status, $endDate = null)
    {
        if (!empty($endDate) && $endDate < date('Y-m-d H:i:s')) {
            return '<span class="hn-badge hn-badge-danger">Đã hết hạn</span>';
        }

        if ((int)$status === 1) {
            return '<span class="hn-badge hn-badge-success">Đang hoạt động</span>';
        }

        return '<span class="hn-badge hn-badge-muted">Đang tắt</span>';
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

    .hn-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 46px;
        padding: 0 20px;
        border-radius: 999px;
        border: none;
        background: linear-gradient(135deg, #c89a53, #a97d3f);
        color: #fff;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 14px;
        box-shadow: 0 12px 24px rgba(169, 125, 63, .22);
    }

    .hn-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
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
    }

    .hn-card-head h2 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 20px;
        color: #241712;
        font-weight: 700;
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

    .hn-voucher-code {
        font-family: 'Inter', sans-serif;
        font-weight: 800;
        color: #241712;
        font-size: 16px;
        margin-bottom: 4px;
    }

    .hn-voucher-meta {
        color: #7d736d;
        font-size: 13px;
        line-height: 1.6;
    }

    .hn-discount {
        font-family: 'Inter', sans-serif;
        font-size: 17px;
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

    .hn-badge-muted {
        background: #f1ece6;
        color: #8a7b71;
    }

    .hn-badge-danger {
        background: #fff1ef;
        color: #d04d3f;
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

    .hn-action-edit {
        background: #edf7ef;
        color: #228b4f;
    }

    .hn-action-delete {
        background: #fff1ef;
        color: #d04d3f;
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

    @media (max-width: 900px) {
        .hn-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-page">
    <div class="hn-topbar">
        <div>
        </div>
        <a href="index.php?page=admin_vouchers_form" class="hn-btn-primary">
            <i class="fas fa-plus"></i>
            <span>Thêm voucher</span>
        </a>
    </div>

    <div class="hn-stats">
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tổng voucher</div>
            <div class="hn-stat-value"><?= $totalVouchers ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đang hoạt động</div>
            <div class="hn-stat-value"><?= $activeVouchers ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đã hết hạn</div>
            <div class="hn-stat-value"><?= $expiredVouchers ?></div>
        </div>
    </div>

    <div class="hn-card">
        <div class="hn-card-head">
            <h2>Danh sách voucher</h2>
        </div>

        <?php if (!empty($vouchersData)): ?>
            <div class="hn-table-wrap">
                <table class="hn-table">
                    <thead>
                        <tr>
                            <th>Mã voucher</th>
                            <th>Giảm giá</th>
                            <th>Đơn tối thiểu</th>
                            <th>Số lượng</th>
                            <th>Thời gian</th>
                            <th>Trạng thái</th>
                            <th style="width: 110px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vouchersData as $voucher): ?>
                            <?php
                            $id = (int)($voucher['id_voucher'] ?? $voucher['id'] ?? 0);
                            $code = $voucher['ma_voucher'] ?? $voucher['code'] ?? 'VOUCHER';
                            $discountType = $voucher['loai_giam_gia'] ?? $voucher['discount_type'] ?? 'phan_tram';
                            $discountValue = (float)($voucher['gia_tri_giam'] ?? $voucher['discount_value'] ?? 0);
                            $minOrder = (float)($voucher['don_hang_toi_thieu'] ?? $voucher['min_order_value'] ?? 0);
                            $quantity = (int)($voucher['so_luong'] ?? $voucher['quantity'] ?? 0);
                            $startDate = $voucher['ngay_bat_dau'] ?? $voucher['start_date'] ?? '—';
                            $endDate = $voucher['ngay_ket_thuc'] ?? $voucher['end_date'] ?? '—';
                            $discountLabel = $discountType === 'tien_mat'
                                ? number_format($discountValue, 0, ',', '.') . 'đ'
                                : rtrim(rtrim(number_format($discountValue, 2, '.', ''), '0'), '.') . '%';
                            ?>
                            <tr>
                                <td>
                                    <div class="hn-voucher-code"><?= h($code) ?></div>
                                    <div class="hn-voucher-meta">Mã ID: #<?= $id ?></div>
                                </td>
                                <td>
                                    <div class="hn-discount"><?= h($discountLabel) ?></div>
                                </td>
                                <td><?= number_format($minOrder, 0, ',', '.') ?>đ</td>
                                <td><?= $quantity ?></td>
                                <td>
                                    <div class="hn-voucher-meta">
                                        Bắt đầu: <?= h($startDate) ?><br>
                                        Kết thúc: <?= h($endDate) ?>
                                    </div>
                                </td>
                                <td><?= voucherStatusBadge($voucher['trang_thai'] ?? $voucher['status'] ?? 1, $voucher['ngay_ket_thuc'] ?? $voucher['end_date'] ?? null) ?></td>
                                <td>
                                    <div class="hn-actions">
                                        <a class="hn-action hn-action-edit"
                                            href="index.php?page=admin_vouchers_form&id=<?= $id ?>"
                                            title="Sửa voucher">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a class="hn-action hn-action-delete"
                                            href="index.php?page=admin_vouchers_delete&id=<?= $id ?>"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa voucher này?');"
                                            title="Xóa voucher">
                                            <i class="fas fa-trash"></i>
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
                <i class="fas fa-ticket-alt"></i>
                <h3>Chưa có voucher nào</h3>
                <p>Hãy tạo voucher đầu tiên để triển khai chương trình khuyến mãi.</p>
            </div>
        <?php endif; ?>
    </div>
</div>