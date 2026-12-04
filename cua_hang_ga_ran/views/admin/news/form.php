<?php
$is_edit = isset($news) && !empty($news);

if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}
?>

<style>
    .hn-form-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .hn-form-topbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }

    .hn-form-topbar h1 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 30px;
        line-height: 1.15;
        color: #241712;
        font-weight: 800;
    }

    .hn-form-topbar p {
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
        grid-template-columns: minmax(0, 1.3fr) minmax(320px, .7fr);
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
        padding: 20px 24px;
        border-bottom: 1px solid rgba(36, 23, 18, .06);
        background: linear-gradient(180deg, #fffdf9 0%, #f8f1e8 100%);
    }

    .hn-card-head h2 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #241712;
    }

    .hn-card-body {
        padding: 24px;
    }

    .hn-field {
        margin-bottom: 18px;
    }

    .hn-field:last-child {
        margin-bottom: 0;
    }

    .hn-field label {
        display: block;
        margin-bottom: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 700;
        color: #2f211b;
    }

    .hn-help {
        margin-top: 6px;
        font-size: 13px;
        color: #8a7b71;
        line-height: 1.6;
    }

    .hn-input,
    .hn-textarea,
    .hn-file {
        width: 100%;
        border: 1px solid #e4d8c9;
        background: #fffdf9;
        border-radius: 16px;
        padding: 14px 16px;
        font-size: 15px;
        color: #2e211b;
        outline: none;
        transition: .2s ease;
    }

    .hn-textarea {
        min-height: 120px;
        resize: vertical;
        line-height: 1.75;
    }

    .hn-textarea-lg {
        min-height: 320px;
    }

    .hn-input:focus,
    .hn-textarea:focus,
    .hn-file:focus {
        border-color: #c89a53;
        box-shadow: 0 0 0 4px rgba(200, 154, 83, .12);
        background: #fff;
    }

    .hn-side-card {
        background: #fbf7f1;
        border: 1px solid rgba(200, 154, 83, .16);
        border-radius: 22px;
        padding: 20px;
    }

    .hn-side-card h3 {
        margin: 0 0 16px;
        font-family: 'Inter', sans-serif;
        font-size: 17px;
        font-weight: 700;
        color: #241712;
    }

    .hn-preview {
        width: 100%;
        aspect-ratio: 16 / 10;
        border-radius: 20px;
        overflow: hidden;
        background: #efe7dc;
        border: 1px solid rgba(36, 23, 18, .06);
        margin-bottom: 14px;
    }

    .hn-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .hn-toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 0;
        border-top: 1px dashed rgba(36, 23, 18, .10);
    }

    .hn-toggle-row:first-of-type {
        border-top: none;
        padding-top: 0;
    }

    .hn-toggle-copy strong {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: #241712;
        margin-bottom: 4px;
    }

    .hn-toggle-copy span {
        display: block;
        color: #83766e;
        font-size: 13px;
        line-height: 1.6;
    }

    .hn-switch {
        position: relative;
        width: 56px;
        height: 32px;
        flex-shrink: 0;
    }

    .hn-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .hn-switch-slider {
        position: absolute;
        inset: 0;
        background: #ddd2c5;
        border-radius: 999px;
        transition: .25s ease;
        cursor: pointer;
    }

    .hn-switch-slider::before {
        content: "";
        position: absolute;
        width: 24px;
        height: 24px;
        left: 4px;
        top: 4px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, .15);
        transition: .25s ease;
    }

    .hn-switch input:checked+.hn-switch-slider {
        background: linear-gradient(135deg, #c89a53, #a97d3f);
    }

    .hn-switch input:checked+.hn-switch-slider::before {
        transform: translateX(24px);
    }

    .hn-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .hn-btn-primary,
    .hn-btn-secondary {
        min-height: 48px;
        padding: 0 22px;
        border-radius: 999px;
        border: none;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        cursor: pointer;
    }

    .hn-btn-primary {
        background: linear-gradient(135deg, #c89a53, #a97d3f);
        color: #fff;
        box-shadow: 0 12px 24px rgba(169, 125, 63, .22);
    }

    .hn-btn-secondary {
        background: #f5eee5;
        color: #5f5147;
    }

    @media (max-width:1024px) {
        .hn-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-form-page">
    <div class="hn-form-topbar">
        <div>
            <h1><?= $is_edit ? 'Chỉnh sửa bài viết' : 'Thêm bài viết mới' ?></h1>
            <p><?= $is_edit ? 'Cập nhật tiêu đề, ảnh và nội dung cho bản tin hiện có.' : 'Tạo bài viết mới để hiển thị ở phần bản tin và trang chi tiết tin tức.' ?></p>
        </div>

        <a href="index.php?page=admin_news" class="hn-back-link">
            <i class="fas fa-arrow-left"></i>
            <span>Quay lại danh sách tin</span>
        </a>
    </div>

    <form action="index.php?page=admin_news_save" method="POST" enctype="multipart/form-data">
        <?php if ($is_edit): ?>
            <input type="hidden" name="id_tin_tuc" value="<?= (int)$news['id_tin_tuc'] ?>">
        <?php endif; ?>

        <div class="hn-grid">
            <div class="hn-card">
                <div class="hn-card-head">
                    <h2>Nội dung bài viết</h2>
                </div>

                <div class="hn-card-body">
                    <div class="hn-field">
                        <label for="tieu_de">Tiêu đề *</label>
                        <input
                            id="tieu_de"
                            type="text"
                            name="tieu_de"
                            class="hn-input"
                            required
                            value="<?= h($news['tieu_de'] ?? '') ?>"
                            placeholder="Nhập tiêu đề bài viết">
                    </div>

                    <div class="hn-field">
                        <label for="slug">Slug</label>
                        <input
                            id="slug"
                            type="text"
                            name="slug"
                            class="hn-input"
                            value="<?= h($news['slug'] ?? '') ?>"
                            placeholder="vi-du-ten-bai-viet">
                        <div class="hn-help">Để trống nếu bạn muốn xử lý slug tự động ở controller.</div>
                    </div>

                    <div class="hn-field">
                        <label for="tom_tat">Tóm tắt</label>
                        <textarea
                            id="tom_tat"
                            name="tom_tat"
                            class="hn-textarea"
                            placeholder="Tóm tắt ngắn sẽ hiển thị ở homepage hoặc trang danh sách tin."><?= h($news['tom_tat'] ?? '') ?></textarea>
                    </div>

                    <div class="hn-field">
                        <label for="noi_dung">Nội dung chi tiết *</label>
                        <textarea
                            id="noi_dung"
                            name="noi_dung"
                            class="hn-textarea hn-textarea-lg"
                            required
                            placeholder="Nhập toàn bộ nội dung chi tiết bài viết..."><?= h($news['noi_dung'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:24px;">
                <div class="hn-side-card">
                    <h3>Ảnh đại diện bài viết</h3>

                    <div class="hn-preview">
                        <?php if ($is_edit && !empty($news['anh_dai_dien'])): ?>
                            <img src="<?= h($news['anh_dai_dien']) ?>" alt="<?= h($news['tieu_de']) ?>">
                        <?php else: ?>
                            <img src="assets/images/placeholder.jpg" alt="Preview">
                        <?php endif; ?>
                    </div>

                    <div class="hn-field">
                        <label for="anh_dai_dien">Tải ảnh lên</label>
                        <input id="anh_dai_dien" type="file" name="anh_dai_dien" class="hn-file" accept="image/*">
                    </div>
                </div>

                <div class="hn-side-card">
                    <h3>Thiết lập hiển thị</h3>

                    <div class="hn-toggle-row">
                        <div class="hn-toggle-copy">
                            <strong>Đăng bài</strong>
                            <span>Bật để bài viết hiển thị ngoài public.</span>
                        </div>
                        <label class="hn-switch">
                            <input type="hidden" name="trang_thai" value="0">
                            <input type="checkbox" name="trang_thai" value="1" <?= ($is_edit && (int)($news['trang_thai'] ?? 0) === 0) ? '' : 'checked' ?>>
                            <span class="hn-switch-slider"></span>
                        </label>
                    </div>

                    <div class="hn-toggle-row">
                        <div class="hn-toggle-copy">
                            <strong>Tin nổi bật</strong>
                            <span>Dùng để ưu tiên hiển thị ở trang chủ.</span>
                        </div>
                        <label class="hn-switch">
                            <input type="hidden" name="noi_bat" value="0">
                            <input type="checkbox" name="noi_bat" value="1" <?= ($is_edit && (int)($news['noi_bat'] ?? 0) === 1) ? 'checked' : '' ?>>
                            <span class="hn-switch-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="hn-side-card">
                    <h3>Thao tác</h3>

                    <div class="hn-actions">
                        <button type="submit" class="hn-btn-primary" style="width:100%;">
                            <i class="fas fa-save"></i>
                            <span><?= $is_edit ? 'Cập nhật bài viết' : 'Lưu bài viết' ?></span>
                        </button>

                        <a href="index.php?page=admin_news" class="hn-btn-secondary" style="width:100%;">
                            <i class="fas fa-times"></i>
                            <span>Hủy</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>