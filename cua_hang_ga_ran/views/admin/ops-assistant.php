<link rel="stylesheet" href="assets/css/fnb-ops.css?v=1">
<section class="fo" id="fnb-ops" data-csrf="<?= htmlspecialchars($_SESSION['fnb_ops_csrf'], ENT_QUOTES, 'UTF-8') ?>">
    <header>
        <p class="fo-tag">HANEUL · VẬN HÀNH CỬA HÀNG</p>
        <h1>Trợ lý vận hành</h1>
        <p>Tra cứu số tồn ghi nhận trong MySQL, nhập hàng, kiểm kê và điều chỉnh trạng thái bán.</p>
    </header>
    <section class="fo-card">
        <h2>Hỏi trợ lý kho</h2>
        <p>Chat bot sẽ hổ trợ bạn tra cứu thông tin tồn kho và thực hiện các thao tác liên quan.</p>
        <form id="fo-chat">
            <label for="fo-question">Yêu cầu của bạn</label>
            <div class="fo-line"><input id="fo-question" required maxlength="600" placeholder="Ví dụ: Món nào sắp hết?"><button>Gửi yêu cầu</button></div>
        </form>
    </section>
    <p id="fo-message" role="status" aria-live="polite"></p>
    <section class="fo-card" id="fo-draft" hidden>
        <h2>Xem trước thao tác</h2>
        <p id="fo-preview"></p>
        <div class="fo-line"><button type="button" id="fo-confirm">Xác nhận cập nhật</button><button type="button" class="fo-secondary" id="fo-cancel">Hủy xem trước</button></div>
    </section>
    <section class="fo-card" id="fo-manual-card" hidden>
        <h2>Thao tác thủ công</h2>
        <p id="fo-selected"></p>
        <form id="fo-manual">
            <div class="fo-line">
                <label>Thao tác<select id="fo-kind">
                        <option value="receive">Nhập thêm</option>
                        <option value="adjust">Đặt tồn sau kiểm kê</option>
                        <option value="pause">Tạm ngừng bán</option>
                        <option value="resume">Mở bán</option>
                    </select></label>
                <label id="fo-qty-label">Số lượng<input id="fo-qty" inputmode="numeric" maxlength="7"></label>
                <label>Lý do<input id="fo-reason" required minlength="2" maxlength="240"></label>
                <button>Xem trước</button>
            </div>
        </form>
    </section>
    <section class="fo-card">
        <h2>Sản phẩm và tồn ghi nhận</h2>
        <form id="fo-search">
            <div class="fo-line">
                <label>Tên hoặc mã hàng<input id="fo-term" maxlength="200"></label>
                <label>Bộ lọc<select id="fo-mode">
                        <option value="find">Tất cả</option>
                        <option value="available">Đang bán, có tồn</option>
                        <option value="low">Đang bán, tồn dưới hoặc bằng ngưỡng</option>
                        <option value="empty">Hết tồn</option>
                        <option value="paused">Tạm ngừng bán</option>
                    </select></label>
                <button>Tìm</button>
            </div>
        </form>
        <div class="fo-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đơn vị</th>
                        <th>Tồn</th>
                        <th>Ngưỡng</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody id="fo-products"></tbody>
            </table>
        </div>
    </section>
    <section class="fo-card" id="fo-history-card">
        <div class="fo-line">
            <h2>Lịch sử thao tác của module</h2><button type="button" class="fo-secondary" id="fo-history-load">Xem lịch sử</button>
        </div>
        <div class="fo-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Mã phiếu</th>
                        <th>Thời gian</th>
                        <th>Mặt hàng</th>
                        <th>Thay đổi</th>
                        <th>Lý do</th>
                        <th>Người ghi</th>
                    </tr>
                </thead>
                <tbody id="fo-history"></tbody>
            </table>
        </div>
    </section>
</section>
<script src="assets/js/fnb-ops.js?v=1" defer></script>