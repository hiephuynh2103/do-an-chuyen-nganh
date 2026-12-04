<?php
$user = $user ?? [];
$orders = $orders ?? [];

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);

$fullName = $user['ho_ten'] ?? 'Khách hàng';
$email = $user['email'] ?? '';
$phone = $user['so_dien_thoai'] ?? '';
$gender = $user['gioi_tinh'] ?? '';
$birthday = $user['ngay_sinh'] ?? '';
$rank = $user['hang_thanh_vien'] ?? 'Đồng';
$points = (int)($user['diem_tich_luy'] ?? 0);
$customerId = (int)($user['id_khach_hang'] ?? 0);
?>

<section class="profile-page">
    <div class="profile-container">
        <div class="profile-page-head">
            <p class="profile-page-kicker">HANEUL MEMBER</p>
            <h1>Thông tin tài khoản</h1>
            <p>Quản lý hồ sơ cá nhân, theo dõi điểm tích lũy và xem lịch sử đơn hàng của bạn.</p>
        </div>

        <div class="profile-layout">
            <aside class="profile-side">
                <div class="profile-member-card">
                    <div class="profile-brand-chip">
                        <i class="fas fa-crown"></i>
                        <span><?= htmlspecialchars($rank) ?> Member</span>
                    </div>

                    <div class="profile-member-top">
                        <img src="assets/images/logo_haneul.png" alt="Haneul Chicken" class="profile-member-logo">
                        <div>
                            <div class="profile-member-name"><?= htmlspecialchars($fullName) ?></div>
                            <div class="profile-member-rank">Mã KH #<?= $customerId ?></div>
                        </div>
                    </div>

                    <div class="profile-points-grid">
                        <div class="profile-points-box">
                            <span>Điểm tích lũy</span>
                            <strong><?= $points ?></strong>
                        </div>
                        <div class="profile-points-box">
                            <span>Hạng hiện tại</span>
                            <strong><?= htmlspecialchars($rank) ?></strong>
                        </div>
                    </div>
                </div>

                <div class="profile-side-links">
                    <a href="#account-info" class="profile-side-link">
                        <i class="fas fa-user"></i>
                        <span>Thông tin tài khoản</span>
                    </a>
                    <a href="#change-password" class="profile-side-link">
                        <i class="fas fa-key"></i>
                        <span>Đổi mật khẩu</span>
                    </a>
                    <a href="#order-history" class="profile-side-link">
                        <i class="fas fa-receipt"></i>
                        <span>Lịch sử đơn hàng</span>
                    </a>
                    <a href="index.php?page=customer_logout" class="profile-side-link">
                        <i class="fas fa-right-from-bracket"></i>
                        <span>Đăng xuất</span>
                    </a>
                </div>
            </aside>

            <div class="profile-main">
                <div class="profile-card" id="account-info">
                    <div class="profile-card-head">
                        <h2>Cập nhật thông tin</h2>
                    </div>

                    <div class="profile-card-body">
                        <?php if ($success): ?>
                            <div class="profile-alert profile-alert-success"><?= htmlspecialchars($success) ?></div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                            <div class="profile-alert profile-alert-error"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form action="index.php?page=profile_update_info" method="POST">
                            <div class="profile-form-grid">
                                <div class="profile-field">
                                    <label for="ho_ten">Họ và tên</label>
                                    <input type="text" id="ho_ten" name="ho_ten" value="<?= htmlspecialchars($fullName) ?>" required>
                                </div>

                                <div class="profile-field">
                                    <label for="so_dien_thoai">Số điện thoại</label>
                                    <input type="text" id="so_dien_thoai" name="so_dien_thoai" value="<?= htmlspecialchars($phone) ?>" required>
                                </div>

                                <div class="profile-field profile-field-full">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" value="<?= htmlspecialchars($email) ?>" disabled>
                                </div>

                                <div class="profile-field">
                                    <label for="ngay_sinh">Ngày sinh</label>
                                    <input type="date" id="ngay_sinh" name="ngay_sinh" value="<?= htmlspecialchars($birthday) ?>">
                                </div>

                                <div class="profile-field">
                                    <label for="gioi_tinh">Giới tính</label>
                                    <select id="gioi_tinh" name="gioi_tinh">
                                        <option value="">-- Chọn --</option>
                                        <option value="Nam" <?= $gender === 'Nam' ? 'selected' : '' ?>>Nam</option>
                                        <option value="Nữ" <?= $gender === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                                        <option value="Khác" <?= $gender === 'Khác' ? 'selected' : '' ?>>Khác</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="profile-btn">Lưu thay đổi</button>
                        </form>
                    </div>
                </div>

                <div class="profile-card" id="change-password">
                    <div class="profile-card-head">
                        <h2>Đổi mật khẩu</h2>
                    </div>

                    <div class="profile-card-body">
                        <form action="index.php?page=profile_change_pass" method="POST">
                            <div class="profile-form-grid">
                                <div class="profile-field profile-field-full">
                                    <label for="old_password">Mật khẩu hiện tại</label>
                                    <input type="password" id="old_password" name="old_password" required>
                                </div>

                                <div class="profile-field">
                                    <label for="new_password">Mật khẩu mới</label>
                                    <input type="password" id="new_password" name="new_password" required>
                                </div>

                                <div class="profile-field">
                                    <label for="confirm_password">Xác nhận mật khẩu mới</label>
                                    <input type="password" id="confirm_password" name="confirm_password" required>
                                </div>
                            </div>

                            <button type="submit" class="profile-btn">Đổi mật khẩu</button>
                        </form>
                    </div>
                </div>

                <div class="profile-card" id="order-history">
                    <div class="profile-card-head">
                        <h2>Lịch sử đơn hàng</h2>
                    </div>

                    <div class="profile-card-body">
                        <?php if (!empty($orders)): ?>
                            <div class="profile-orders">
                                <?php foreach ($orders as $order): ?>
                                    <?php
                                    $status = $order['trang_thai'] ?? '';
                                    $statusClass = 'soft';
                                    $statusLabel = ucfirst((string)$status);

                                    if ($status === 'cho_xac_nhan') {
                                        $statusClass = 'warning';
                                        $statusLabel = 'Chờ xác nhận';
                                    } elseif ($status === 'dang_chuan_bi') {
                                        $statusClass = 'info';
                                        $statusLabel = 'Đang chuẩn bị';
                                    } elseif ($status === 'dang_giao') {
                                        $statusClass = 'soft';
                                        $statusLabel = 'Đang giao';
                                    } elseif ($status === 'hoan_thanh') {
                                        $statusClass = 'success';
                                        $statusLabel = 'Hoàn thành';
                                    } elseif ($status === 'da_huy') {
                                        $statusClass = 'danger';
                                        $statusLabel = 'Đã hủy';
                                    }
                                    ?>
                                    <div class="profile-order">
                                        <div>
                                            <strong><?= htmlspecialchars($order['ma_don_hang'] ?? 'Đơn hàng') ?></strong>
                                            <div class="profile-order-meta">
                                                Ngày đặt: <?= htmlspecialchars($order['ngay_dat_hang'] ?? '') ?><br>
                                                Thanh toán: <?= htmlspecialchars($order['phuong_thuc_thanh_toan'] ?? 'COD') ?>
                                            </div>
                                            <span class="profile-badge <?= $statusClass ?>"><?= htmlspecialchars($statusLabel) ?></span>
                                        </div>

                                        <div class="profile-order-right">
                                            <span class="profile-order-total">
                                                <?= number_format((float)($order['thanh_tien'] ?? 0), 0, ',', '.') ?>đ
                                            </span>
                                            <a class="profile-order-link" href="index.php?page=order_detail&id=<?= (int)($order['id_don_hang'] ?? 0) ?>">
                                                <i class="fas fa-eye"></i>
                                                <span>Xem chi tiết</span>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="profile-empty">
                                Bạn chưa có đơn hàng nào.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>