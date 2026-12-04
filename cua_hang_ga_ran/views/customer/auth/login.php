<?php
$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error'], $_SESSION['success']);
?>

<section class="login-page">
    <div class="login-shell">
        <div class="login-hero">
            <div class="login-hero-badge">
                <i class="fas fa-user-check"></i>
                <span>Customer Login</span>
            </div>

            <h1>Đăng nhập để theo dõi đơn hàng và quản lý tài khoản thành viên</h1>

            <p>
                Truy cập tài khoản của bạn để xem lịch sử đơn hàng, cập nhật thông tin cá nhân,
                tích điểm thành viên và gửi đánh giá sau khi hoàn thành đơn.
            </p>

            <div class="login-hero-features">
                <div class="login-feature-item">
                    <div class="login-feature-icon"><i class="fas fa-receipt"></i></div>
                    <div>
                        <strong>Lịch sử đơn hàng</strong>
                        <span>Xem lại đơn đã đặt và trạng thái giao hàng.</span>
                    </div>
                </div>

                <div class="login-feature-item">
                    <div class="login-feature-icon"><i class="fas fa-medal"></i></div>
                    <div>
                        <strong>Tích điểm thành viên</strong>
                        <span>Nhận điểm sau mỗi đơn hàng hoàn tất.</span>
                    </div>
                </div>

                <div class="login-feature-item">
                    <div class="login-feature-icon"><i class="fas fa-star"></i></div>
                    <div>
                        <strong>Đánh giá món ăn</strong>
                        <span>Gửi sao và bình luận khi đơn đã hoàn thành.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="login-card">
            <div class="login-card-head">
                <h2>Đăng nhập tài khoản</h2>
                <p>Nhập email và mật khẩu để tiếp tục.</p>
            </div>

            <div class="login-card-body">
                <?php if (!empty($error)): ?>
                    <div class="login-alert login-alert-error">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="login-alert login-alert-success">
                        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form action="index.php?page=handle_customer_login" method="POST" class="login-form">
                    <div class="login-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="Nhập email của bạn">
                    </div>

                    <div class="login-field">
                        <label for="mat_khau">Mật khẩu</label>
                        <input type="password" id="mat_khau" name="mat_khau" required placeholder="Nhập mật khẩu">
                    </div>

                    <button type="submit" class="login-submit-btn">
                        <i class="fas fa-right-to-bracket"></i>
                        <span>Đăng nhập</span>
                    </button>
                </form>

                <div class="login-footnote">
                    Chưa có tài khoản?
                    <a href="index.php?page=register">Đăng ký ngay</a>
                </div>
            </div>
        </div>
    </div>
</section>