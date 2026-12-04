<?php
$is_edit = isset($voucher) && !empty($voucher);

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
        grid-template-columns: minmax(0, 1.2fr) minmax(320px, .8fr);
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
    .hn-textarea {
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

    .hn-input:focus,
    .hn-select:focus,
    .hn-textarea:focus {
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

    .hn-preview-box {
        background: linear-gradient(135deg, #c89a53, #a97d3f);
        color: #fff;
        border-radius: 22px;
        padding: 22px;
        box-shadow: 0 16px 28px rgba(169, 125, 63, .18);
    }

    .hn-preview-box .code {
        font-family: 'Inter', sans-serif;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: .04em;
        margin-bottom: 10px;
    }

    .hn-preview-box .desc {
        font-size: 14px;
        line-height: 1.7;
        opacity: .95;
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

    @media (max-width: 1024px) {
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
            <h1><?= $is_edit ? 'Chỉnh sửa voucher' : 'Thêm voucher mới' ?></h1>
            <p><?= $is_edit ? 'Cập nhật thông tin chương trình giảm giá đang áp dụng.' : 'Tạo voucher mới để triển khai chương trình ưu đãi cho khách hàng.' ?></p>
        </div>

        <a href="index.php?page=admin_vouchers" class="hn-back-link">
            <i class="fas fa-arrow-left"></i>
            <span>Quay lại danh sách voucher</span>
        </a>
    </div>

    <form action="index.php?page=admin_vouchers_save" method="POST">
        <?php if ($is_edit): ?>
            <input type="hidden" name="id_voucher" value="<?= (int)$voucher['id_voucher'] ?>">
        <?php endif; ?>

        <div class="hn-grid">
            <div class="hn-card">
                <div class="hn-card-head">
                    <h2>Thông tin voucher</h2>
                </div>

                <div class="hn-card-body">
                    <div class="hn-form-grid-2">
                        <div class="hn-field">
                            <label for="ma_voucher">Mã voucher *</label>
                            <input
                                id="ma_voucher"
                                type="text"
                                name="ma_voucher"
                                class="hn-input"
                                required
                                value="<?= h($voucher['ma_voucher'] ?? '') ?>"
                                placeholder="Ví dụ: HANEUL50">
                        </div>

                        <div class="hn-field">
                            <label for="loai_giam_gia">Loại giảm giá *</label>
                            <select id="loai_giam_gia" name="loai_giam_gia" class="hn-select" required>
                                <option value="phan_tram" <?= (($voucher['loai_giam_gia'] ?? '') === 'phan_tram') ? 'selected' : '' ?>>Phần trăm (%)</option>
                                <option value="tien_mat" <?= (($voucher['loai_giam_gia'] ?? '') === 'tien_mat') ? 'selected' : '' ?>>Tiền mặt (VNĐ)</option>
                            </select>
                        </div>
                    </div>

                    <div class="hn-form-grid-2">
                        <div class="hn-field">
                            <label for="gia_tri_giam">Giá trị giảm *</label>
                            <input
                                id="gia_tri_giam"
                                type="number"
                                name="gia_tri_giam"
                                class="hn-input"
                                required
                                min="0"
                                step="1"
                                value="<?= h($voucher['gia_tri_giam'] ?? '') ?>"
                                placeholder="0">
                        </div>

                        <div class="hn-field">
                            <label for="don_hang_toi_thieu">Đơn tối thiểu</label>
                            <input
                                id="don_hang_toi_thieu"
                                type="number"
                                name="don_hang_toi_thieu"
                                class="hn-input"
                                min="0"
                                step="1"
                                value="<?= h($voucher['don_hang_toi_thieu'] ?? 0) ?>"
                                placeholder="0">
                        </div>
                    </div>

                    <div class="hn-form-grid-2">
                        <div class="hn-field">
                            <label for="so_luong">Số lượng voucher *</label>
                            <input
                                id="so_luong"
                                type="number"
                                name="so_luong"
                                class="hn-input"
                                required
                                min="0"
                                step="1"
                                value="<?= h($voucher['so_luong'] ?? 0) ?>">
                        </div>

                        <div class="hn-field">
                            <label for="gioi_han_moi_khach">Giới hạn / khách</label>
                            <input
                                id="gioi_han_moi_khach"
                                type="number"
                                name="gioi_han_moi_khach"
                                class="hn-input"
                                min="1"
                                step="1"
                                value="<?= h($voucher['gioi_han_moi_khach'] ?? 1) ?>">
                        </div>
                    </div>

                    <div class="hn-form-grid-2">
                        <div class="hn-field">
                            <label for="ngay_bat_dau">Ngày bắt đầu *</label>
                            <input
                                id="ngay_bat_dau"
                                type="datetime-local"
                                name="ngay_bat_dau"
                                class="hn-input"
                                value="<?= !empty($voucher['ngay_bat_dau']) ? date('Y-m-d\TH:i', strtotime($voucher['ngay_bat_dau'])) : '' ?>"
                                required>
                        </div>

                        <div class="hn-field">
                            <label for="ngay_ket_thuc">Ngày kết thúc *</label>
                            <input
                                id="ngay_ket_thuc"
                                type="datetime-local"
                                name="ngay_ket_thuc"
                                class="hn-input"
                                value="<?= !empty($voucher['ngay_ket_thuc']) ? date('Y-m-d\TH:i', strtotime($voucher['ngay_ket_thuc'])) : '' ?>"
                                required>
                        </div>
                    </div>

                    <div class="hn-field">
                        <label for="mo_ta">Mô tả / ghi chú</label>
                        <textarea
                            id="mo_ta"
                            name="mo_ta"
                            class="hn-textarea"
                            placeholder="Mô tả ngắn về mục đích sử dụng của voucher này."><?= h($voucher['mo_ta'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:24px;">
                <div class="hn-side-card">
                    <h3>Xem nhanh voucher</h3>

                    <div class="hn-preview-box">
                        <div class="code"><?= h($voucher['ma_voucher'] ?? 'HANEUL50') ?></div>
                        <div class="desc">
                            Giảm <?= h($voucher['gia_tri_giam'] ?? '0') ?> <?= (($voucher['loai_giam_gia'] ?? 'phan_tram') === 'tien_mat') ? 'VNĐ' : '%' ?>
                            cho đơn từ <?= number_format((float)($voucher['don_hang_toi_thieu'] ?? 0), 0, ',', '.') ?>đ
                        </div>
                    </div>
                </div>

                <div class="hn-side-card">
                    <h3>Thiết lập hiển thị</h3>

                    <div class="hn-toggle-row">
                        <div class="hn-toggle-copy">
                            <strong>Kích hoạt voucher</strong>
                            <span>Bật để voucher có thể được áp dụng trên hệ thống.</span>
                        </div>
                        <label class="hn-switch">
                            <input type="hidden" name="trang_thai" value="0">
                            <input type="checkbox" name="trang_thai" value="1" <?= ($is_edit && (int)($voucher['trang_thai'] ?? 0) === 0) ? '' : 'checked' ?>>
                            <span class="hn-switch-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="hn-side-card">
                    <h3>Thao tác</h3>

                    <div class="hn-actions">
                        <button type="submit" class="hn-btn-primary" style="width:100%;">
                            <i class="fas fa-save"></i>
                            <span><?= $is_edit ? 'Cập nhật voucher' : 'Lưu voucher' ?></span>
                        </button>

                        <a href="index.php?page=admin_vouchers" class="hn-btn-secondary" style="width:100%;">
                            <i class="fas fa-times"></i>
                            <span>Hủy</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>