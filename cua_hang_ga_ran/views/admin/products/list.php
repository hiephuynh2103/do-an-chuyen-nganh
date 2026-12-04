<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$current_cate = $_GET['cate_id'] ?? '';
$totalProducts = is_array($products ?? null) ? count($products) : 0;
$visibleProducts = 0;
$hotProducts = 0;
$outOfStock = 0;

foreach (($products ?? []) as $item) {
    if ((int)($item['trang_thai'] ?? 0) === 1) {
        $visibleProducts++;
    }
    if ((int)($item['la_san_pham_hot'] ?? 0) === 1) {
        $hotProducts++;
    }
    if ((int)($item['ton_kho'] ?? 0) <= 0) {
        $outOfStock++;
    }
}

if (!function_exists('productStatusBadge')) {
    function productStatusBadge($status)
    {
        if ((int)$status === 1) {
            return '<span class="hn-badge hn-badge-success">Đang hiển thị</span>';
        }
        return '<span class="hn-badge hn-badge-muted">Đang ẩn</span>';
    }
}

if (!function_exists('stockBadge')) {
    function stockBadge($stock)
    {
        $stock = (int)$stock;
        if ($stock <= 0) {
            return '<span class="hn-badge hn-badge-danger">Hết hàng</span>';
        }
        if ($stock <= 10) {
            return '<span class="hn-badge hn-badge-warning">Sắp hết · ' . $stock . ' sp</span>';
        }
        return '<span class="hn-badge hn-badge-soft">Tồn kho · ' . $stock . ' sp</span>';
    }
}
?>

<style>
    .hn-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .hn-topbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }

    .hn-topbar h1 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 30px;
        line-height: 1.15;
        color: #241712;
        font-weight: 800;
    }

    .hn-topbar p {
        margin: 8px 0 0;
        color: #6c625d;
        font-size: 15px;
        line-height: 1.7;
    }

    .hn-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 46px;
        padding: 0 20px;
        border-radius: 999px;
        border: none;
        background: linear-gradient(135deg, #c89a53, #a97d3f);
        color: #fff;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 14px;
        box-shadow: 0 12px 24px rgba(169, 125, 63, .22);
    }

    .hn-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .hn-stat-card {
        background: linear-gradient(180deg, #fffdf9 0%, #f6efe4 100%);
        border: 1px solid rgba(200, 154, 83, .18);
        border-radius: 22px;
        padding: 20px 22px;
        box-shadow: 0 10px 24px rgba(36, 23, 18, .05);
    }

    .hn-stat-label {
        font-size: 13px;
        color: #8c7d74;
        margin-bottom: 10px;
    }

    .hn-stat-value {
        font-family: 'Inter', sans-serif;
        font-size: 30px;
        line-height: 1;
        font-weight: 800;
        color: #241712;
    }

    .hn-panel {
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 24px;
        box-shadow: 0 14px 28px rgba(36, 23, 18, .05);
        padding: 20px 22px;
    }

    .hn-panel h2 {
        margin: 0 0 14px;
        font-family: 'Inter', sans-serif;
        font-size: 19px;
        color: #241712;
        font-weight: 700;
        text-align: left;
    }

    .hn-filter-grid {
        display: grid;
        grid-template-columns: minmax(260px, 360px);
        gap: 16px;
    }

    .hn-select {
        width: 100%;
        border: 1px solid #e4d8c9;
        background: #fffdf9;
        border-radius: 16px;
        padding: 14px 16px;
        font-size: 15px;
        color: #2e211b;
        outline: none;
    }

    .hn-product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 20px;
    }

    .hn-product-card {
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 14px 28px rgba(36, 23, 18, .05);
        transition: .2s ease;
    }

    .hn-product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 30px rgba(36, 23, 18, .08);
    }

    .hn-product-image {
        position: relative;
        height: 220px;
        background: #f3ede3;
    }

    .hn-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .hn-chip {
        position: absolute;
        top: 14px;
        left: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 0 12px;
        border-radius: 999px;
        background: #c73634;
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .hn-card-body {
        padding: 18px 18px 16px;
    }

    .hn-category-name {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: #9d7d52;
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .hn-product-name {
        margin: 0 0 10px;
        font-family: 'Inter', sans-serif;
        font-size: 18px;
        line-height: 1.35;
        font-weight: 700;
        color: #241712;
    }

    .hn-product-desc {
        color: #7d736d;
        font-size: 14px;
        line-height: 1.7;
        min-height: 48px;
        margin-bottom: 14px;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .hn-meta-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .hn-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 0 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
    }

    .hn-badge-success {
        background: #eaf7ee;
        color: #1f8f4d;
    }

    .hn-badge-muted {
        background: #f1ece6;
        color: #8a7b71;
    }

    .hn-badge-danger {
        background: #fff1ef;
        color: #d04d3f;
    }

    .hn-badge-warning {
        background: #fff6e8;
        color: #c07d18;
    }

    .hn-badge-soft {
        background: #f4efe8;
        color: #6c625d;
    }

    .hn-price-row {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        margin-bottom: 14px;
    }

    .hn-sale-price {
        font-family: 'Inter', sans-serif;
        font-size: 22px;
        font-weight: 800;
        color: #241712;
    }

    .hn-base-price {
        color: #97897f;
        font-size: 14px;
        text-decoration: line-through;
        margin-bottom: 2px;
    }

    .hn-actions {
        display: flex;
        gap: 10px;
        padding-top: 14px;
        border-top: 1px solid rgba(36, 23, 18, .06);
    }

    .hn-action-btn {
        flex: 1;
        min-height: 42px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
    }

    .hn-action-edit {
        background: #edf7ef;
        color: #228b4f;
    }

    .hn-action-delete {
        background: #fff1ef;
        color: #d04d3f;
    }

    .hn-pagination {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 6px;
    }

    .hn-page-link {
        min-width: 40px;
        height: 40px;
        padding: 0 14px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        border: 1px solid rgba(36, 23, 18, .08);
        color: #6b5f56;
        background: #fff;
    }

    .hn-page-link.is-active {
        background: linear-gradient(135deg, #c89a53, #a97d3f);
        color: #fff;
        border-color: transparent;
    }

    .hn-empty {
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 24px;
        box-shadow: 0 14px 28px rgba(36, 23, 18, .05);
        padding: 56px 24px;
        text-align: center;
        color: #7f746d;
    }

    .hn-empty i {
        font-size: 42px;
        color: #c89a53;
        margin-bottom: 12px;
        display: inline-block;
    }

    .hn-empty h3 {
        margin: 0 0 8px;
        font-family: 'Inter', sans-serif;
        color: #241712;
    }

    @media (max-width: 1100px) {
        .hn-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 700px) {
        .hn-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-page">
    <div class="hn-topbar">
        <div>

        </div>

        <a href="index.php?page=admin_products_form" class="hn-btn-primary">
            <i class="fas fa-plus"></i>
            <span>Thêm sản phẩm</span>
        </a>
    </div>

    <div class="hn-stats">
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tổng sản phẩm</div>
            <div class="hn-stat-value"><?= $totalProducts ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đang hiển thị</div>
            <div class="hn-stat-value"><?= $visibleProducts ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Sản phẩm HOT</div>
            <div class="hn-stat-value"><?= $hotProducts ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Hết hàng</div>
            <div class="hn-stat-value"><?= $outOfStock ?></div>
        </div>
    </div>

    <div class="hn-panel">
        <h2>Bộ lọc nhanh</h2>

        <div class="hn-filter-grid">
            <div>
                <select
                    class="hn-select"
                    onchange="location.href='index.php?page=admin_products&cate_id=' + this.value;">
                    <option value="">Tất cả danh mục</option>
                    <?php foreach (($categories ?? []) as $category): ?>
                        <option value="<?= (int)$category['id_danh_muc'] ?>" <?= ((string)$current_cate === (string)$category['id_danh_muc']) ? 'selected' : '' ?>>
                            <?= h($category['ten_danh_muc']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <?php if (!empty($products)): ?>
        <div class="hn-product-grid">
            <?php foreach ($products as $product): ?>
                <div class="hn-product-card">
                    <div class="hn-product-image">
                        <img
                            src="<?= h(!empty($product['hinh_anh_chinh']) ? $product['hinh_anh_chinh'] : 'assets/images/placeholder.jpg') ?>"
                            alt="<?= h($product['ten_san_pham']) ?>">

                        <?php if ((int)($product['la_san_pham_hot'] ?? 0) === 1): ?>
                            <span class="hn-chip">Hot</span>
                        <?php endif; ?>
                    </div>

                    <div class="hn-card-body">
                        <div class="hn-category-name"><?= h($product['ten_danh_muc'] ?? 'Chưa phân loại') ?></div>

                        <h3 class="hn-product-name"><?= h($product['ten_san_pham']) ?></h3>

                        <div class="hn-product-desc">
                            <?= htmlspecialchars($product['mo_ta'] ?? 'Chưa có mô tả') ?>
                        </div>

                        <div class="hn-meta-row">
                            <?= productStatusBadge($product['trang_thai'] ?? 0) ?>
                            <?= stockBadge($product['ton_kho'] ?? 0) ?>
                        </div>

                        <div class="hn-price-row">
                            <div class="hn-sale-price"><?= number_format((float)($product['gia_ban'] ?? 0), 0, ',', '.') ?>đ</div>

                            <?php if ((float)($product['gia_goc'] ?? 0) > (float)($product['gia_ban'] ?? 0)): ?>
                                <div class="hn-base-price"><?= number_format((float)$product['gia_goc'], 0, ',', '.') ?>đ</div>
                            <?php endif; ?>
                        </div>

                        <div class="hn-actions">
                            <a class="hn-action-btn hn-action-edit js-edit-product"
                                href="index.php?page=admin_products_form&id=<?= (int)$product['id_san_pham'] ?>&return_url=<?= urlencode($_SERVER['REQUEST_URI']) ?>">
                                <i class="fas fa-pen"></i>
                                <span>Sửa</span>
                            </a>

                            <a class="hn-action-btn hn-action-delete"
                                href="index.php?page=admin_products_delete&id=<?= (int)$product['id_san_pham'] ?>"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                <i class="fas fa-trash"></i>
                                <span>Xóa</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (isset($total_pages) && $total_pages > 1): ?>
            <div class="hn-panel">
                <div class="hn-pagination">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a
                            class="hn-page-link <?= (isset($current_page) && (int)$i === (int)$current_page) ? 'is-active' : '' ?>"
                            href="index.php?page=admin_products&page_num=<?= $i ?>&cate_id=<?= h($current_cate) ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="hn-empty">
            <i class="fas fa-burger"></i>
            <h3>Chưa có sản phẩm nào</h3>
            <p>Hãy thêm sản phẩm đầu tiên hoặc thử đổi bộ lọc danh mục.</p>
        </div>
    <?php endif; ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editLinks = document.querySelectorAll('.js-edit-product');

            editLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    sessionStorage.setItem('admin_products_scroll', String(window.scrollY));
                    sessionStorage.setItem('admin_products_return_url', window.location.pathname + window.location.search);
                });
            });

            const savedScroll = sessionStorage.getItem('admin_products_scroll');
            const savedUrl = sessionStorage.getItem('admin_products_return_url');
            const currentUrl = window.location.pathname + window.location.search;

            if (savedScroll !== null && savedUrl === currentUrl) {
                setTimeout(function() {
                    window.scrollTo({
                        top: parseInt(savedScroll, 10) || 0,
                        behavior: 'auto'
                    });
                }, 80);

                sessionStorage.removeItem('admin_products_scroll');
                sessionStorage.removeItem('admin_products_return_url');
            }
        });
    </script>
</div>