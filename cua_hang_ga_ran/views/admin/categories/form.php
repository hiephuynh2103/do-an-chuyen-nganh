<?php
$is_edit = isset($category) && !empty($category);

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

    .hn-form-card {
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 24px;
        box-shadow: 0 14px 28px rgba(36, 23, 18, .05);
        overflow: hidden;
    }

    .hn-form-card-head {
        padding: 20px 24px;
        border-bottom: 1px solid rgba(36, 23, 18, .06);
        background: linear-gradient(180deg, #fffdf9 0%, #f8f1e8 100%);
    }

    .hn-form-card-head h2 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #241712;
    }

    .hn-form-card-body {
        padding: 24px;
    }

    .hn-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(300px, .7fr);
        gap: 24px;
    }

    .hn-stack {
        display: flex;
        flex-direction: column;
        gap: 20px;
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
    .hn-number,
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
        min-height: 150px;
        resize: vertical;
        line-height: 1.75;
    }

    .hn-input:focus,
    .hn-textarea:focus,
    .hn-number:focus,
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
        aspect-ratio: 1 / 1;
        border-radius: 20px;
        overflow: hidden;
        background: #efe7dc;
        border: 1px solid rgba(36, 23, 18, .06);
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
        margin-top: 8px;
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

    @media (max-width: 960px) {
        .hn-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-form-page">
    <div class="hn-form-topbar">
        <div>
            <h1><?= $is_edit ? 'Chỉnh sửa danh mục' : 'Thêm danh mục mới' ?></h1>
            <p><?= $is_edit ? 'Cập nhật thông tin hiển thị cho danh mục hiện có.' : 'Tạo danh mục mới để tổ chức menu rõ ràng hơn.' ?></p>
        </div>

        <a href="index.php?page=admin_categories" class="hn-back-link">
            <i class="fas fa-arrow-left"></i>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <form action="index.php?page=admin_categories_save" method="POST" enctype="multipart/form-data">
        <?php if ($is_edit): ?>
            <input type="hidden" name="id_danh_muc" value="<?= (int)$category['id_danh_muc'] ?>">
        <?php endif; ?>

        <div class="hn-grid">
            <div class="hn-form-card">
                <div class="hn-form-card-head">
                    <h2>Thông tin cơ bản</h2>
                </div>

                <div class="hn-form-card-body hn-stack">
                    <div class="hn-field">
                        <label for="ten_danh_muc">Tên danh mục *</label>
                        <input
                            id="ten_danh_muc"
                            type="text"
                            name="ten_danh_muc"
                            class="hn-input"
                            required
                            value="<?= h($category['ten_danh_muc'] ?? '') ?>"
                            placeholder="Ví dụ: Gà sốt, Combo nhóm, Món ăn kèm...">
                    </div>

                    <div class="hn-field">
                        <label for="mo_ta">Mô tả</label>
                        <textarea
                            id="mo_ta"
                            name="mo_ta"
                            class="hn-textarea"
                            placeholder="Mô tả ngắn cho danh mục để dễ quản lý hoặc hiển thị về sau."><?= h($category['mo_ta'] ?? '') ?></textarea>
                    </div>

                    <div class="hn-field">
                        <label for="thu_tu">Thứ tự hiển thị</label>
                        <input
                            id="thu_tu"
                            type="number"
                            name="thu_tu"
                            class="hn-number"
                            value="<?= h($category['thu_tu'] ?? 0) ?>"
                            min="0"
                            step="1">
                        <div class="hn-help">Số nhỏ hơn sẽ được ưu tiên hiển thị trước.</div>
                    </div>

                    <div class="hn-actions">
                        <button type="submit" class="hn-btn-primary">
                            <i class="fas fa-save"></i>
                            <span><?= $is_edit ? 'Cập nhật danh mục' : 'Lưu danh mục' ?></span>
                        </button>

                        <a href="index.php?page=admin_categories" class="hn-btn-secondary">
                            <i class="fas fa-times"></i>
                            <span>Hủy</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="hn-stack">
                <div class="hn-side-card">
                    <h3>Ảnh đại diện</h3>

                    <div class="hn-preview" style="margin-bottom: 14px;">
                        <?php if ($is_edit && !empty($category['hinh_anh'])): ?>
                            <img src="<?= h($category['hinh_anh']) ?>" alt="<?= h($category['ten_danh_muc']) ?>">
                        <?php else: ?>
                            <img src="assets/images/placeholder.jpg" alt="Preview">
                        <?php endif; ?>
                    </div>

                    <div class="hn-field">
                        <label for="hinh_anh">Tải ảnh lên</label>
                        <input id="hinh_anh" type="file" name="hinh_anh" class="hn-file" accept="image/*">
                        <div class="hn-help">Khuyên dùng ảnh vuông để hiển thị đều đẹp ở danh sách admin.</div>
                    </div>
                </div>

                <div class="hn-side-card">
                    <h3>Hiển thị</h3>

                    <div class="hn-toggle-row">
                        <div class="hn-toggle-copy">
                            <strong>Trạng thái danh mục</strong>
                            <span>Bật để danh mục được sử dụng trong hệ thống.</span>
                        </div>

                        <label class="hn-switch">
                            <input type="hidden" name="trang_thai" value="0">
                            <input type="checkbox" name="trang_thai" value="1" <?= ($is_edit && (int)$category['trang_thai'] === 0) ? '' : 'checked' ?>>
                            <span class="hn-switch-slider"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>