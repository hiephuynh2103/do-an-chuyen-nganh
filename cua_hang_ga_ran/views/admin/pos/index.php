<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$categoriesData = $categories ?? [];
$productsData = $products ?? [];
$combosData = $combos ?? [];
$customersData = $customers ?? [];
$cartItems = $cart_items ?? $cart ?? [];

$cartSubtotal = 0;
foreach ($cartItems as $item) {
    $qty = (int)($item['qty'] ?? $item['so_luong'] ?? $item['quantity'] ?? 1);
    $price = (float)($item['price'] ?? $item['gia_ban'] ?? $item['don_gia'] ?? 0);
    $cartSubtotal += ($qty * $price);
}
?>

<style>
    .pos-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .pos-topbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }

    .pos-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 999px;
        background: linear-gradient(135deg, #c89a53, #a97d3f);
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 12px 24px rgba(169, 125, 63, .22);
    }

    .pos-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(340px, .65fr);
        gap: 24px;
        align-items: start;
    }

    .pos-left,
    .pos-right {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .pos-card {
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 24px;
        box-shadow: 0 14px 28px rgba(36, 23, 18, .05);
        overflow: hidden;
    }

    .pos-card-head {
        padding: 20px 22px;
        border-bottom: 1px solid rgba(36, 23, 18, .06);
        background: linear-gradient(180deg, #fffdf9 0%, #f8f1e8 100%);
    }

    .pos-card-head h2 {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #241712;
    }

    .pos-card-body {
        padding: 22px;
    }

    .pos-toolbar {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 240px;
        gap: 14px;
    }

    .pos-input,
    .pos-select {
        width: 100%;
        border: 1px solid #e4d8c9;
        background: #fffdf9;
        border-radius: 16px;
        padding: 14px 16px;
        font-size: 15px;
        color: #2e211b;
        outline: none;
    }

    .pos-categories {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 16px;
    }

    .pos-category-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 0 16px;
        border-radius: 999px;
        background: #f5eee5;
        color: #5f5147;
        text-decoration: none;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 700;
    }

    .pos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 18px;
    }

    .pos-product {
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 10px 22px rgba(36, 23, 18, .05);
        display: flex;
        flex-direction: column;
    }

    .pos-product-image {
        width: 100%;
        aspect-ratio: 1 / 1;
        background: #f0e7dc;
        overflow: hidden;
    }

    .pos-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .pos-product-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex-grow: 1;
    }

    .pos-product-category {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: #a07e52;
        font-family: 'Inter', sans-serif;
        font-weight: 700;
    }

    .pos-product-title {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #241712;
        line-height: 1.4;
        min-height: 44px;
    }

    .pos-product-price {
        font-family: 'Inter', sans-serif;
        font-size: 20px;
        font-weight: 800;
        color: #241712;
    }

    .pos-product-stock {
        font-size: 13px;
        color: #7d736d;
        line-height: 1.6;
    }

    .pos-product-action {
        margin-top: auto;
    }

    .pos-add-btn {
        width: 100%;
        min-height: 42px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #c89a53, #a97d3f);
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 10px 22px rgba(169, 125, 63, .18);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .pos-cart-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .pos-cart-item {
        display: flex;
        gap: 14px;
        padding: 14px;
        background: #fbf7f1;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 18px;
    }

    .pos-cart-thumb {
        width: 68px;
        height: 68px;
        border-radius: 14px;
        overflow: hidden;
        flex-shrink: 0;
        background: #ece3d7;
    }

    .pos-cart-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .pos-cart-info {
        flex: 1;
        min-width: 0;
    }

    .pos-cart-title {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: #241712;
        margin-bottom: 6px;
    }

    .pos-cart-meta {
        color: #7d736d;
        font-size: 13px;
        line-height: 1.6;
    }

    .pos-cart-right {
        text-align: right;
        white-space: nowrap;
    }

    .pos-cart-price {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        font-weight: 800;
        color: #241712;
        margin-bottom: 8px;
    }

    .pos-qty {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 999px;
        padding: 4px;
    }

    .pos-qty a {
        width: 28px;
        height: 28px;
        text-decoration: none;
        border-radius: 50%;
        background: #f5eee5;
        color: #5f5147;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .pos-qty span {
        min-width: 24px;
        text-align: center;
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        color: #241712;
        font-size: 13px;
    }

    .pos-summary {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .pos-summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: #4b3f39;
        font-size: 15px;
    }

    .pos-summary-row strong {
        font-family: 'Inter', sans-serif;
        color: #241712;
    }

    .pos-summary-row.is-final {
        margin-top: 6px;
        padding-top: 12px;
        border-top: 1px solid rgba(36, 23, 18, .08);
        font-size: 17px;
    }

    .pos-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 18px;
    }

    .pos-btn-primary,
    .pos-btn-secondary {
        min-height: 48px;
        border: none;
        border-radius: 16px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .pos-btn-primary {
        background: linear-gradient(135deg, #c89a53, #a97d3f);
        color: #fff;
        box-shadow: 0 12px 24px rgba(169, 125, 63, .22);
        cursor: pointer;
    }

    .pos-btn-secondary {
        background: #f5eee5;
        color: #5f5147;
    }

    .pos-empty {
        text-align: center;
        padding: 34px 12px;
        color: #7f746d;
    }

    .pos-empty i {
        font-size: 34px;
        color: #c89a53;
        margin-bottom: 10px;
        display: inline-block;
    }

    .pos-empty h3 {
        margin: 0 0 8px;
        font-family: 'Inter', sans-serif;
        color: #241712;
        font-size: 18px;
    }

    .pos-note {
        margin-top: 14px;
        font-size: 13px;
        line-height: 1.7;
        color: #83766e;
        background: #fbf7f1;
        border: 1px dashed rgba(36, 23, 18, .10);
        border-radius: 16px;
        padding: 12px 14px;
    }

    .pos-checkout-form {
        margin-top: 18px;
        display: grid;
        gap: 12px;
    }

    .pos-form-label {
        font-size: 13px;
        font-weight: 700;
        color: #6c625d;
        margin-bottom: 6px;
        display: block;
    }

    .pos-radio-group {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .pos-radio-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid rgba(36, 23, 18, .08);
        border-radius: 999px;
        background: #fff;
    }

    .pos-guest-box {
        display: grid;
        gap: 12px;
        padding: 14px;
        border: 1px dashed rgba(36, 23, 18, .10);
        border-radius: 16px;
        background: #fbf7f1;
    }

    @media (max-width: 1180px) {
        .pos-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 780px) {
        .pos-toolbar {
            grid-template-columns: 1fr;
        }

        .pos-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pos-actions {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 560px) {
        .pos-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="pos-page">
    <div class="pos-topbar">
        <div></div>
        <div class="pos-badge">
            <i class="fas fa-cash-register"></i>
            <span>Haneul POS Counter</span>
        </div>
    </div>

    <div class="pos-layout">
        <div class="pos-left">
            <div class="pos-card">
                <div class="pos-card-head">
                    <h2>Tìm món & chọn nhanh</h2>
                </div>

                <div class="pos-card-body">
                    <div class="pos-toolbar">
                        <input type="text" class="pos-input" placeholder="Tìm theo tên món, combo, mã sản phẩm...">
                        <select class="pos-select">
                            <option value="">Tất cả danh mục</option>
                            <?php foreach ($categoriesData as $category): ?>
                                <option value="<?= (int)($category['id_danh_muc'] ?? 0) ?>">
                                    <?= h($category['ten_danh_muc'] ?? 'Danh mục') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if (!empty($categoriesData)): ?>
                        <div class="pos-categories">
                            <a href="#" class="pos-category-chip is-active">Tất cả</a>
                            <?php foreach ($categoriesData as $category): ?>
                                <a href="#" class="pos-category-chip"><?= h($category['ten_danh_muc'] ?? 'Danh mục') ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pos-card">
                <div class="pos-card-head">
                    <h2>Danh sách sản phẩm</h2>
                </div>

                <div class="pos-card-body">
                    <?php if (!empty($productsData) || !empty($combosData)): ?>
                        <div class="pos-grid">
                            <?php foreach ($productsData as $product): ?>
                                <?php
                                $name = $product['ten_san_pham'] ?? 'Sản phẩm';
                                $image = $product['hinh_anh_chinh'] ?? $product['hinh_anh'] ?? 'assets/images/placeholder.jpg';
                                $categoryName = $product['ten_danh_muc'] ?? 'Danh mục';
                                $price = (float)($product['gia_ban'] ?? 0);
                                $stock = (int)($product['ton_kho'] ?? 0);
                                $id = (int)($product['id_san_pham'] ?? 0);
                                ?>
                                <div class="pos-product">
                                    <div class="pos-product-image">
                                        <img src="<?= h($image) ?>" alt="<?= h($name) ?>">
                                    </div>

                                    <div class="pos-product-body">
                                        <div class="pos-product-category"><?= h($categoryName) ?></div>
                                        <div class="pos-product-title"><?= h($name) ?></div>
                                        <div class="pos-product-price"><?= number_format($price, 0, ',', '.') ?>đ</div>
                                        <div class="pos-product-stock">Tồn kho: <?= $stock ?> sản phẩm</div>

                                        <div class="pos-product-action">
                                            <a href="index.php?page=admin_pos_add&id=<?= $id ?>&type=product" class="pos-add-btn">
                                                <i class="fas fa-plus"></i>
                                                <span>Thêm vào đơn</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <?php foreach ($combosData as $combo): ?>
                                <?php
                                $name = $combo['ten_combo'] ?? 'Combo';
                                $image = $combo['hinh_anh'] ?? 'assets/images/placeholder.jpg';
                                $price = (float)($combo['gia_combo'] ?? $combo['gia_ban'] ?? 0);
                                $id = (int)($combo['id_combo'] ?? 0);
                                ?>
                                <div class="pos-product">
                                    <div class="pos-product-image">
                                        <img src="<?= h($image) ?>" alt="<?= h($name) ?>">
                                    </div>

                                    <div class="pos-product-body">
                                        <div class="pos-product-category">COMBO</div>
                                        <div class="pos-product-title"><?= h($name) ?></div>
                                        <div class="pos-product-price"><?= number_format($price, 0, ',', '.') ?>đ</div>
                                        <div class="pos-product-stock">Bán theo gói tại quầy</div>

                                        <div class="pos-product-action">
                                            <a href="index.php?page=admin_pos_add&id=<?= $id ?>&type=combo" class="pos-add-btn">
                                                <i class="fas fa-plus"></i>
                                                <span>Thêm vào đơn</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="pos-empty">
                            <i class="fas fa-burger"></i>
                            <h3>Chưa có sản phẩm nào</h3>
                            <p>Hãy thêm sản phẩm để sử dụng POS tại quầy.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="pos-right">
            <div class="pos-card">
                <div class="pos-card-head">
                    <h2>Giỏ hàng tại quầy</h2>
                </div>

                <div class="pos-card-body">
                    <?php if (!empty($cartItems)): ?>
                        <div class="pos-cart-list">
                            <?php foreach ($cartItems as $cartKey => $item): ?>
                                <?php
                                $name = $item['name'] ?? $item['ten_san_pham'] ?? $item['ten_combo'] ?? 'Sản phẩm';
                                $image = $item['image'] ?? $item['hinh_anh'] ?? $item['hinh_anh_chinh'] ?? 'assets/images/placeholder.jpg';
                                $qty = (int)($item['qty'] ?? $item['so_luong'] ?? $item['quantity'] ?? 1);
                                $price = (float)($item['price'] ?? $item['gia_ban'] ?? $item['don_gia'] ?? 0);
                                $lineTotal = $qty * $price;
                                ?>
                                <div class="pos-cart-item">
                                    <div class="pos-cart-thumb">
                                        <img src="<?= h($image) ?>" alt="<?= h($name) ?>">
                                    </div>

                                    <div class="pos-cart-info">
                                        <div class="pos-cart-title"><?= h($name) ?></div>
                                        <div class="pos-cart-meta">Đơn giá: <?= number_format($price, 0, ',', '.') ?>đ</div>
                                    </div>

                                    <div class="pos-cart-right">
                                        <div class="pos-cart-price"><?= number_format($lineTotal, 0, ',', '.') ?>đ</div>

                                        <div class="pos-qty">
                                            <a href="index.php?page=admin_pos_decrease&key=<?= urlencode($cartKey) ?>">-</a>
                                            <span><?= $qty ?></span>
                                            <a href="index.php?page=admin_pos_increase&key=<?= urlencode($cartKey) ?>">+</a>
                                        </div>

                                        <div style="margin-top:8px;">
                                            <a href="index.php?page=admin_pos_remove&key=<?= urlencode($cartKey) ?>" style="font-size:12px;color:#d04d3f;text-decoration:none;font-weight:700;">
                                                Xóa
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="pos-summary" style="margin-top:20px;">
                            <div class="pos-summary-row">
                                <span>Tạm tính</span>
                                <strong><?= number_format($cartSubtotal, 0, ',', '.') ?>đ</strong>
                            </div>
                            <div class="pos-summary-row">
                                <span>Giảm giá</span>
                                <strong>0đ</strong>
                            </div>
                            <div class="pos-summary-row">
                                <span>Phí dịch vụ</span>
                                <strong>0đ</strong>
                            </div>
                            <div class="pos-summary-row is-final">
                                <span>Tổng thanh toán</span>
                                <strong><?= number_format($cartSubtotal, 0, ',', '.') ?>đ</strong>
                            </div>
                        </div>

                        <form action="index.php?page=admin_pos_checkout" method="POST" class="pos-checkout-form">
                            <div>
                                <label class="pos-form-label">Loại khách</label>
                                <div class="pos-radio-group">
                                    <label class="pos-radio-item">
                                        <input type="radio" name="customer_mode" value="guest" checked>
                                        <span>Khách vãng lai</span>
                                    </label>
                                    <label class="pos-radio-item">
                                        <input type="radio" name="customer_mode" value="member">
                                        <span>Khách thành viên</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="pos-form-label">Chọn khách thành viên</label>
                                <select name="id_khach_hang" class="pos-select">
                                    <option value="0">-- Không chọn / dùng khách vãng lai --</option>
                                    <?php foreach ($customersData as $customer): ?>
                                        <option value="<?= (int)($customer['id_khach_hang'] ?? 0) ?>">
                                            <?= h(($customer['ho_ten'] ?? 'Khách hàng') . ' - ' . ($customer['so_dien_thoai'] ?? '')) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="pos-guest-box">
                                <div>
                                    <label class="pos-form-label">Tên khách vãng lai</label>
                                    <input type="text" name="guest_name" class="pos-input" placeholder="Ví dụ: Khách lẻ tại quầy">
                                </div>

                                <div>
                                    <label class="pos-form-label">Số điện thoại</label>
                                    <input type="text" name="guest_phone" class="pos-input" placeholder="Không bắt buộc">
                                </div>

                                <div>
                                    <label class="pos-form-label">Email</label>
                                    <input type="text" name="guest_email" class="pos-input" placeholder="Không bắt buộc">
                                </div>
                            </div>

                            <div class="pos-actions">
                                <a href="index.php?page=admin_pos_clear" class="pos-btn-secondary">
                                    <i class="fas fa-trash"></i>
                                    <span>Xóa giỏ hàng</span>
                                </a>

                                <button type="submit" class="pos-btn-primary">
                                    <i class="fas fa-credit-card"></i>
                                    <span>Thanh toán</span>
                                </button>
                            </div>
                        </form>

                        <div class="pos-note">
                            Nếu chọn khách thành viên, hệ thống lấy thông tin từ tài khoản khách hàng. Nếu không chọn, đơn sẽ tạo cho khách vãng lai.
                        </div>
                    <?php else: ?>
                        <div class="pos-empty">
                            <i class="fas fa-shopping-basket"></i>
                            <h3>Giỏ hàng đang trống</h3>
                            <p>Chọn món ở cột bên trái để bắt đầu tạo đơn hàng tại quầy.</p>
                        </div>

                        <div class="pos-note">
                            Bạn có thể thêm sản phẩm hoặc combo vào giỏ để tạo đơn trực tiếp tại quầy.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pos-card">
                <div class="pos-card-head">
                    <h2>Thông tin nhanh</h2>
                </div>

                <div class="pos-card-body">
                    <div class="pos-summary">
                        <div class="pos-summary-row">
                            <span>Số danh mục</span>
                            <strong><?= count($categoriesData) ?></strong>
                        </div>
                        <div class="pos-summary-row">
                            <span>Số sản phẩm</span>
                            <strong><?= count($productsData) + count($combosData) ?></strong>
                        </div>
                        <div class="pos-summary-row">
                            <span>Món trong giỏ</span>
                            <strong><?= count($cartItems) ?></strong>
                        </div>
                    </div>

                    <div class="pos-note" style="margin-top:18px;">
                        Giao diện POS này dùng cho bán hàng nhanh tại quầy và tạo đơn trực tiếp trong hệ thống.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>