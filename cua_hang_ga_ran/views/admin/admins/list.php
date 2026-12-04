<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$adminsData = $admins ?? [];
$totalAdmins = is_array($adminsData) ? count($adminsData) : 0;
$activeAdmins = 0;

foreach ($adminsData as $admin) {
    $status = (int)($admin['trang_thai'] ?? $admin['status'] ?? 1);
    if ($status === 1) $activeAdmins++;
}

if (!function_exists('adminStatusBadge')) {
    function adminStatusBadge($status)
    {
        if ((int)$status === 1) {
            return '<span class="hn-badge hn-badge-success">Đang hoạt động</span>';
        }
        return '<span class="hn-badge hn-badge-muted">Đang khóa</span>';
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
        grid-template-columns: repeat(2, minmax(0, 1fr));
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
        min-width: 920px;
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

    .hn-admin {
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

    .hn-admin-name {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        color: #241712;
        margin-bottom: 4px;
    }

    .hn-admin-meta {
        color: #7d736d;
        font-size: 13px;
        line-height: 1.6;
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

    @media (max-width:900px) {
        .hn-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-page">
    <div class="hn-topbar">
        <div>
        </div>

        <a href="index.php?page=admin_admins_form" class="hn-btn-primary">
            <i class="fas fa-plus"></i>
            <span>Thêm quản trị viên</span>
        </a>
    </div>

    <div class="hn-stats">
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tổng quản trị viên</div>
            <div class="hn-stat-value"><?= $totalAdmins ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đang hoạt động</div>
            <div class="hn-stat-value"><?= $activeAdmins ?></div>
        </div>
    </div>

    <div class="hn-card">
        <div class="hn-card-head">
            <h2>Danh sách quản trị viên</h2>
        </div>

        <?php if (!empty($adminsData)): ?>
            <div class="hn-table-wrap">
                <table class="hn-table">
                    <thead>
                        <tr>
                            <th>Quản trị viên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Ngày tạo</th>
                            <th>Trạng thái</th>
                            <th style="width:110px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($adminsData as $admin): ?>
                            <?php
                            $id = (int)($admin['id_admin'] ?? $admin['id'] ?? 0);
                            $name = $admin['ho_ten'] ?? $admin['ten_admin'] ?? 'Admin';
                            $email = $admin['email'] ?? '—';
                            $role = $admin['vai_tro'] ?? $admin['role'] ?? 'Quản trị viên';
                            $createdAt = $admin['ngay_tao'] ?? $admin['created_at'] ?? '—';
                            $status = $admin['trang_thai'] ?? 1;
                            $initial = mb_strtoupper(mb_substr(trim((string)$name), 0, 1));
                            ?>
                            <tr>
                                <td>
                                    <div class="hn-admin">
                                        <div class="hn-avatar"><?= h($initial ?: 'A') ?></div>
                                        <div>
                                            <div class="hn-admin-name"><?= h($name) ?></div>
                                            <div class="hn-admin-meta">Mã admin: #<?= $id ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= h($email) ?></td>
                                <td><?= h($role) ?></td>
                                <td><?= h($createdAt) ?></td>
                                <td><?= adminStatusBadge($status) ?></td>
                                <td>
                                    <div class="hn-actions">
                                        <a class="hn-action hn-action-edit"
                                            href="index.php?page=admin_admins_form&id=<?= $id ?>"
                                            title="Sửa admin">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a class="hn-action hn-action-delete"
                                            href="index.php?page=admin_admins_delete&id=<?= $id ?>"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa quản trị viên này?');"
                                            title="Xóa admin">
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
                <i class="fas fa-user-shield"></i>
                <h3>Chưa có quản trị viên nào</h3>
                <p>Hãy thêm tài khoản quản trị đầu tiên để phân quyền hệ thống.</p>
            </div>
        <?php endif; ?>
    </div>
</div>