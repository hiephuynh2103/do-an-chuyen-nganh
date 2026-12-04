<?php
$is_edit = isset($admin) && !empty($admin);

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
    .hn-password {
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

    .hn-input:focus,
    .hn-select:focus,
    .hn-password:focus {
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

    .hn-preview-admin {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 18px;
        margin-bottom: 12px;
    }

    .hn-avatar {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #d9bb84, #b78542);
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-weight: 800;
        font-size: 20px;
        flex-shrink: 0;
    }

    .hn-preview-name {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        color: #241712;
        margin-bottom: 4px;
    }

    .hn-preview-meta {
        color: #7d736d;
        font-size: 13px;
        line-height: 1.6;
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

    @media (max-width:720px) {
        .hn-form-grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-form-page">
    <div class="hn-form-topbar">
        <div>
            <h1><?= $is_edit ? 'Chỉnh sửa quản trị viên' : 'Thêm quản trị viên mới' ?></h1>
            <p><?= $is_edit ? 'Cập nhật thông tin đăng nhập, vai trò và trạng thái truy cập.' : 'Tạo tài khoản quản trị mới cho hệ thống.' ?></p>
        </div>

        <a href="index.php?page=admin_admins" class="hn-back-link">
            <i class="fas fa-arrow-left"></i>
            <span>Quay lại danh sách admin</span>
        </a>
    </div>

    <form action="index.php?page=admin_admins_save" method="POST">
        <?php if ($is_edit): ?>
            <input type="hidden" name="id_admin" value="<?= (int)$admin['id_admin'] ?>">
        <?php endif; ?>

        <div class="hn-grid">
            <div class="hn-card">
                <div class="hn-card-head">
                    <h2>Thông tin tài khoản</h2>
                </div>

                <div class="hn-card-body">
                    <div class="hn-form-grid-2">
                        <div class="hn-field">
                            <label for="ho_ten">Họ tên *</label>
                            <input
                                id="ho_ten"
                                type="text"
                                name="ho_ten"
                                class="hn-input"
                                required
                                value="<?= h($admin['ho_ten'] ?? '') ?>"
                                placeholder="Nhập họ tên quản trị viên">
                        </div>

                        <div class="hn-field">
                            <label for="email">Email *</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                class="hn-input"
                                required
                                value="<?= h($admin['email'] ?? '') ?>"
                                placeholder="admin@example.com">
                        </div>
                    </div>

                    <div class="hn-form-grid-2">
                        <div class="hn-field">
                            <label for="ten_dang_nhap">Tên đăng nhập *</label>
                            <input
                                id="ten_dang_nhap"
                                type="text"
                                name="ten_dang_nhap"
                                class="hn-input"
                                required
                                value="<?= h($admin['ten_dang_nhap'] ?? $admin['username'] ?? '') ?>"
                                placeholder="Nhập username">
                        </div>

                        <div class="hn-field">
                            <label for="vai_tro">Vai trò *</label>
                            <select id="vai_tro" name="vai_tro" class="hn-select" required>
                                <option value="admin" <?= (($admin['vai_tro'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
                                <option value="manager" <?= (($admin['vai_tro'] ?? '') === 'manager') ? 'selected' : '' ?>>Manager</option>
                                <option value="staff" <?= (($admin['vai_tro'] ?? '') === 'staff') ? 'selected' : '' ?>>Staff</option>
                            </select>
                        </div>
                    </div>

                    <div class="hn-form-grid-2">
                        <div class="hn-field">
                            <label for="mat_khau"><?= $is_edit ? 'Mật khẩu mới' : 'Mật khẩu *' ?></label>
                            <input
                                id="mat_khau"
                                type="password"
                                name="mat_khau"
                                class="hn-password"
                                <?= $is_edit ? '' : 'required' ?>
                                placeholder="<?= $is_edit ? 'Để trống nếu không đổi mật khẩu' : 'Nhập mật khẩu' ?>">
                            <?php if ($is_edit): ?>
                                <div class="hn-help">Chỉ nhập khi bạn muốn thay đổi mật khẩu hiện tại.</div>
                            <?php endif; ?>
                        </div>

                        <div class="hn-field">
                            <label for="so_dien_thoai">Số điện thoại</label>
                            <input
                                id="so_dien_thoai"
                                type="text"
                                name="so_dien_thoai"
                                class="hn-input"
                                value="<?= h($admin['so_dien_thoai'] ?? '') ?>"
                                placeholder="Nhập số điện thoại">
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:24px;">
                <div class="hn-side-card">
                    <h3>Xem nhanh tài khoản</h3>

                    <?php
                    $previewName = $admin['ho_ten'] ?? 'Quản trị viên';
                    $initial = mb_strtoupper(mb_substr(trim((string)$previewName), 0, 1));
                    ?>

                    <div class="hn-preview-admin">
                        <div class="hn-avatar"><?= h($initial ?: 'A') ?></div>
                        <div>
                            <div class="hn-preview-name"><?= h($previewName) ?></div>
                            <div class="hn-preview-meta">
                                <?= h($admin['email'] ?? 'admin@example.com') ?><br>
                                <?= h($admin['vai_tro'] ?? 'admin') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hn-side-card">
                    <h3>Thiết lập truy cập</h3>

                    <div class="hn-toggle-row">
                        <div class="hn-toggle-copy">
                            <strong>Tài khoản hoạt động</strong>
                            <span>Bật để admin có thể đăng nhập vào hệ thống.</span>
                        </div>
                        <label class="hn-switch">
                            <input type="hidden" name="trang_thai" value="0">
                            <input type="checkbox" name="trang_thai" value="1" <?= ($is_edit && (int)($admin['trang_thai'] ?? 0) === 0) ? '' : 'checked' ?>>
                            <span class="hn-switch-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="hn-side-card">
                    <h3>Thao tác</h3>

                    <div class="hn-actions">
                        <button type="submit" class="hn-btn-primary" style="width:100%;">
                            <i class="fas fa-save"></i>
                            <span><?= $is_edit ? 'Cập nhật admin' : 'Lưu admin' ?></span>
                        </button>

                        <a href="index.php?page=admin_admins" class="hn-btn-secondary" style="width:100%;">
                            <i class="fas fa-times"></i>
                            <span>Hủy</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>