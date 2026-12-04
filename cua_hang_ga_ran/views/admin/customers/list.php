<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$customersData = $customers ?? [];
$totalCustomers = is_array($customersData) ? count($customersData) : 0;
$withEmail = 0;
$withPhone = 0;
$memberRanks = [];

foreach ($customersData as $customer) {
    if (!empty($customer['email'])) $withEmail++;
    if (!empty($customer['so_dien_thoai'])) $withPhone++;

    $rank = trim((string)($customer['hang_thanh_vien'] ?? 'Đồng'));
    if ($rank === '') $rank = 'Đồng';
    $memberRanks[$rank] = ($memberRanks[$rank] ?? 0) + 1;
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
        min-width: 1100px;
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

    .hn-customer {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .hn-avatar {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #d9bb84, #b78542);
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-weight: 800;
        font-size: 15px;
        flex-shrink: 0;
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

    .hn-rank {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 0 12px;
        border-radius: 999px;
        background: #f4efe8;
        color: #6c625d;
        font-size: 12px;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
    }

    .hn-points {
        color: #7d736d;
        font-size: 13px;
        line-height: 1.6;
        margin-top: 6px;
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

    @media (max-width: 900px) {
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
            <div class="hn-stat-label">Tổng khách hàng</div>
            <div class="hn-stat-value"><?= $totalCustomers ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Có email</div>
            <div class="hn-stat-value"><?= $withEmail ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Có số điện thoại</div>
            <div class="hn-stat-value"><?= $withPhone ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Hạng thành viên phổ biến</div>
            <div class="hn-stat-value">
                <?= !empty($memberRanks) ? h(array_key_first(array_reverse(asort($memberRanks) ? $memberRanks : $memberRanks, true))) : 'Đồng' ?>
            </div>
        </div>
    </div>

    <div class="hn-card">
        <div class="hn-card-head">
            <h2>Danh sách khách hàng</h2>
        </div>

        <?php if (!empty($customersData)): ?>
            <div class="hn-table-wrap">
                <table class="hn-table">
                    <thead>
                        <tr>
                            <th>Khách hàng</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Hạng thành viên</th>
                            <th>Ngày tạo</th>
                            <th style="width: 90px;">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customersData as $customer): ?>
                            <?php
                            $id = (int)($customer['id_khach_hang'] ?? $customer['id'] ?? 0);
                            $name = $customer['ho_ten'] ?? $customer['ten_khach_hang'] ?? 'Khách hàng';
                            $email = $customer['email'] ?? '—';
                            $phone = $customer['so_dien_thoai'] ?? '—';
                            $rank = $customer['hang_thanh_vien'] ?? 'Đồng';
                            $points = (int)($customer['diem_tich_luy'] ?? 0);
                            $createdAt = $customer['ngay_tao'] ?? $customer['created_at'] ?? $customer['ngay_dang_ky'] ?? '—';
                            $initial = mb_strtoupper(mb_substr(trim((string)$name), 0, 1));
                            ?>
                            <tr>
                                <td>
                                    <div class="hn-customer">
                                        <div class="hn-avatar"><?= h($initial ?: 'K') ?></div>
                                        <div>
                                            <div class="hn-customer-name"><?= h($name) ?></div>
                                            <div class="hn-customer-meta">Mã KH: #<?= $id ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= h($email) ?></td>
                                <td><?= h($phone) ?></td>
                                <td>
                                    <div class="hn-rank"><?= h($rank) ?></div>
                                    <div class="hn-points"><?= number_format($points, 0, ',', '.') ?> điểm</div>
                                </td>
                                <td><?= h($createdAt) ?></td>
                                <td>
                                    <div class="hn-actions">
                                        <a class="hn-action"
                                            href="index.php?page=admin_customer_detail&id=<?= $id ?>"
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
                <i class="fas fa-users"></i>
                <h3>Chưa có khách hàng nào</h3>
                <p>Danh sách khách hàng sẽ hiển thị tại đây khi hệ thống phát sinh dữ liệu.</p>
            </div>
        <?php endif; ?>
    </div>
</div>