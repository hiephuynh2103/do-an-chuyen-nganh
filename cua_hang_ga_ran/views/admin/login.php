<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập quản trị | Haneul Chicken</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Inter:wght@600;700;800&family=Noto+Sans+KR:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --bg: #f4f1ea;
            --text: #231814;
            --muted: #6f655f;
            --gold: #c89a53;
            --gold-dark: #a97d3f;
            --brown: #2f1c15;
            --line: rgba(35,24,20,.08);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            font-family: 'Be Vietnam Pro', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(200,154,83,.16), transparent 24%),
                radial-gradient(circle at bottom right, rgba(169,125,63,.10), transparent 20%),
                linear-gradient(180deg, #faf7f0 0%, #f4f1ea 100%);
            color: var(--text);
            display: grid;
            place-items: center;
            padding: 24px;
        }
        .auth-shell {
            width: min(1080px, 100%);
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            background: rgba(255,255,255,.88);
            border: 1px solid rgba(35,24,20,.06);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 22px 48px rgba(44,28,20,.10);
            backdrop-filter: blur(16px);
        }
        .auth-showcase {
            position: relative;
            padding: 42px 38px;
            background:
                linear-gradient(180deg, rgba(47,28,21,.92), rgba(73,47,36,.92)),
                url('assets/images/banner1.png') center/cover no-repeat;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 620px;
        }
        .auth-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .auth-brand img {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            object-fit: cover;
            background: rgba(255,255,255,.92);
            padding: 3px;
        }
        .auth-brand strong {
            display: block;
            font-family: 'Inter', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: .02em;
        }
        .auth-brand span {
            display: block;
            margin-top: 4px;
            font-family: 'Noto Sans KR', sans-serif;
            color: rgba(255,255,255,.8);
        }
        .auth-copy h1 {
            font-family: 'Inter', sans-serif;
            font-size: clamp(2rem, 4vw, 3.3rem);
            line-height: 1.04;
            font-weight: 800;
            margin-bottom: 18px;
        }
        .auth-copy p {
            max-width: 460px;
            font-size: 1rem;
            line-height: 1.85;
            color: rgba(255,255,255,.86);
        }
        .auth-points {
            display: grid;
            gap: 12px;
            margin-top: 26px;
        }
        .auth-point {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: .95rem;
            color: rgba(255,255,255,.88);
        }
        .auth-point i {
            color: #f5cf8c;
        }
        .auth-card {
            padding: 42px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(180deg, rgba(255,255,255,.94), rgba(249,246,239,.96));
        }
        .auth-card h2 {
            font-family: 'Inter', sans-serif;
            font-size: 2rem;
            color: var(--brown);
            margin-bottom: 10px;
        }
        .auth-card .sub {
            color: var(--muted);
            line-height: 1.75;
            margin-bottom: 24px;
        }
        .alert-error {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 16px;
            background: #fff4f3;
            border: 1px solid rgba(199,54,52,.12);
            color: #b42318;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-family: 'Inter', sans-serif;
            font-size: .92rem;
            font-weight: 700;
            color: var(--brown);
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9b8e82;
        }
        .input-wrap input {
            width: 100%;
            height: 52px;
            border-radius: 16px;
            border: 1px solid rgba(35,24,20,.12);
            background: #fff;
            padding: 0 16px 0 46px;
            font-size: .98rem;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .input-wrap input:focus {
            border-color: rgba(200,154,83,.85);
            box-shadow: 0 0 0 4px rgba(200,154,83,.14);
        }
        .auth-btn {
            width: 100%;
            height: 54px;
            border-radius: 999px;
            border: none;
            background: linear-gradient(180deg, var(--gold) 0%, var(--gold-dark) 100%);
            color: #fff;
            font-family: 'Inter', sans-serif;
            font-size: .98rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 14px 28px rgba(169,125,63,.22);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .auth-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px rgba(169,125,63,.26);
        }
        .auth-footer {
            margin-top: 18px;
            color: var(--muted);
            font-size: .92rem;
            line-height: 1.7;
        }
        .auth-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            color: var(--brown);
            font-family: 'Inter', sans-serif;
            font-size: .9rem;
            font-weight: 700;
            text-decoration: none;
        }
        @media (max-width: 920px) {
            .auth-shell { grid-template-columns: 1fr; }
            .auth-showcase { min-height: unset; padding: 28px 24px; }
            .auth-card { padding: 30px 24px; }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <section class="auth-showcase">
            <div class="auth-brand">
                <img src="assets/images/logo_haneul.png" alt="Haneul Chicken">
                <div>
                    <strong>HANEUL CHICKEN</strong>
                    <span>하늘치킨</span>
                </div>
            </div>

            <div class="auth-copy">
                <h1>Đăng nhập khu vực quản trị cửa hàng.</h1>
                <p>
                    Theo dõi vận hành, quản lý sản phẩm, xử lý đơn hàng và đồng bộ toàn bộ trải nghiệm thương hiệu Haneul Chicken từ một giao diện gọn gàng, sáng sủa và dễ dùng.
                </p>
                <div class="auth-points">
                    <div class="auth-point"><i class="fas fa-circle-check"></i><span>Quản lý sản phẩm, combo, voucher và đánh giá.</span></div>
                    <div class="auth-point"><i class="fas fa-circle-check"></i><span>Xử lý đơn hàng tập trung với dashboard theo dõi nhanh.</span></div>
                    <div class="auth-point"><i class="fas fa-circle-check"></i><span>Thiết kế đồng bộ với giao diện public của website.</span></div>
                </div>
            </div>
        </section>

        <section class="auth-card">
            <h2>Đăng nhập Admin</h2>
            <p class="sub">Sử dụng tài khoản quản trị để truy cập bảng điều khiển hệ thống.</p>

            <?php if (isset($_SESSION['login_error'])): ?>
                <div class="alert-error">
                    <i class="fas fa-triangle-exclamation"></i>
                    <div><?= htmlspecialchars($_SESSION['login_error']) ?></div>
                </div>
                <?php unset($_SESSION['login_error']); ?>
            <?php endif; ?>

            <form action="index.php?page=handle_login" method="POST">
                <div class="form-group">
                    <label for="username">Tên đăng nhập</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" placeholder="Nhập tên đăng nhập" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Mật khẩu</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Nhập mật khẩu" required>
                    </div>
                </div>

                <button type="submit" class="auth-btn">Đăng nhập hệ thống</button>
            </form>

            <p class="auth-footer">
                Chỉ tài khoản quản trị đã được cấp quyền mới có thể truy cập khu vực này. Mọi hoạt động đăng nhập đều nên được kiểm soát bởi quản trị viên hệ thống.
            </p>

            <a class="auth-back" href="index.php?page=home">
                <i class="fas fa-arrow-left"></i>
                <span>Quay về trang chủ</span>
            </a>
        </section>
    </div>
</body>
</html>
