<?php if (($_SESSION['is_admin'] ?? false) !== true) { http_response_code(403); exit; } ?>
<link rel="stylesheet" href="assets/css/pipeline-monitor.css">
<div id="pipeline-monitor" class="pm">
    <div class="pm-heading">
        <div><span class="pm-eyebrow">HANEUL · DATA OPERATIONS</span><h2>Giám sát dữ liệu</h2><p>Theo dõi các lượt xử lý từ hệ thống bán hàng đến kho dữ liệu.</p></div>
        <div class="pm-actions"><label><input id="pm-auto" type="checkbox" checked> Tự cập nhật 5 giây</label><button type="button" id="pm-refresh" class="btn">Làm mới</button></div>
    </div>
    <div id="pm-error" class="pm-alert" role="alert" hidden></div>
    <div class="pm-live"><span id="pm-dot" class="pm-dot"></span><strong id="pm-health">Đang đọc trạng thái…</strong><span id="pm-health-note"></span><span id="pm-updated">Chưa tải dữ liệu</span></div>
    <section class="pm-cards">
        <article><span>Lượt gần nhất</span><strong id="pm-status">—</strong><small id="pm-last-time">Chưa có dữ liệu</small></article>
        <article><span>Đơn trong kho</span><strong id="pm-orders">—</strong><small id="pm-order-split">Thật / mô phỏng</small></article>
        <article><span>Đơn đọc ở lượt gần nhất</span><strong id="pm-read">—</strong><small id="pm-read-note">Có thể gồm đơn đọc lại</small></article>
        <article><span>Thời lượng lượt gần nhất</span><strong id="pm-duration">—</strong><small id="pm-duration-note">Thời gian toàn lượt</small></article>
    </section>
    <section class="pm-panel">
        <div class="pm-section"><h3>Luồng xử lý</h3><span>Quy trình thiết kế · số đếm từ dữ liệu đã ghi</span></div>
        <div class="pm-flow">
            <div><b>01</b><strong>MySQL</strong><span>Đọc đơn theo thời gian cập nhật</span></div>
            <div><b>02</b><strong>Raw</strong><span id="pm-raw">Snapshot của lượt gần nhất: —</span></div>
            <div><b>03</b><strong>Kiểm tra</strong><span>Tiền, số lượng và tham chiếu</span></div>
            <div><b>04</b><strong>Kho dữ liệu</strong><span>Upsert đơn, đồng bộ dòng món</span></div>
            <div><b>05</b><strong>Checkpoint</strong><span>Chỉ tiến khi đối soát thành công</span></div>
        </div>
        <p class="pm-caption">Đây là sơ đồ giải thích quy trình, không phải tiến trình trực tiếp của từng bước. Pipeline hiện ghi log theo lượt xử lý.</p>
        <div class="pm-meta"><div><span>Checkpoint nguồn</span><strong id="pm-watermark">—</strong></div><div><span>Nguồn đã gắn với kho</span><strong id="pm-source">—</strong></div><div><span>Lượt trong 24 giờ</span><strong id="pm-day">—</strong></div></div>
    </section>
    <section class="pm-panel">
        <div class="pm-section"><h3>Lịch sử xử lý</h3><span>20 lượt gần nhất</span></div>
        <p class="pm-caption">Số đơn đọc không đồng nghĩa số đơn mới. Cửa sổ chồng lấn có thể đọc lại dữ liệu để tránh bỏ sót.</p>
        <div class="pm-table-wrap"><table><thead><tr><th>Bắt đầu (giờ VN)</th><th>Batch</th><th>Trạng thái</th><th>Đơn đọc</th><th>Thời lượng</th><th>Ghi chú lỗi</th></tr></thead><tbody id="pm-runs"><tr><td colspan="6">Đang tải…</td></tr></tbody></table></div>
    </section>
    <div class="pm-two">
        <section class="pm-panel"><div class="pm-section"><h3>Đơn cập nhật gần đây trong kho</h3><span>10 đơn</span></div><div class="pm-table-wrap"><table><thead><tr><th>ID nguồn</th><th>Kênh</th><th>Trạng thái</th><th>Loại</th><th>Cập nhật nguồn</th></tr></thead><tbody id="pm-recent"></tbody></table></div></section>
        <section class="pm-panel"><div class="pm-section"><h3>Lịch sử lỗi chất lượng</h3><span>20 lỗi gần nhất</span></div><p class="pm-caption">Lỗi cũ có thể đã được sửa ở lượt sau; đây không phải danh sách lỗi đang tồn tại.</p><div class="pm-table-wrap"><table><thead><tr><th>Thời điểm</th><th>Đơn</th><th>Mã lỗi</th><th>Chi tiết</th></tr></thead><tbody id="pm-issues"></tbody></table></div></section>
    </div>
    <p class="pm-footer">Màn hình chỉ đọc trạng thái. Để xử lý tự động, giữ lệnh <code>warehouse.py watch --interval 15</code> chạy trong Terminal. Làm mới trang không khởi chạy pipeline.</p>
</div>
<script src="assets/js/pipeline-monitor.js" defer></script>
