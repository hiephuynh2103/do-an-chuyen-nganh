<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$newsData = $news ?? $tin_tuc ?? [];
$totalNews = is_array($newsData) ? count($newsData) : 0;
$publishedNews = 0;
$draftNews = 0;
$featuredNews = 0;

foreach ($newsData as $item) {
    $status = (int)($item['trang_thai'] ?? 1);
    $featured = (int)($item['noi_bat'] ?? 0);

    if ($status === 1) {
        $publishedNews++;
    } else {
        $draftNews++;
    }

    if ($featured === 1) {
        $featuredNews++;
    }
}

if (!function_exists('newsStatusBadge')) {
    function newsStatusBadge($status)
    {
        if ((int)$status === 1) {
            return '<span class="hn-badge hn-badge-success">Đã đăng</span>';
        }
        return '<span class="hn-badge hn-badge-muted">Bản nháp</span>';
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
        min-width: 1050px;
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

    .hn-news-cell {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .hn-thumb {
        width: 78px;
        height: 78px;
        border-radius: 18px;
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

    .hn-news-title {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #241712;
        margin-bottom: 4px;
        line-height: 1.4;
    }

    .hn-news-meta {
        color: #7d736d;
        font-size: 13px;
        line-height: 1.6;
    }

    .hn-news-summary {
        color: #6d625b;
        font-size: 13px;
        line-height: 1.7;
        max-width: 340px;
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

    .hn-badge-soft {
        background: #f4efe8;
        color: #6c625d;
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

    @media (max-width:1100px) {
        .hn-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width:700px) {
        .hn-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-page">
    <div class="hn-topbar">
        <div>
            <p>Đăng bài, cập nhật nội dung truyền thông và quản lý các bản tin hiển thị ở trang public.</p>
        </div>

        <a href="index.php?page=admin_news_form" class="hn-btn-primary">
            <i class="fas fa-plus"></i>
            <span>Thêm bài viết</span>
        </a>
    </div>

    <div class="hn-stats">
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tổng bài viết</div>
            <div class="hn-stat-value"><?= $totalNews ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đã đăng</div>
            <div class="hn-stat-value"><?= $publishedNews ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Bản nháp</div>
            <div class="hn-stat-value"><?= $draftNews ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tin nổi bật</div>
            <div class="hn-stat-value"><?= $featuredNews ?></div>
        </div>
    </div>

    <div class="hn-card">
        <div class="hn-card-head">
            <h2>Danh sách bài viết</h2>
        </div>

        <?php if (!empty($newsData)): ?>
            <div class="hn-table-wrap">
                <table class="hn-table">
                    <thead>
                        <tr>
                            <th>Bài viết</th>
                            <th>Slug</th>
                            <th>Ngày đăng</th>
                            <th>Nổi bật</th>
                            <th>Trạng thái</th>
                            <th style="width: 110px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($newsData as $item): ?>
                            <?php
                            $id = (int)($item['id_tin_tuc'] ?? $item['id'] ?? 0);
                            $title = $item['tieu_de'] ?? 'Bài viết';
                            $slug = $item['slug'] ?? '';
                            $summary = $item['tom_tat'] ?? 'Chưa có tóm tắt.';
                            $image = $item['anh_dai_dien'] ?? 'assets/images/placeholder.jpg';
                            $publishedAt = $item['ngay_dang'] ?? $item['created_at'] ?? '—';
                            $featured = (int)($item['noi_bat'] ?? 0);
                            $status = $item['trang_thai'] ?? 1;
                            ?>
                            <tr>
                                <td>
                                    <div class="hn-news-cell">
                                        <div class="hn-thumb">
                                            <img src="<?= h($image) ?>" alt="<?= h($title) ?>">
                                        </div>
                                        <div>
                                            <div class="hn-news-title"><?= h($title) ?></div>
                                            <div class="hn-news-summary"><?= h($summary) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="hn-news-meta"><?= h($slug) ?></div>
                                </td>
                                <td><?= h($publishedAt) ?></td>
                                <td>
                                    <?php if ($featured === 1): ?>
                                        <span class="hn-badge hn-badge-soft">Nổi bật</span>
                                    <?php else: ?>
                                        <span class="hn-badge hn-badge-muted">Thường</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= newsStatusBadge($status) ?></td>
                                <td>
                                    <div class="hn-actions">
                                        <a class="hn-action hn-action-edit"
                                            href="index.php?page=admin_news_form&id=<?= $id ?>"
                                            title="Sửa bài viết">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a class="hn-action hn-action-delete"
                                            href="index.php?page=admin_news_delete&id=<?= $id ?>"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này?');"
                                            title="Xóa bài viết">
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
                <i class="fas fa-newspaper"></i>
                <h3>Chưa có bài viết nào</h3>
                <p>Hãy tạo bài viết đầu tiên để hiển thị phần bản tin ở trang chủ và trang chi tiết tin tức.</p>
            </div>
        <?php endif; ?>
    </div>
</div>