<?php
$currentPage = $_GET['page'] ?? 'admin_dashboard';
$adminName = $_SESSION['username'] ?? 'Admin';
$adminRole = $_SESSION['role'] ?? 'Quản trị viên';

function isAdminActive(array $pages, string $currentPage): bool
{
    return in_array($currentPage, $pages, true);
}

$navGroups = [
    [
        'label' => 'Tổng quan',
        'items' => [
            ['page' => 'admin_dashboard', 'icon' => 'fa-chart-line', 'text' => 'Dashboard'],
            ['page' => 'admin_analytics', 'icon' => 'fa-chart-pie', 'text' => 'Phân tích kinh doanh'],
            ['page' => 'admin_pipeline', 'icon' => 'fa-diagram-project', 'text' => 'Giám sát dữ liệu'],
            ['page' => 'admin_pos', 'icon' => 'fa-cash-register', 'text' => 'POS bán hàng'],
            ['page' => 'admin_customer_support', 'icon' => 'fa-headset', 'text' => 'Hỗ trợ khách hàng'],
            ['page' => 'admin_ops_assistant', 'icon' => 'fa-boxes-stacked', 'text' => 'Trợ lý vận hành'],
        ],
    ],
    [
        'label' => 'Quản lý nội dung',
        'items' => [
            ['page' => 'admin_categories', 'icon' => 'fa-layer-group', 'text' => 'Danh mục'],
            ['page' => 'admin_products', 'icon' => 'fa-drumstick-bite', 'text' => 'Sản phẩm'],
            ['page' => 'admin_combos', 'icon' => 'fa-box-open', 'text' => 'Combo'],
            ['page' => 'admin_vouchers', 'icon' => 'fa-ticket', 'text' => 'Voucher'],
            ['page' => 'admin_news', 'icon' => 'fa-newspaper', 'text' => 'Tin tức'],
        ],
    ],
    [
        'label' => 'Vận hành',
        'items' => [
            ['page' => 'admin_orders', 'icon' => 'fa-receipt', 'text' => 'Đơn hàng'],
            ['page' => 'admin_customers', 'icon' => 'fa-users', 'text' => 'Khách hàng'],
            ['page' => 'admin_reviews', 'icon' => 'fa-star', 'text' => 'Đánh giá'],
            ['page' => 'admin_users', 'icon' => 'fa-user-shield', 'text' => 'Tài khoản admin'],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Quản trị Haneul Chicken') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Inter:wght@600;700;800&family=Noto+Sans+KR:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --bg: #f4f1ea;
            --surface: #fbf9f4;
            --surface-2: #ffffff;
            --surface-3: #f1ece3;
            --text: #231814;
            --muted: #746a63;
            --gold: #c89a53;
            --gold-dark: #a97d3f;
            --brown: #2f1c15;
            --brown-soft: #4a2f25;
            --red: #c73634;
            --line: rgba(35, 24, 20, .08);
            --success: #15803d;
            --success-bg: #ecfdf3;
            --warning: #b45309;
            --warning-bg: #fff7ed;
            --info: #1d4ed8;
            --info-bg: #eff6ff;
            --danger: #b91c1c;
            --danger-bg: #fef2f2;
            --shadow-soft: none;
            --radius-lg: 22px;
            --radius-md: 16px;
            --sidebar-width: 288px;
            --header-height: 84px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(200, 154, 83, .08), transparent 25%),
                linear-gradient(180deg, #f8f5ee 0%, #f4f1ea 100%);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        img {
            max-width: 100%;
            display: block;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Inter', sans-serif;
        }

        .admin-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: var(--sidebar-width) 1fr;
        }

        .admin-sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 24px 20px;
            background: rgba(251, 249, 244, .9);
            backdrop-filter: blur(14px);
            border-right: 1px solid var(--line);
        }

        .brand-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, .95), rgba(249, 245, 237, .96));
            border: 1px solid rgba(200, 154, 83, .18);
            border-radius: 13px;
            padding: 18px 18px 16px;
            box-shadow: var(--shadow-soft);
            margin-bottom: 22px;
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .brand-logo {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
        }

        .brand-title {
            font-family: 'Inter', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: .02em;
        }

        .brand-sub {
            font-family: 'Noto Sans KR', sans-serif;
            color: #7f756d;
            font-size: .92rem;
            margin-top: 2px;
        }

        .brand-meta {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: .9rem;
        }

        .nav-group+.nav-group {
            margin-top: 18px;
        }

        .nav-label {
            font-family: 'Inter', sans-serif;
            font-size: .78rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #8c7a63;
            padding: 0 12px;
            margin-bottom: 10px;
        }

        .nav-list {
            list-style: none;
            display: grid;
            gap: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border-radius: 13px;
            color: #46362d;
            transition: background .2s ease, transform .2s ease, color .2s ease;
        }

        .nav-link:hover {
            background: rgba(200, 154, 83, .12);
            color: var(--brown);
            transform: translateX(2px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(200, 154, 83, .18), rgba(169, 125, 63, .12));
            color: var(--brown);
            box-shadow: inset 0 0 0 1px rgba(200, 154, 83, .16);
        }

        .nav-link i {
            width: 18px;
            text-align: center;
            color: var(--gold-dark);
            flex-shrink: 0;
        }

        .admin-main {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 18px 28px;
            background: rgba(244, 241, 234, .82);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(35, 24, 20, .06);
        }

        .topbar-title h1 {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--brown);
            line-height: 1.1;
        }

        .topbar-title p {
            margin-top: 6px;
            color: var(--muted);
            font-size: .95rem;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .topbar-chip,
        .btn,
        .btn-outline,
        .btn-danger,
        .btn-soft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-radius: 13px;
            min-height: 44px;
            padding: 0 18px;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            font-size: .9rem;
            border: none;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease, color .18s ease;
        }

        .topbar-chip {
            background: rgba(255, 255, 255, .88);
            border: 1px solid var(--line);
            color: var(--brown);
            box-shadow: var(--shadow-soft);
        }

        .btn {
            background: linear-gradient(180deg, var(--gold) 0%, var(--gold-dark) 100%);
            color: #fff;
            box-shadow: none;
        }

        .btn:hover,
        .btn-outline:hover,
        .btn-danger:hover,
        .btn-soft:hover,
        .topbar-chip:hover {
            transform: translateY(-1px);
        }

        .btn-outline {
            background: #fff;
            color: var(--brown);
            border: 1px solid rgba(200, 154, 83, .3);
        }

        .btn-soft {
            background: rgba(200, 154, 83, .12);
            color: var(--brown);
            border: 1px solid rgba(200, 154, 83, .12);
        }

        .btn-danger {
            background: var(--brown);
            color: #fff;
        }

        .admin-content {
            padding: 28px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .page-title {
            font-family: 'Inter', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--brown);
            line-height: 1.1;
        }

        .page-subtitle {
            color: var(--muted);
            margin-top: 8px;
            font-size: .98rem;
        }

        .card {
            background: rgba(255, 255, 255, .92);
            border-radius: var(--radius-lg);
            border: 1px solid rgba(35, 24, 20, .06);
            box-shadow: var(--shadow-soft);
            padding: 22px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            border-radius: 16px;
            background: linear-gradient(180deg, rgba(255, 255, 255, .96), rgba(248, 245, 238, .94));
            border: 1px solid rgba(35, 24, 20, .06);
            box-shadow: none;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            right: -14px;
            top: -14px;
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: rgba(200, 154, 83, .08);
        }

        .stat-icon {
            width: 58px;
            height: 58px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--gold-dark);
            font-size: 2rem;
            flex-shrink: 0;
            box-shadow: none;
        }

        .stat-card h3 {
            font-family: 'Inter', sans-serif;
            font-size: .88rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #8e7b64;
            margin-bottom: 8px;
        }

        .stat-card p {
            font-family: 'Inter', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--brown);
            line-height: 1;
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(320px, .8fr);
            gap: 20px;
        }

        .section-title {
            font-family: 'Inter', sans-serif;
            font-size: 1.08rem;
            font-weight: 700;
            color: var(--brown);
            margin-bottom: 16px;
        }

        .section-title-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }

        .muted {
            color: var(--muted);
        }

        .small {
            font-size: .92rem;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }

        .data-table th {
            text-align: left;
            font-family: 'Inter', sans-serif;
            font-size: .84rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #8f7e69;
            padding: 14px 10px;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        .data-table td {
            padding: 16px 10px;
            vertical-align: middle;
            border-bottom: 1px solid rgba(35, 24, 20, .05);
            color: #493933;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table tbody tr:hover {
            background: rgba(200, 154, 83, .05);
        }

        .badge,
        .badge-success,
        .badge-warning,
        .badge-danger,
        .badge-info,
        .badge-cyan {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 30px;
            padding: 0 12px;
            border-radius: 999px;
            font-size: .78rem;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            letter-spacing: .03em;
        }

        .badge {
            background: #efe8dc;
            color: #6e5a4b;
        }

        .badge-success {
            background: var(--success-bg);
            color: var(--success);
        }

        .badge-warning {
            background: var(--warning-bg);
            color: var(--warning);
        }

        .badge-danger {
            background: var(--danger-bg);
            color: var(--danger);
        }

        .badge-info {
            background: var(--info-bg);
            color: var(--info);
        }

        .badge-cyan {
            background: #ecfeff;
            color: #0f766e;
        }

        .admin-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .admin-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-family: 'Inter', sans-serif;
            font-size: .92rem;
            color: var(--brown);
            font-weight: 700;
        }

        .form-control,
        .form-select,
        textarea,
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        input[type="datetime-local"],
        select {
            width: 100%;
            min-height: 48px;
            padding: 0 16px;
            border-radius: 13px;
            border: 1px solid rgba(35, 24, 20, .12);
            background: #fff;
            color: var(--text);
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        textarea {
            min-height: 140px;
            padding: 14px 16px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus,
        textarea:focus,
        input:focus,
        select:focus {
            border-color: rgba(200, 154, 83, .8);
            box-shadow: 0 0 0 4px rgba(200, 154, 83, .14);
        }

        .empty-state {
            text-align: center;
            padding: 36px 18px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 2.6rem;
            color: rgba(169, 125, 63, .7);
            margin-bottom: 14px;
            display: block;
        }

        .action-link {
            color: var(--gold-dark);
            font-family: 'Inter', sans-serif;
            font-weight: 700;
        }

        .mobile-menu-btn {
            display: none;
            width: 46px;
            height: 46px;
            border-radius: 14px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .9);
            color: var(--brown);
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 1180px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 980px) {
            .admin-shell {
                grid-template-columns: 1fr;
            }

            .admin-sidebar {
                position: fixed;
                left: 0;
                top: 0;
                width: min(88vw, 320px);
                transform: translateX(-100%);
                transition: transform .25s ease;
                z-index: 100;
                box-shadow: 0 14px 30px rgba(0, 0, 0, .14);
            }

            .admin-shell.sidebar-open .admin-sidebar {
                transform: translateX(0);
            }

            .mobile-menu-btn {
                display: inline-flex;
            }

            .admin-topbar {
                padding: 16px 18px;
            }

            .admin-content {
                padding: 18px;
            }
        }

        @media (max-width: 640px) {

            .stats-grid,
            .admin-grid-2,
            .admin-grid-3 {
                grid-template-columns: 1fr;
            }

            .topbar-title h1 {
                font-size: 1.2rem;
            }

            .topbar-title p {
                display: none;
            }

            .topbar-actions {
                width: 100%;
                justify-content: space-between;
            }

            .admin-content {
                padding: 14px;
            }

            .card {
                padding: 18px;
                border-radius: 18px;
            }

            .stat-card p {
                font-size: 1.28rem;
            }

            .page-title {
                font-size: 1.35rem;
            }
        }
    </style>
</head>

<body>
    <div class="admin-shell" id="adminShell">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="brand-card">
                <div class="brand-row">
                    <img class="brand-logo" src="assets/images/logo_haneul.png" alt="Haneul Chicken">
                    <div>
                        <div class="brand-title">HANEUL CHICKEN</div>
                        <div class="brand-sub">하늘치킨</div>
                    </div>
                </div>
                <div class="brand-meta">
                    <span>Admin Panel</span>
                    <span><?= htmlspecialchars($adminRole) ?></span>
                </div>
            </div>

            <nav>
                <?php foreach ($navGroups as $group): ?>
                    <div class="nav-group">
                        <div class="nav-label"><?= htmlspecialchars($group['label']) ?></div>
                        <ul class="nav-list">
                            <?php foreach ($group['items'] as $item): ?>
                                <li>
                                    <a class="nav-link <?= isAdminActive([$item['page']], $currentPage) ? 'active' : '' ?>" href="index.php?page=<?= htmlspecialchars($item['page']) ?>">
                                        <i class="fas <?= htmlspecialchars($item['icon']) ?>"></i>
                                        <span><?= htmlspecialchars($item['text']) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div style="display:flex; align-items:center; gap:14px; min-width:0;">
                    <button class="mobile-menu-btn" type="button" id="mobileMenuBtn" aria-label="Mở menu admin">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="topbar-title">
                        <h1><?= htmlspecialchars($title ?? 'Bảng điều khiển quản trị') ?></h1>
                        <p>Quản lý cửa hàng và các hoạt động liên quan.</p>
                    </div>
                </div>
                <div class="topbar-actions">
                    <a class="topbar-chip" href="index.php?page=home" target="_blank">
                        <i class="fas fa-arrow-up-right-from-square"></i>
                        <span>Xem website</span>
                    </a>
                    <div class="topbar-chip">
                        <i class="fas fa-user-circle"></i>
                        <span><?= htmlspecialchars($adminName) ?></span>
                    </div>
                    <a class="btn-danger" href="index.php?page=logout">
                        <i class="fas fa-right-from-bracket"></i>
                        <span>Đăng xuất</span>
                    </a>
                </div>
            </header>

            <main class="admin-content">
                <?php if (!empty($viewFile) && file_exists($viewFile)): ?>
                    <?php include $viewFile; ?>
                <?php else: ?>
                    <div class="card empty-state">
                        <i class="fas fa-triangle-exclamation"></i>
                        <p>Không tìm thấy nội dung trang quản trị.</p>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
    <script>
        (function() {
            const shell = document.getElementById('adminShell');
            const btn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('adminSidebar');
            if (!shell || !btn || !sidebar) return;

            btn.addEventListener('click', function() {
                shell.classList.toggle('sidebar-open');
            });

            document.addEventListener('click', function(e) {
                if (window.innerWidth > 980) return;
                const clickInsideSidebar = sidebar.contains(e.target);
                const clickOnButton = btn.contains(e.target);
                if (!clickInsideSidebar && !clickOnButton) {
                    shell.classList.remove('sidebar-open');
                }
            });
        })();
    </script>
</body>

</html>