<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$reviewsData = $reviews ?? [];
$totalReviews = is_array($reviewsData) ? count($reviewsData) : 0;
$visibleReviews = 0;
$hiddenReviews = 0;
$avgRating = 0;
$totalRating = 0;

foreach ($reviewsData as $review) {
    $rating = (int)($review['so_sao'] ?? $review['rating'] ?? 0);
    $status = (int)($review['trang_thai'] ?? $review['status'] ?? 1);

    $totalRating += $rating;

    if ($status === 1) {
        $visibleReviews++;
    } else {
        $hiddenReviews++;
    }
}

if ($totalReviews > 0) {
    $avgRating = round($totalRating / $totalReviews, 1);
}

if (!function_exists('reviewStatusBadge')) {
    function reviewStatusBadge($status)
    {
        if ((int)$status === 1) {
            return '<span class="hn-badge hn-badge-success">Đang hiển thị</span>';
        }
        return '<span class="hn-badge hn-badge-muted">Đang ẩn</span>';
    }
}

if (!function_exists('renderStars')) {
    function renderStars($rating)
    {
        $rating = max(0, min(5, (int)$rating));
        return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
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

    .hn-review-title {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        color: #241712;
        margin-bottom: 4px;
    }

    .hn-review-meta {
        color: #7d736d;
        font-size: 13px;
        line-height: 1.6;
    }

    .hn-stars {
        color: #c89a53;
        letter-spacing: .08em;
        font-size: 14px;
        font-weight: 700;
    }

    .hn-review-snippet {
        color: #6d625b;
        font-size: 13px;
        line-height: 1.7;
        max-width: 320px;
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

    .hn-action-view {
        background: #eef5ff;
        color: #2b6fd6;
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
            <div class="hn-stat-label">Tổng đánh giá</div>
            <div class="hn-stat-value"><?= $totalReviews ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đang hiển thị</div>
            <div class="hn-stat-value"><?= $visibleReviews ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đang ẩn</div>
            <div class="hn-stat-value"><?= $hiddenReviews ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Điểm trung bình</div>
            <div class="hn-stat-value"><?= $avgRating ?></div>
        </div>
    </div>

    <div class="hn-card">
        <div class="hn-card-head">
            <h2>Danh sách đánh giá</h2>
        </div>

        <?php if (!empty($reviewsData)): ?>
            <div class="hn-table-wrap">
                <table class="hn-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Khách hàng</th>
                            <th>Đánh giá</th>
                            <th>Nội dung</th>
                            <th>Ngày tạo</th>
                            <th>Trạng thái</th>
                            <th style="width: 110px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reviewsData as $review): ?>
                            <?php
                            $id = (int)($review['id_danh_gia'] ?? $review['id'] ?? 0);
                            $customerName = $review['ten_khach_hang'] ?? $review['ho_ten'] ?? 'Khách hàng';
                            $rating = (int)($review['so_sao'] ?? $review['rating'] ?? 0);
                            $content = $review['noi_dung'] ?? $review['comment'] ?? 'Không có nội dung.';
                            $createdAt = $review['ngay_danh_gia'] ?? $review['ngay_tao'] ?? $review['created_at'] ?? '—';
                            ?>
                            <tr>
                                <td>#<?= $id ?></td>
                                <td>
                                    <div class="hn-review-title"><?= h($customerName) ?></div>
                                    <div class="hn-review-meta">Mã đánh giá: #<?= $id ?></div>
                                </td>
                                <td>
                                    <div class="hn-stars"><?= h(renderStars($rating)) ?></div>
                                </td>
                                <td>
                                    <div class="hn-review-snippet"><?= h($content) ?></div>
                                </td>
                                <td><?= h($createdAt) ?></td>
                                <td><?= reviewStatusBadge($review['trang_thai'] ?? $review['status'] ?? 1) ?></td>
                                <td>
                                    <div class="hn-actions">
                                        <a class="hn-action hn-action-view"
                                            href="index.php?page=admin_review_detail&id=<?= $id ?>"
                                            title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a class="hn-action hn-action-delete"
                                            href="index.php?page=admin_review_delete&id=<?= $id ?>"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa đánh giá này?');"
                                            title="Xóa đánh giá">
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
                <i class="fas fa-star"></i>
                <h3>Chưa có đánh giá nào</h3>
                <p>Các đánh giá từ khách hàng sẽ xuất hiện ở đây khi hệ thống phát sinh dữ liệu.</p>
            </div>
        <?php endif; ?>
    </div>
</div>