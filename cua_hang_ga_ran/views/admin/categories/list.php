<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('categoryStatusBadge')) {
    function categoryStatusBadge($status)
    {
        if ((int)$status === 1) {
            return '<span class="hn-badge hn-badge-success">Đang hiển thị</span>';
        }
        return '<span class="hn-badge hn-badge-muted">Đang ẩn</span>';
    }
}

$totalCategories = is_array($categories ?? null) ? count($categories) : 0;
$activeCategories = 0;
$hiddenCategories = 0;

foreach (($categories ?? []) as $item) {
    if ((int)($item['trang_thai'] ?? 0) === 1) {
        $activeCategories++;
    } else {
        $hiddenCategories++;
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

    .hn-btn-primary:hover {
        opacity: .95;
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
        min-width: 860px;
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

    .hn-category-cell {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .hn-thumb {
        width: 62px;
        height: 62px;
        border-radius: 16px;
        overflow: hidden;
        flex-shrink: 0;
        background: #f4efe8;
        border: 1px solid rgba(36, 23, 18, .06);
    }

    .hn-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .hn-category-name {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #241712;
        margin-bottom: 4px;
    }

    .hn-category-desc {
        color: #7b716a;
        font-size: 13px;
        line-height: 1.6;
        max-width: 360px;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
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
        padding: 48px 24px;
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

        <a href="index.php?page=admin_categories_form" class="hn-btn-primary">
            <i class="fas fa-plus"></i>
            <span>Thêm danh mục</span>
        </a>
    </div>

    <div class="hn-stats">
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tổng danh mục</div>
            <div class="hn-stat-value"><?= $totalCategories ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đang hiển thị</div>
            <div class="hn-stat-value"><?= $activeCategories ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đang ẩn</div>
            <div class="hn-stat-value"><?= $hiddenCategories ?></div>
        </div>
    </div>

    <div class="hn-card">
        <div class="hn-card-head">
            <div>
                <h2>Danh sách danh mục</h2>
                <span><?= $totalCategories ?> danh mục trong hệ thống</span>
            </div>
        </div>

        <?php if (!empty($categories)): ?>
            <div class="hn-table-wrap">
                <table class="hn-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Danh mục</th>
                            <th>Thứ tự</th>
                            <th>Trạng thái</th>
                            <th style="width: 120px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td>#<?= (int)$category['id_danh_muc'] ?></td>
                                <td>
                                    <div class="hn-category-cell">
                                        <div class="hn-thumb">
                                            <img src="<?= h($category['hinh_anh'] ?: 'assets/images/placeholder.jpg') ?>" alt="<?= h($category['ten_danh_muc']) ?>">
                                        </div>
                                        <div>
                                            <div class="hn-category-name"><?= h($category['ten_danh_muc']) ?></div>
                                            <div class="hn-category-desc">
                                                <?= h($category['mo_ta'] ?: 'Chưa có mô tả cho danh mục này.') ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= (int)($category['thu_tu'] ?? 0) ?></td>
                                <td><?= categoryStatusBadge($category['trang_thai'] ?? 0) ?></td>
                                <td>
                                    <div class="hn-actions">
                                        <a class="hn-action hn-action-edit"
                                            href="index.php?page=admin_categories_form&id=<?= (int)$category['id_danh_muc'] ?>"
                                            title="Sửa danh mục">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a class="hn-action hn-action-delete"
                                            href="index.php?page=admin_categories_delete&id=<?= (int)$category['id_danh_muc'] ?>"
                                            title="Xóa danh mục"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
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
                <i class="fas fa-folder-open"></i>
                <h3>Chưa có danh mục nào</h3>
                <p>Hãy tạo danh mục đầu tiên để bắt đầu quản lý menu.</p>
            </div>
        <?php endif; ?>
    </div>
</div>