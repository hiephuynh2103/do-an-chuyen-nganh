<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$reviewData = $review ?? [];

if (!function_exists('renderStars')) {
    function renderStars($rating)
    {
        $rating = max(0, min(5, (int)$rating));
        return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
    }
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

$customerName = $reviewData['ten_khach_hang'] ?? $reviewData['ho_ten'] ?? 'Khách hàng';
$rating = (int)($reviewData['so_sao'] ?? $reviewData['rating'] ?? 0);
$content = $reviewData['noi_dung'] ?? $reviewData['comment'] ?? 'Không có nội dung.';
$createdAt = $reviewData['ngay_danh_gia'] ?? $reviewData['ngay_tao'] ?? $reviewData['created_at'] ?? '—';
$currentStatus = (int)($reviewData['trang_thai'] ?? $reviewData['status'] ?? 1);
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
        grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr);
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

    .hn-stars {
        color: #c89a53;
        letter-spacing: .08em;
        font-size: 22px;
        font-weight: 700;
    }

    .hn-content-box {
        background: #fbf7f1;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 20px;
        padding: 20px;
        color: #4f433c;
        font-size: 15px;
        line-height: 1.9;
        min-height: 220px;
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

    .hn-badge-muted {
        background: #f1ece6;
        color: #8a7b71;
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

    @media (max-width: 960px) {
        .hn-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-page">
    <div class="hn-topbar">
        <div>
            <h1>Chi tiết đánh giá</h1>
            <p>Xem thông tin chấm sao, nội dung phản hồi và thay đổi trạng thái hiển thị.</p>
        </div>

        <a href="index.php?page=admin_reviews" class="hn-back-link">
            <i class="fas fa-arrow-left"></i>
            <span>Quay lại danh sách đánh giá</span>
        </a>
    </div>

    <div class="hn-grid">
        <div class="hn-card">
            <div class="hn-card-head">
                <h2>Thông tin đánh giá</h2>
            </div>

            <div class="hn-card-body">
                <div class="hn-info-list">
                    <div class="hn-info-item">
                        <span class="hn-info-label">Khách hàng</span>
                        <div class="hn-info-value"><?= h($customerName) ?></div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Mã đánh giá</span>
                        <div class="hn-info-value">#<?= (int)($reviewData['id_danh_gia'] ?? $reviewData['id'] ?? 0) ?></div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Số sao</span>
                        <div class="hn-info-value">
                            <div class="hn-stars"><?= h(renderStars($rating)) ?></div>
                        </div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Ngày tạo</span>
                        <div class="hn-info-value"><?= h($createdAt) ?></div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Trạng thái</span>
                        <div class="hn-info-value"><?= reviewStatusBadge($currentStatus) ?></div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Đơn hàng liên quan</span>
                        <div class="hn-info-value">#<?= h($reviewData['id_don_hang'] ?? '—') ?></div>
                    </div>

                    <div class="hn-info-item">
                        <span class="hn-info-label">Sản phẩm / Combo</span>
                        <div class="hn-info-value">
                            <?= h($reviewData['ten_mon'] ?? $reviewData['ten_san_pham'] ?? $reviewData['ten_combo'] ?? '—') ?>
                        </div>
                    </div>
                </div>

                <form class="hn-status-form" action="index.php" method="GET">
                    <input type="hidden" name="page" value="admin_review_status">
                    <input type="hidden" name="id" value="<?= (int)($reviewData['id_danh_gia'] ?? 0) ?>">

                    <select name="status" class="hn-select" required>
                        <option value="1" <?= $currentStatus === 1 ? 'selected' : '' ?>>Đang hiển thị</option>
                        <option value="0" <?= $currentStatus === 0 ? 'selected' : '' ?>>Đang ẩn</option>
                    </select>

                    <button type="submit" class="hn-btn-primary">Cập nhật trạng thái</button>
                </form>
            </div>
        </div>

        <div class="hn-card">
            <div class="hn-card-head">
                <h2>Nội dung phản hồi</h2>
            </div>

            <div class="hn-card-body">
                <div class="hn-content-box">
                    <?= nl2br(h($content)) ?>
                </div>
            </div>
        </div>
    </div>
</div>