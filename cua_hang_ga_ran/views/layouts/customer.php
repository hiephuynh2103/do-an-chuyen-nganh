<?php
$currentPage = $_GET['page'] ?? 'home';

$isCustomerLoggedIn = isset($_SESSION['customer_id']);
$customerName = $_SESSION['customer_name'] ?? ($_SESSION['ho_ten'] ?? 'Khách hàng');
$customerEmail = $_SESSION['customer_email'] ?? ($_SESSION['email'] ?? '');
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Haneul Chicken' ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Inter:wght@700;800;900&family=Noto+Sans+KR:wght@500;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="assets/css/customer/base.css">
    <link rel="stylesheet" href="assets/css/customer/home.css">
    <link rel="stylesheet" href="assets/css/customer/menu.css">
    <link rel="stylesheet" href="assets/css/customer/news.css">
    <link rel="stylesheet" href="assets/css/customer/reviews.css">
    <link rel="stylesheet" href="assets/css/customer/cart.css">
    <link rel="stylesheet" href="assets/css/customer/checkout.css">
    <link rel="stylesheet" href="assets/css/customer/login.css">
    <link rel="stylesheet" href="assets/css/customer/profile.css">
</head>

<body data-page="<?= htmlspecialchars($currentPage, ENT_QUOTES, 'UTF-8') ?>">
    <div class="customer-drawer-overlay" id="customerDrawerOverlay"></div>

    <aside class="customer-drawer" id="customerDrawer">
        <div class="customer-drawer-head">
            <button class="customer-drawer-close" type="button" id="customerDrawerClose" aria-label="Đóng menu">
                <i class="fas fa-times"></i>
            </button>

            <div class="customer-drawer-brand">
                <img src="assets/images/logo_haneul.png" alt="Haneul Chicken">
                <div>
                    <strong>HANEUL CHICKEN</strong>
                    <span>하늘치킨</span>
                </div>
            </div>
        </div>

        <div class="customer-drawer-body">
            <div>
                <div class="drawer-section-title">Điều hướng</div>
                <nav class="drawer-nav">
                    <a href="index.php?page=home" class="drawer-link <?= $currentPage === 'home' ? 'is-active' : '' ?>">
                        <i class="fas fa-house"></i>
                        <span>Trang chủ</span>
                    </a>
                    <a href="index.php?page=menu" class="drawer-link <?= $currentPage === 'menu' ? 'is-active' : '' ?>">
                        <i class="fas fa-utensils"></i>
                        <span>Thực đơn</span>
                    </a>
                    <a href="index.php?page=news" class="drawer-link <?= $currentPage === 'news' ? 'is-active' : '' ?>">
                        <i class="fas fa-newspaper"></i>
                        <span>Tin tức</span>
                    </a>
                    <a href="index.php?page=reviews" class="drawer-link <?= $currentPage === 'reviews' ? 'is-active' : '' ?>">
                        <i class="fas fa-star"></i>
                        <span>Đánh giá</span>
                    </a>
                    <a href="index.php?page=cart_view" class="drawer-link <?= $currentPage === 'cart_view' ? 'is-active' : '' ?>">
                        <i class="fas fa-bag-shopping"></i>
                        <span>Giỏ hàng</span>
                    </a>
                </nav>
            </div>

            <div>
                <div class="drawer-section-title">Tài khoản</div>

                <?php if ($isCustomerLoggedIn): ?>
                    <div class="drawer-account-card">
                        <div class="drawer-account-name"><?= htmlspecialchars($customerName) ?></div>
                        <div class="drawer-account-email"><?= htmlspecialchars($customerEmail) ?></div>

                        <div class="drawer-account-actions">
                            <a href="index.php?page=profile" class="drawer-auth-btn-soft">
                                <i class="fas fa-user"></i>
                                <span>Information</span>
                            </a>
                            <a href="index.php?page=customer_logout" class="drawer-auth-btn">
                                <i class="fas fa-right-from-bracket"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="drawer-account-card">
                        <div class="drawer-account-name">Bạn chưa đăng nhập</div>
                        <div class="drawer-account-email">Đăng nhập để xem thông tin cá nhân và lịch sử đơn hàng.</div>

                        <div class="drawer-account-actions">
                            <a href="index.php?page=customer_login" class="drawer-auth-btn">
                                <i class="fas fa-right-to-bracket"></i>
                                <span>Đăng nhập</span>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </aside>

    <header class="site-header">
        <div class="header-inner">
            <div class="header-left">
                <button class="menu-toggle" id="customerMenuToggle" aria-label="Mở menu">
                    <span class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>

                <a href="index.php?page=menu" class="explore-btn">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 21l3-3"></path>
                        <path d="M17 7l4-4"></path>
                        <path d="M14 4l6 6"></path>
                        <path d="M8 10l6 6"></path>
                        <path d="M13 21l3-3"></path>
                        <path d="M3 7l4 4"></path>
                    </svg>
                    Explore Menu
                </a>
            </div>

            <a href="index.php?page=home" class="logo"
                style="display:flex;flex-direction:row !important;flex-wrap:nowrap !important;align-items:center;justify-content:center;gap:12px;text-decoration:none;">
                <img src="assets/images/logo_haneul.png" alt="Haneul Logo" style="
                    width:65px;
                    height:65px;
                    border-radius:50%;
                    object-fit:cover;
                    border:none;
                    outline:none;
                    box-shadow:0 2px 4px rgba(0,0,0,0.1);
                    mix-blend-mode:multiply;
                    flex-shrink:0;
                    display:block;
                ">

                <div style="display:flex;flex-direction:column;align-items:center;line-height:1.2;white-space:nowrap;">
                    <span class="logo-text-en"
                        style="font-size:1.6rem;font-weight:900;color:#151515;letter-spacing:0.5px;">HANEUL CHICKEN</span>
                    <span class="text-kr"
                        style="font-size:20px;font-weight:600;color:#6b7280;letter-spacing:3px;margin-top:2px;">하늘치킨</span>
                </div>
            </a>

            <div class="header-right">

                <a href="#" class="location-link">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 1 1 18 0Z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span>Locations</span>
                </a>

                <a href="#" class="lang-switch" aria-label="Ngôn ngữ">
                    EN
                    <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"></path>
                    </svg>
                </a>

                <a href="index.php?page=cart_view" class="order-btn">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                        <path d="M3 6h18"></path>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    View Order
                </a>
            </div>
        </div>
    </header>

    <main>
        <?php
        if (isset($viewFile) && file_exists($viewFile)) {
            include $viewFile;
        } else {
            echo '<p style="padding:20px">Không tìm thấy nội dung trang.</p>';
        }
        ?>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-links">
                <a href="#">About Us</a>
                <a href="#">Signature</a>
                <a href="#">Locations</a>
                <a href="#">Careers</a>
                <a href="#">Contact Us</a>
                <a href="#">Cash Voucher</a>
                <a href="#">Sitemap</a>
            </div>

            <div class="footer-newsletter">
                <div class="footer-social">
                    <a href="#">Instagram</a>
                    <a href="#">Facebook</a>
                    <a href="#">TikTok</a>
                </div>

                <div class="footer-contact">
                    <span>info@haneulchicken.vn</span>
                </div>
            </div>

            <div class="footer-brand">
                <h3>HANEUL CHICKEN</h3>
                <p>© 2026 HANEUL CHICKEN. All rights reserved.</p>
                <div class="footer-legal">
                    <a href="#">Terms &amp; Conditions</a>
                    <a href="#">Privacy Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="assets/js/customer/home.js"></script>
    <script>
        (function() {
            const body = document.body;
            const openBtn = document.getElementById('customerMenuToggle');
            const closeBtn = document.getElementById('customerDrawerClose');
            const overlay = document.getElementById('customerDrawerOverlay');

            if (!openBtn || !closeBtn || !overlay) return;

            function openDrawer() {
                body.classList.add('drawer-open');
            }

            function closeDrawer() {
                body.classList.remove('drawer-open');
            }

            openBtn.addEventListener('click', openDrawer);
            closeBtn.addEventListener('click', closeDrawer);
            overlay.addEventListener('click', closeDrawer);

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeDrawer();
            });
        })();
    </script>
<?php require __DIR__ . '/../customer/chef-chat.php'; ?>
</body>

</html>