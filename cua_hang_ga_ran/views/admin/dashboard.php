<?php
$title = 'Dashboard quản trị';

if (!function_exists('formatAdminCurrency')) {
    function formatAdminCurrency($amount): string
    {
        return number_format((float) $amount, 0, ',', '.') . 'đ';
    }
}

if (!function_exists('dashboardOrderStatusBadge')) {
    function dashboardOrderStatusBadge($status): string
    {
        $map = [
            'cho_xac_nhan' => ['Chờ xác nhận', 'badge-warning'],
            'dang_chuan_bi' => ['Đang chuẩn bị', 'badge-info'],
            'dang_giao' => ['Đang giao', 'badge-cyan'],
            'hoan_thanh' => ['Hoàn thành', 'badge-success'],
            'da_huy' => ['Đã hủy', 'badge-danger'],
        ];
        [$label, $class] = $map[$status] ?? [ucwords(str_replace('_', ' ', (string) $status)), 'badge'];
        return '<span class="' . $class . '">' . htmlspecialchars($label) . '</span>';
    }
}

$avgOrderValue = ($totalOrders ?? 0) > 0 ? ($totalRevenue / $totalOrders) : 0;
?>

<div class="page-header">
    <div>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="index.php?page=admin_products_form" class="btn"><i class="fas fa-plus"></i><span>Thêm sản phẩm</span></a>
        <a href="index.php?page=admin_orders" class="btn-outline"><i class="fas fa-receipt"></i><span>Xem đơn hàng</span></a>
    </div>
</div>

<section class="stats-grid">
    <article class="stat-card">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="35" height="35" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <div>
            <h3>Tổng doanh thu</h3>
            <p><?= formatAdminCurrency($totalRevenue ?? 0) ?></p>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="35" height="35" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"></path>
            </svg>
        </div>
        <div>
            <h3>Đơn hàng</h3>
            <p><?= number_format((int) ($totalOrders ?? 0), 0, ',', '.') ?></p>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="35" height="35"" stroke-width=" 1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"></path>
            </svg>
        </div>
        <div>
            <h3>Sản phẩm</h3>
            <p><?= number_format((int) ($totalProducts ?? 0), 0, ',', '.') ?></p>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="35" height="35" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"></path>
            </svg>
        </div>
        <div>
            <h3>Khách hàng</h3>
            <p><?= number_format((int) ($totalUsers ?? 0), 0, ',', '.') ?></p>
        </div>
    </article>
</section>

<section class="content-grid">
    <div class="card">
        <div class="section-title-row">
            <h3 class="section-title">Đơn hàng gần đây</h3>
            <a class="action-link small" href="index.php?page=admin_orders">Xem tất cả</a>
        </div>

        <?php if (empty($recentOrders)): ?>
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="56" height="56" stroke-width="1" style="color: rgba(200,154,83,.8); margin-bottom: 12px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12l-3-3m0 0l-3 3m3-3v6m-1.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"></path>
                </svg>
                <p>Chưa có đơn hàng nào để hiển thị.</p>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>
                                    <div style="font-family:'Inter',sans-serif; font-weight:800; color:#2f1c15;">
                                        #<?= htmlspecialchars($order['ma_don_hang'] ?? $order['id_don_hang']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight:600;"><?= htmlspecialchars($order['ho_ten'] ?? $order['ten_nguoi_nhan'] ?? 'Khách lẻ') ?></div>
                                    <?php if (!empty($order['ten_nguoi_nhan']) && ($order['ho_ten'] ?? '') !== ($order['ten_nguoi_nhan'] ?? '')): ?>
                                        <div class="small muted">Người nhận: <?= htmlspecialchars($order['ten_nguoi_nhan']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= !empty($order['ngay_dat_hang']) ? date('d/m/Y H:i', strtotime($order['ngay_dat_hang'])) : '—' ?></td>
                                <td style="font-family:'Inter',sans-serif; font-weight:700;"><?= formatAdminCurrency($order['thanh_tien'] ?? 0) ?></td>
                                <td><?= dashboardOrderStatusBadge($order['trang_thai'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div style="display:grid; gap:20px;">
        <div class="card">
            <h3 class="section-title">Hiệu suất nhanh</h3>
            <div style="display:grid; gap:16px;">
                <div style="padding:16px 18px; border-radius:18px; background:#fffaf1; border:1px solid rgba(200,154,83,.15);">
                    <div class="small muted">Giá trị đơn hàng trung bình</div>
                    <div style="font-family:'Inter',sans-serif; font-size:1.5rem; font-weight:800; color:#2f1c15; margin-top:8px;">
                        <?= formatAdminCurrency($avgOrderValue) ?>
                    </div>
                </div>
                <div style="padding:16px 18px; border-radius:18px; background:#fff; border:1px solid rgba(35,24,20,.06);">
                    <div class="small muted">Tỷ lệ sản phẩm / khách hàng</div>
                    <div style="font-family:'Inter',sans-serif; font-size:1.5rem; font-weight:800; color:#2f1c15; margin-top:8px;">
                        <?= ($totalUsers ?? 0) > 0 ? number_format(($totalProducts ?? 0) / max(1, $totalUsers), 1, ',', '.') : '0,0' ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3 class="section-title">Lối tắt quản trị</h3>
            <div style="display:grid; gap:12px;">
                <a class="btn-soft" href="index.php?page=admin_categories_form"><i class="fas fa-layer-group"></i><span>Thêm danh mục mới</span></a>
                <a class="btn-soft" href="index.php?page=admin_products_form"><i class="fas fa-drumstick-bite"></i><span>Thêm sản phẩm mới</span></a>
                <a class="btn-soft" href="index.php?page=admin_vouchers_form"><i class="fas fa-ticket"></i><span>Tạo voucher</span></a>
                <a class="btn-soft" href="index.php?page=admin_users"><i class="fas fa-user-shield"></i><span>Quản lý tài khoản admin</span></a>
            </div>
        </div>
        <div class="card">
            <div class="section-title-row">
                <h3 class="section-title">Top bán chạy tháng này</h3>
                <a class="action-link small" href="index.php?page=admin_products">Chi tiết</a>
            </div>

            <div style="display:grid; gap:16px;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; background: rgba(200,154,83,.12); border: 1px solid rgba(200,154,83,.3); color: var(--gold-dark); display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; font-weight: 800; font-size: 1.1rem;">
                            1
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--brown); font-size: 0.95rem;">Gà Sốt Cay Ngọt Hàn Quốc</div>
                            <div style="font-size: 0.85rem; color: var(--muted); margin-top: 2px;">Đã bán: 142 suất</div>
                        </div>
                    </div>
                    <div style="font-family: 'Inter', sans-serif; font-weight: 700; color: var(--brown); font-size: 0.95rem;">
                        <?= formatAdminCurrency(21500000) ?>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; background: var(--surface-3); border: 1px solid var(--line); color: var(--muted); display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; font-weight: 800; font-size: 1.1rem;">
                            2
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--brown); font-size: 0.95rem;">Gà Giòn Truyền Thống</div>
                            <div style="font-size: 0.85rem; color: var(--muted); margin-top: 2px;">Đã bán: 98 suất</div>
                        </div>
                    </div>
                    <div style="font-family: 'Inter', sans-serif; font-weight: 700; color: var(--brown); font-size: 0.95rem;">
                        <?= formatAdminCurrency(14200000) ?>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; background: var(--surface-3); border: 1px solid var(--line); color: var(--muted); display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; font-weight: 800; font-size: 1.1rem;">
                            3
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--brown); font-size: 0.95rem;">Combo Tụ Tập (4 Người)</div>
                            <div style="font-size: 0.85rem; color: var(--muted); margin-top: 2px;">Đã bán: 65 suất</div>
                        </div>
                    </div>
                    <div style="font-family: 'Inter', sans-serif; font-weight: 700; color: var(--brown); font-size: 0.95rem;">
                        <?= formatAdminCurrency(9800000) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>