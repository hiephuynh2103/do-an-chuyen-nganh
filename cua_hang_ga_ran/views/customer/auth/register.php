<?php
$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error'], $_SESSION['success']);
?>

<section class="login-page">
    <div class="login-shell">
        <div class="login-hero">
            <div class="login-hero-badge">
                <i class="fas fa-user-plus"></i>
                <span>Customer Register</span>
            </div>

            <h1>Tạo tài khoản thành viên Haneul Chicken</h1>

            <p>
                Đăng ký tài khoản để theo dõi lịch sử đơn hàng, tích điểm thành viên,
                lưu thông tin cá nhân và gửi đánh giá sau khi hoàn thành đơn.
            </p>

            <div class="login-hero-features">
                <div class="login-feature-item">
                    <div class="login-feature-icon"><i class="fas fa-receipt"></i></div>
                    <div>
                        <strong>Theo dõi đơn hàng</strong>
                        <span>Xem lại các đơn đã đặt và trạng thái xử lý.</span>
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
                        <span>Gửi sao và bình luận sau khi trải nghiệm.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="login-card">
            <div class="login-card-head">
                <h2>Đăng ký tài khoản</h2>
                <p>Nhập thông tin để tạo tài khoản khách hàng.</p>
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

                <form action="index.php?page=handle_register" method="POST" class="login-form">
                    <div class="login-field">
                        <label for="ho_ten">Họ tên</label>
                        <input type="text" id="ho_ten" name="ho_ten" required placeholder="Nhập họ tên của bạn">
                    </div>

                    <div class="login-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="Nhập email của bạn">
                    </div>

                    <div class="login-field">
                        <label for="so_dien_thoai">Số điện thoại</label>
                        <input type="text" id="so_dien_thoai" name="so_dien_thoai" required placeholder="Nhập số điện thoại">
                    </div>

                    <div class="login-field">
                        <label for="mat_khau">Mật khẩu</label>
                        <input type="password" id="mat_khau" name="mat_khau" required minlength="6" placeholder="Tối thiểu 6 ký tự">
                    </div>

                    <div class="login-field">
                        <label for="xac_nhan_mat_khau">Xác nhận mật khẩu</label>
                        <input type="password" id="xac_nhan_mat_khau" name="xac_nhan_mat_khau" required minlength="6" placeholder="Nhập lại mật khẩu">
                    </div>

                    <button type="submit" class="login-submit-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>Đăng ký</span>
                    </button>
                </form>

                <div class="login-footnote">
                    Đã có tài khoản?
                    <a href="index.php?page=customer_login">Đăng nhập ngay</a>
                </div>
            </div>
        </div>
    </div>
</section>