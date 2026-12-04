<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

require_once 'models/Review.php';

$orderData = $order ?? [];
$orderItems = $items ?? [];
$reviewModel = new Review($pdo);

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);

$orderStatus = $orderData['trang_thai'] ?? '';
$canReviewOrder = ($orderStatus === 'hoan_thanh');

$statusClass = 'soft';
$statusLabel = ucfirst((string)$orderStatus);

if ($orderStatus === 'cho_xac_nhan') {
    $statusClass = 'warning';
    $statusLabel = 'Chờ xác nhận';
} elseif ($orderStatus === 'dang_chuan_bi' || $orderStatus === 'dang_xu_ly') {
    $statusClass = 'info';
    $statusLabel = 'Đang chuẩn bị';
} elseif ($orderStatus === 'dang_giao') {
    $statusClass = 'soft';
    $statusLabel = 'Đang giao';
} elseif ($orderStatus === 'hoan_thanh') {
    $statusClass = 'success';
    $statusLabel = 'Hoàn thành';
} elseif ($orderStatus === 'da_huy') {
    $statusClass = 'danger';
    $statusLabel = 'Đã hủy';
}
?>

<section class="profile-page">
    <div class="profile-container">
        <div class="profile-page-head">
            <p class="profile-page-kicker">HANEUL ORDER</p>
            <h1>Chi tiết đơn hàng</h1>
            <p>Kiểm tra thông tin đơn và gửi đánh giá cho các món sau khi đơn hàng hoàn thành.</p>
        </div>

        <div class="profile-main" style="max-width: 980px; margin: 0 auto;">
            <?php if ($success): ?>
                <div class="profile-alert profile-alert-success"><?= h($success) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="profile-alert profile-alert-error"><?= h($error) ?></div>
            <?php endif; ?>

            <div class="profile-card">
                <div class="profile-card-head" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                    <h2>Đơn hàng <?= h($orderData['ma_don_hang'] ?? '—') ?></h2>
                    <span class="profile-badge <?= h($statusClass) ?>"><?= h($statusLabel) ?></span>
                </div>

                <div class="profile-card-body">
                    <div class="profile-form-grid">
                        <div class="profile-field">
                            <label>Ngày đặt</label>
                            <input type="text" value="<?= h($orderData['ngay_dat_hang'] ?? '—') ?>" disabled>
                        </div>

                        <div class="profile-field">
                            <label>Phương thức thanh toán</label>
                            <input type="text" value="<?= h($orderData['phuong_thuc_thanh_toan'] ?? 'COD') ?>" disabled>
                        </div>

                        <div class="profile-field profile-field-full">
                            <label>Địa chỉ giao hàng</label>
                            <input type="text" value="<?= h($orderData['dia_chi_giao_hang'] ?? '—') ?>" disabled>
                        </div>

                        <div class="profile-field profile-field-full">
                            <label>Ghi chú</label>
                            <input type="text" value="<?= h($orderData['ghi_chu'] ?? 'Không có ghi chú') ?>" disabled>
                        </div>
                    </div>

                    <div style="margin-top: 10px; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
                        <a href="index.php?page=profile#order-history" class="profile-order-link">
                            <i class="fas fa-arrow-left"></i>
                            <span>Quay lại lịch sử đơn</span>
                        </a>

                        <div class="profile-order-total" style="margin:0;">
                            Tổng thanh toán: <?= number_format((float)($orderData['thanh_tien'] ?? 0), 0, ',', '.') ?>đ
                        </div>
                    </div>
                </div>
            </div>

            <div class="profile-card">
                <div class="profile-card-head">
                    <h2>Sản phẩm trong đơn</h2>
                </div>

                <div class="profile-card-body">
                    <?php if (!empty($orderItems)): ?>
                        <div class="profile-orders">
                            <?php foreach ($orderItems as $item): ?>
                                <?php
                                $productId = (int)($item['id_san_pham'] ?? 0);
                                $comboId = (int)($item['id_combo'] ?? 0);
                                $itemName = $item['ten_hien_thi'] ?? $item['ten_san_pham'] ?? $item['ten_combo'] ?? 'Sản phẩm';
                                $itemImage = $item['hinh_anh_hien_thi'] ?? $item['hinh_anh'] ?? 'assets/images/placeholder.jpg';
                                $qty = (int)($item['so_luong'] ?? 1);
                                $price = (float)($item['don_gia'] ?? 0);
                                $lineTotal = (float)($item['thanh_tien'] ?? ($qty * $price));
                                $reviewed = $reviewModel->checkReviewed((int)($orderData['id_don_hang'] ?? 0), $productId ?: null, $comboId ?: null);
                                ?>
                                <div class="profile-order" style="grid-template-columns: 90px 1fr; align-items:start;">
                                    <div style="width:90px;height:90px;border-radius:6px;overflow:hidden;background:#f3ede4;">
                                        <img src="<?= h($itemImage) ?>" alt="<?= h($itemName) ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
                                    </div>

                                    <div>
                                        <strong><?= h($itemName) ?></strong>
                                        <div class="profile-order-meta">
                                            Số lượng: <?= $qty ?><br>
                                            Đơn giá: <?= number_format($price, 0, ',', '.') ?>đ<br>
                                            Thành tiền: <?= number_format($lineTotal, 0, ',', '.') ?>đ
                                        </div>

                                        <?php if ($canReviewOrder): ?>
                                            <?php if ($reviewed): ?>
                                                <div style="margin-top:12px;">
                                                    <span class="profile-badge success">Đã đánh giá</span>
                                                </div>
                                            <?php else: ?>
                                                <form action="index.php?page=submit_review" method="POST" style="margin-top:16px; padding:16px; border:1px solid rgba(36,23,18,.08); background:#fbf7f1; border-radius:6px;">
                                                    <input type="hidden" name="id_don_hang" value="<?= (int)($orderData['id_don_hang'] ?? 0) ?>">
                                                    <input type="hidden" name="id_san_pham" value="<?= $productId ?>">
                                                    <input type="hidden" name="id_combo" value="<?= $comboId ?>">

                                                    <div class="profile-field" style="margin-bottom:12px;">
                                                        <label>Đánh giá số sao</label>
                                                        <select name="so_sao" required>
                                                            <option value="">-- Chọn số sao --</option>
                                                            <option value="5">5 sao</option>
                                                            <option value="4">4 sao</option>
                                                            <option value="3">3 sao</option>
                                                            <option value="2">2 sao</option>
                                                            <option value="1">1 sao</option>
                                                        </select>
                                                    </div>

                                                    <div class="profile-field" style="margin-bottom:12px;">
                                                        <label>Nhận xét</label>
                                                        <textarea name="noi_dung" rows="4" placeholder="Chia sẻ cảm nhận của bạn về món ăn..." required style="width:100%;border:1px solid #d7d5cf;background:#fff;border-radius:4px;padding:14px 15px;font:inherit;color:#2a1f19;resize:vertical;"></textarea>
                                                    </div>

                                                    <button type="submit" class="profile-btn">Gửi đánh giá</button>
                                                </form>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div style="margin-top:12px;">
                                                <span class="profile-badge soft">Chỉ đánh giá sau khi đơn hoàn thành</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="profile-empty">Không có sản phẩm nào trong đơn hàng này.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>