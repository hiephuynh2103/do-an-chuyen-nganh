<?php
if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$combosData = $combos ?? [];
$totalCombos = is_array($combosData) ? count($combosData) : 0;
$activeCombos = 0;
$hiddenCombos = 0;
$hotCombos = 0;

foreach ($combosData as $combo) {
    $status = (int)($combo['trang_thai'] ?? 1);
    $hot = (int)($combo['la_combo_hot'] ?? $combo['noi_bat'] ?? 0);

    if ($status === 1) {
        $activeCombos++;
    } else {
        $hiddenCombos++;
    }

    if ($hot === 1) {
        $hotCombos++;
    }
}

if (!function_exists('comboStatusBadge')) {
    function comboStatusBadge($status)
    {
        if ((int)$status === 1) {
            return '<span class="hn-badge hn-badge-success">Đang hiển thị</span>';
        }
        return '<span class="hn-badge hn-badge-muted">Đang ẩn</span>';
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

    .hn-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .hn-card {
        background: #fff;
        border: 1px solid rgba(36, 23, 18, .06);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 14px 28px rgba(36, 23, 18, .05);
        transition: .2s ease;
    }

    .hn-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 30px rgba(36, 23, 18, .08);
    }

    .hn-card-image {
        position: relative;
        height: 220px;
        background: #f3ede3;
    }

    .hn-card-image img {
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

    .hn-card-title {
        margin: 0 0 10px;
        font-family: 'Inter', sans-serif;
        font-size: 18px;
        line-height: 1.35;
        font-weight: 700;
        color: #241712;
    }

    .hn-card-desc {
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

    @media (max-width:1100px) {
        .hn-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width:700px) {
        .hn-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="hn-page">
    <div class="hn-topbar">
        <div>
        </div>

        <a href="index.php?page=admin_combos_form" class="hn-btn-primary">
            <i class="fas fa-plus"></i>
            <span>Thêm combo</span>
        </a>
    </div>

    <div class="hn-stats">
        <div class="hn-stat-card">
            <div class="hn-stat-label">Tổng combo</div>
            <div class="hn-stat-value"><?= $totalCombos ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đang hiển thị</div>
            <div class="hn-stat-value"><?= $activeCombos ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Đang ẩn</div>
            <div class="hn-stat-value"><?= $hiddenCombos ?></div>
        </div>
        <div class="hn-stat-card">
            <div class="hn-stat-label">Combo nổi bật</div>
            <div class="hn-stat-value"><?= $hotCombos ?></div>
        </div>
    </div>

    <?php if (!empty($combosData)): ?>
        <div class="hn-grid">
            <?php foreach ($combosData as $combo): ?>
                <?php
                $id = (int)($combo['id_combo'] ?? $combo['id'] ?? 0);
                $name = $combo['ten_combo'] ?? 'Combo';
                $desc = $combo['mo_ta'] ?? 'Chưa có mô tả cho combo này.';
                $price = (float)($combo['gia_combo'] ?? $combo['gia_ban'] ?? 0);
                $oldPrice = (float)($combo['gia_goc'] ?? 0);
                $image = $combo['hinh_anh'] ?? 'assets/images/placeholder.jpg';
                $status = $combo['trang_thai'] ?? 1;
                $hot = (int)($combo['la_combo_hot'] ?? $combo['noi_bat'] ?? 0);
                ?>
                <div class="hn-card">
                    <div class="hn-card-image">
                        <img src="<?= h($image) ?>" alt="<?= h($name) ?>">
                        <?php if ($hot === 1): ?>
                            <span class="hn-chip">Hot Combo</span>
                        <?php endif; ?>
                    </div>

                    <div class="hn-card-body">
                        <h3 class="hn-card-title"><?= h($name) ?></h3>

                        <div class="hn-card-desc"><?= h($desc) ?></div>

                        <div class="hn-meta-row">
                            <?= comboStatusBadge($status) ?>
                            <span class="hn-badge hn-badge-soft">ID #<?= $id ?></span>
                        </div>

                        <div class="hn-price-row">
                            <div class="hn-sale-price"><?= number_format($price, 0, ',', '.') ?>đ</div>
                            <?php if ($oldPrice > $price): ?>
                                <div class="hn-base-price"><?= number_format($oldPrice, 0, ',', '.') ?>đ</div>
                            <?php endif; ?>
                        </div>

                        <div class="hn-actions">
                            <a class="hn-action-btn hn-action-edit" href="index.php?page=admin_combos_form&id=<?= $id ?>">
                                <i class="fas fa-pen"></i>
                                <span>Sửa</span>
                            </a>

                            <a class="hn-action-btn hn-action-delete"
                                href="index.php?page=admin_combos_delete&id=<?= $id ?>"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa combo này?');">
                                <i class="fas fa-trash"></i>
                                <span>Xóa</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="hn-empty">
            <i class="fas fa-box-open"></i>
            <h3>Chưa có combo nào</h3>
            <p>Hãy tạo combo đầu tiên để triển khai bán theo nhóm hoặc chương trình ưu đãi.</p>
        </div>
    <?php endif; ?>
</div>