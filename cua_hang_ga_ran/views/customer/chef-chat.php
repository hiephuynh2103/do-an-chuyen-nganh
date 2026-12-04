<?php
$_SESSION['fnb_chat_csrf']??=bin2hex(random_bytes(32));
$_SESSION['fnb_chat_guest']??=bin2hex(random_bytes(32));
?>
<link rel="stylesheet" href="assets/css/fnb-chat.css?v=1">
<div class="hc hc-floating" data-hc="guest" data-csrf="<?= htmlspecialchars($_SESSION['fnb_chat_csrf'],ENT_QUOTES,'UTF-8') ?>">
  <button class="hc-launch" type="button" aria-label="Mở trợ lý đầu bếp" aria-expanded="false" aria-controls="hc-chef-panel">
    <svg width="40" height="40" viewBox="0 0 48 48" aria-hidden="true">
      <path fill="#fff9e8" stroke="#4b2d17" stroke-width="2" d="M13 21v-6c-6-3-3-12 4-11 3-5 10-5 14 0 7-1 10 8 4 11v6z" transform="translate(0 3)"/>
      <rect x="5" y="30" width="38" height="9" rx="4" fill="#4b2d17"/>
      <rect x="9" y="23" width="30" height="21" rx="7" fill="#fff9e8" stroke="#4b2d17" stroke-width="2"/>
      <circle cx="18" cy="32" r="2.5" fill="#4b2d17"/><circle cx="30" cy="32" r="2.5" fill="#4b2d17"/>
      <path d="M20 37q4 5 8 0" stroke="#4b2d17" fill="none" stroke-width="2" stroke-linecap="round"/>
    </svg>
  </button>
  <section id="hc-chef-panel" class="hc-panel" aria-label="Trợ lý Haneul Chicken" hidden>
    <header><div><strong>Bếp trưởng Haneul</strong><small data-status>Trợ lý AI</small></div><button type="button" data-close-panel aria-label="Đóng cửa sổ chat">×</button></header>
    <div class="hc-messages" data-messages role="log" aria-live="polite" tabindex="0"></div>
    <div class="hc-quick">
      <button type="button" data-ask="Gợi ý món cho tôi nhé. Hãy hỏi về khẩu vị, số người và ngân sách nếu cần.">Gợi ý món</button>
      <button type="button" data-ask="Tóm tắt tin mới và các bài đăng khuyến mãi gần đây, kèm nguồn.">Xem ưu đãi</button>
      <button type="button" data-handoff>Gặp nhân viên</button>
    </div>
    <p class="hc-note">Tin chat với AI được gửi đến Gemini; nhân viên có thể xem khi tiếp nhận. Đừng gửi mật khẩu hoặc thông tin thanh toán.</p>
    <form data-form class="hc-form"><input data-input aria-label="Tin nhắn" placeholder="Nhập câu hỏi…" maxlength="900" required><button>Gửi</button></form>
    <p data-error class="hc-error" role="status"></p>
  </section>
</div>
<script defer src="assets/js/fnb-chat.js?v=1"></script>
