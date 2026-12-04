<?php $_SESSION['fnb_chat_csrf']??=bin2hex(random_bytes(32)); ?>
<link rel="stylesheet" href="assets/css/fnb-chat.css?v=1">
<section class="hc hc-admin" data-hc="admin" data-csrf="<?= htmlspecialchars($_SESSION['fnb_chat_csrf'],ENT_QUOTES,'UTF-8') ?>">
  <h1>Hỗ trợ khách hàng</h1>
  <p>Bật Online và giữ trang này mở để nhận cuộc trò chuyện từ website.</p>
  <div class="hc-quick"><button type="button" data-online>Bật Online</button><button type="button" data-offline>Chuyển Offline</button><strong data-status>Đang kiểm tra…</strong></div>
  <p data-error class="hc-error" role="status"></p>
  <div class="hc-grid">
    <section><h2>Hộp thư</h2><div data-queue></div></section>
    <section><h2 data-thread>Chọn một cuộc trò chuyện</h2>
      <div class="hc-messages" data-messages role="log" aria-live="polite" tabindex="0"></div>
      <form class="hc-form" data-form hidden><input data-input aria-label="Tin nhắn trả lời" placeholder="Trả lời khách…" maxlength="1200" required><button>Gửi</button></form>
      <button type="button" data-end hidden>Kết thúc hỗ trợ</button>
    </section>
  </div>
</section>
<script defer src="assets/js/fnb-chat.js?v=1"></script>
