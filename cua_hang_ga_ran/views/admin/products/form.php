<?php
$is_edit = isset($product) && !empty($product);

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
        grid-template-columns: minmax(0, 1.35fr) minmax(320px, .65fr);
        gap: 24px;
    }

    .hn-stack {
        display: flex;
        flex-direction: column;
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

    .hn-form-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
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
    .hn-select,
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
        min-height: 140px;
        resize: vertical;
        line-height: 1.75;
    }

    .hn-input:focus,
    .hn-select:focus,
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
        aspect-ratio: 1 / 1;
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

    @media (max-width: 1100px) {
        .hn-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 720px) {
        .hn-form-grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-form-page">
    <div class="hn-form-topbar">
        <div>
            <h1><?= $is_edit ? 'Chỉnh sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h1>
            <p><?= $is_edit ? 'Cập nhật thông tin hiển thị, giá bán và tồn kho cho sản phẩm.' : 'Tạo sản phẩm mới để hiển thị trên trang menu và hệ thống bán hàng.' ?></p>
        </div>

        <a href="index.php?page=admin_products" class="hn-back-link">
            <i class="fas fa-arrow-left"></i>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <form action="index.php?page=admin_products_save" method="POST" enctype="multipart/form-data">
        <?php if ($is_edit): ?>
            <input type="hidden" name="id_san_pham" value="<?= (int)($product['id_san_pham'] ?? 0) ?>">
        <?php endif; ?>

        <div class="hn-grid">
            <div class="hn-stack">
                <div class="hn-card">
                    <div class="hn-card-head">
                        <h2>Thông tin cơ bản</h2>
                    </div>

                    <div class="hn-card-body">
                        <div class="hn-field">
                            <label for="ten_san_pham">Tên sản phẩm *</label>
                            <input
                                id="ten_san_pham"
                                type="text"
                                name="ten_san_pham"
                                class="hn-input"
                                required
                                value="<?= h($product['ten_san_pham'] ?? '') ?>"
                                placeholder="Ví dụ: Gà sốt mật ong, Burger tôm, Combo gia đình...">
                        </div>

                        <div class="hn-form-grid-2">
                            <div class="hn-field">
                                <label for="id_danh_muc">Danh mục *</label>
                                <select id="id_danh_muc" name="id_danh_muc" class="hn-select" required>
                                    <option value="">Chọn danh mục</option>
                                    <?php foreach (($categories ?? []) as $category): ?>
                                        <option
                                            value="<?= (int)$category['id_danh_muc'] ?>"
                                            <?= ((string)($product['id_danh_muc'] ?? '') === (string)$category['id_danh_muc']) ? 'selected' : '' ?>>
                                            <?= h($category['ten_danh_muc']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="hn-field">
                                <label for="ma_san_pham">Mã sản phẩm</label>
                                <input
                                    id="ma_san_pham"
                                    type="text"
                                    name="ma_san_pham"
                                    class="hn-input"
                                    value="<?= h($product['ma_san_pham'] ?? '') ?>"
                                    placeholder="VD: GA-SOT-001">
                            </div>
                        </div>

                        <div class="hn-field">
                            <label for="mo_ta">Mô tả</label>
                            <textarea
                                id="mo_ta"
                                name="mo_ta"
                                class="hn-textarea"
                                style="min-height: 100px;"
                                placeholder="Mô tả hiển thị trên thẻ sản phẩm."><?= h($product['mo_ta'] ?? '') ?></textarea>
                        </div>

                        <div class="hn-field">
                            <label for="tags">Tags</label>
                            <input
                                id="tags"
                                type="text"
                                name="tags"
                                class="hn-input"
                                value="<?= h($product['tags'] ?? '') ?>"
                                placeholder="Ví dụ: cay, best-seller, combo, gà rán">
                            <div class="hn-help">Nhập nhiều tag, ngăn cách bằng dấu phẩy.</div>
                        </div>
                    </div>
                </div>

                <div class="hn-card">
                    <div class="hn-card-head">
                        <h2>Giá bán & tồn kho</h2>
                    </div>

                    <div class="hn-card-body">
                        <div class="hn-form-grid-2">
                            <div class="hn-field">
                                <label for="gia_goc">Giá gốc</label>
                                <input
                                    id="gia_goc"
                                    type="number"
                                    name="gia_goc"
                                    class="hn-input"
                                    min="0"
                                    step="1"
                                    value="<?= h($product['gia_goc'] ?? '') ?>"
                                    placeholder="0">
                            </div>

                            <div class="hn-field">
                                <label for="gia_ban">Giá bán *</label>
                                <input
                                    id="gia_ban"
                                    type="number"
                                    name="gia_ban"
                                    class="hn-input"
                                    required
                                    min="0"
                                    step="1"
                                    value="<?= h($product['gia_ban'] ?? '') ?>"
                                    placeholder="0">
                            </div>
                        </div>

                        <div class="hn-form-grid-2">
                            <div class="hn-field">
                                <label for="phan_tram_giam">Phần trăm giảm</label>
                                <input
                                    id="phan_tram_giam"
                                    type="number"
                                    name="phan_tram_giam"
                                    class="hn-input"
                                    min="0"
                                    max="100"
                                    step="1"
                                    value="<?= h($product['phan_tram_giam'] ?? 0) ?>">
                            </div>

                            <div class="hn-field">
                                <label for="ton_kho">Tồn kho *</label>
                                <input
                                    id="ton_kho"
                                    type="number"
                                    name="ton_kho"
                                    class="hn-input"
                                    required
                                    min="0"
                                    step="1"
                                    value="<?= h($product['ton_kho'] ?? 0) ?>">
                            </div>
                        </div>

                        <div class="hn-field">
                            <label for="nguong_ton_kho">Ngưỡng cảnh báo tồn kho</label>
                            <input
                                id="nguong_ton_kho"
                                type="number"
                                name="nguong_ton_kho"
                                class="hn-input"
                                min="0"
                                step="1"
                                value="<?= h($product['nguong_ton_kho'] ?? 10) ?>">
                            <div class="hn-help">Dùng để cảnh báo sản phẩm sắp hết hàng.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hn-stack">
                <div class="hn-side-card">
                    <h3>Hình ảnh sản phẩm</h3>

                    <div class="hn-preview">
                        <?php if ($is_edit && !empty($product['hinh_anh_chinh'])): ?>
                            <img src="<?= h($product['hinh_anh_chinh']) ?>" alt="<?= h($product['ten_san_pham'] ?? 'Sản phẩm') ?>">
                        <?php else: ?>
                            <img src="assets/images/placeholder.jpg" alt="Preview">
                        <?php endif; ?>
                    </div>

                    <div class="hn-field">
                        <label for="hinh_anh_chinh">Tải ảnh lên</label>
                        <input id="hinh_anh_chinh" type="file" name="hinh_anh_chinh" class="hn-file" accept="image/*">
                        <div class="hn-help">Khuyên dùng ảnh vuông hoặc tỷ lệ gần vuông để hiển thị đẹp.</div>
                    </div>
                </div>

                <div class="hn-side-card">
                    <h3>Thiết lập hiển thị</h3>

                    <div class="hn-toggle-row">
                        <div class="hn-toggle-copy">
                            <strong>Hiển thị trên hệ thống</strong>
                            <span>Bật để sản phẩm xuất hiện ở menu và admin list.</span>
                        </div>
                        <label class="hn-switch">
                            <input type="hidden" name="trang_thai" value="0">
                            <input type="checkbox" name="trang_thai" value="1" <?= ((int)($product['trang_thai'] ?? 1) === 1) ? 'checked' : '' ?>>
                            <span class="hn-switch-slider"></span>
                        </label>
                    </div>

                    <div class="hn-toggle-row">
                        <div class="hn-toggle-copy">
                            <strong>Nổi bật</strong>
                            <span>Dùng cho các section ưu tiên hiển thị ở public.</span>
                        </div>
                        <label class="hn-switch">
                            <input type="hidden" name="noi_bat" value="0">
                            <input type="checkbox" name="noi_bat" value="1" <?= ((int)($product['noi_bat'] ?? 0) === 1) ? 'checked' : '' ?>>
                            <span class="hn-switch-slider"></span>
                        </label>
                    </div>

                    <div class="hn-toggle-row">
                        <div class="hn-toggle-copy">
                            <strong>Sản phẩm HOT</strong>
                            <span>Gắn nhãn nổi bật trực tiếp trên thẻ sản phẩm.</span>
                        </div>
                        <label class="hn-switch">
                            <input type="hidden" name="la_san_pham_hot" value="0">
                            <input type="checkbox" name="la_san_pham_hot" value="1" <?= ((int)($product['la_san_pham_hot'] ?? 0) === 1) ? 'checked' : '' ?>>
                            <span class="hn-switch-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="hn-side-card">
                    <h3>Thao tác</h3>

                    <div class="hn-actions">
                        <button type="submit" class="hn-btn-primary" style="width: 100%;">
                            <i class="fas fa-save"></i>
                            <span><?= $is_edit ? 'Cập nhật sản phẩm' : 'Lưu sản phẩm' ?></span>
                        </button>

                        <a href="index.php?page=admin_products" class="hn-btn-secondary" style="width: 100%;">
                            <i class="fas fa-times"></i>
                            <span>Hủy</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>