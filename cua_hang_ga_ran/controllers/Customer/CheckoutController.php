<?php
require_once 'models/Order.php';
require_once 'models/Product.php';
require_once 'models/Voucher.php';
require_once 'models/Customer.php';

class CheckoutController
{
    private $pdo;

    // --- CẤU HÌNH MOMO TEST (Mặc định cho Dev) ---
    private $momo_endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
    private $partnerCode = "MOMO";
    private $accessKey = "F8BBA842ECF85";
    private $secretKey = "K951B6PE1waDMi640xX08PD3vg6EkVlz";

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    private function getCartTotal()
    {
        $total = 0;
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                // Sửa đoạn này để lấy đúng số lượng
                $qty = $item['quantity'] ?? $item['qty'] ?? 1;
                $total += $item['price'] * $qty;
            }
        }
        return $total;
    }

    // [GET] Hiển thị trang thanh toán
    public function index()
    {
        if (empty($_SESSION['cart'])) {
            header('Location: index.php?page=cart_view');
            exit;
        }

        global $data;
        $data['cart_total'] = $this->getCartTotal();

        $discount = 0;
        if (isset($_SESSION['voucher'])) {
            $discount = $_SESSION['voucher']['discount_amount'];
        }

        $data['discount'] = $discount;
        $data['shipping_fee'] = 30000;
        $data['final_total'] = ($data['cart_total'] + $data['shipping_fee']) - $discount;
        if ($data['final_total'] < 0) {
            $data['final_total'] = 0;
        }

        $data['customer_info'] = null;

        if (!empty($_SESSION['customer_id']) && is_numeric($_SESSION['customer_id'])) {
            $customerModel = new Customer($this->pdo);
            $customer = $customerModel->getById((int)$_SESSION['customer_id']);

            if ($customer) {
                $data['customer_info'] = $customer;
            }
        }

        return 'views/customer/checkout.php';
    }
    // [POST] Xử lý Áp dụng Voucher 
    public function applyVoucher()
    {
        // 1. Lấy mã từ form
        $code = $_POST['voucher_code'] ?? '';

        // Lấy tổng tiền giỏ hàng để kiểm tra điều kiện
        $cartTotal = $this->getCartTotal();

        // 2. Tìm voucher trong Database
        $voucherModel = new Voucher($this->pdo);
        $voucher = $voucherModel->findOneBy('ma_voucher', $code);

        // 3. Bắt đầu kiểm tra các điều kiện
        if (!$voucher) {
            $_SESSION['error'] = 'Mã giảm giá không tồn tại!';
        } else {
            $now = date('Y-m-d H:i:s'); // Thời gian hiện tại

            // Kiểm tra A: Trạng thái (Có đang bật không?)
            if ($voucher['trang_thai'] == 0) {
                $_SESSION['error'] = 'Mã giảm giá này đang bị tạm khóa!';
            }
            // Kiểm tra B: Số lượng (Đã dùng hết chưa?)
            elseif ($voucher['so_luong'] <= $voucher['da_su_dung']) {
                $_SESSION['error'] = 'Mã này đã hết lượt sử dụng!';
            }
            // Kiểm tra C: Ngày hết hạn
            elseif ($voucher['ngay_ket_thuc'] < $now) {
                $_SESSION['error'] = 'Mã này đã hết hạn sử dụng!';
            }
            // Kiểm tra D: Ngày bắt đầu (Chưa đến giờ dùng)
            elseif ($voucher['ngay_bat_dau'] > $now) {
                $_SESSION['error'] = 'Mã này chưa đến thời gian áp dụng!';
            }
            // Kiểm tra E: Đơn tối thiểu (Mua đủ tiền chưa?)
            elseif ($cartTotal < $voucher['don_toi_thieu']) {
                $_SESSION['error'] = 'Đơn hàng phải từ ' . number_format($voucher['don_toi_thieu']) . 'đ mới được dùng mã này!';
            } else {
                // --- 4. TẤT CẢ HỢP LỆ -> TÍNH TIỀN GIẢM ---
                $discountAmount = 0;

                if ($voucher['loai_giam'] == 'so_tien') {
                    // Cách 1: Giảm số tiền cố định (VD: 50k)
                    $discountAmount = $voucher['gia_tri_giam'];
                } else {
                    // Cách 2: Giảm theo phần trăm (VD: 10%)
                    $discountAmount = ($cartTotal * $voucher['gia_tri_giam']) / 100;

                    // Nếu có giới hạn giảm tối đa (VD: Giảm 10% nhưng tối đa 50k)
                    if ($voucher['giam_toi_da'] > 0 && $discountAmount > $voucher['giam_toi_da']) {
                        $discountAmount = $voucher['giam_toi_da'];
                    }
                }

                // 5. Lưu vào Session (Để hiển thị và trừ tiền ở bước thanh toán)
                $_SESSION['voucher'] = [
                    'id' => $voucher['id_voucher'],
                    'code' => $voucher['ma_voucher'],
                    'discount_amount' => $discountAmount
                ];

                $_SESSION['success'] = 'Áp dụng mã giảm giá thành công!';
            }
        }

        // 6. Quay lại trang thanh toán
        header('Location: index.php?page=checkout');
        exit;
    }
    /**
     * XỬ LÝ HỦY VOUCHER (Nếu khách không muốn dùng nữa)
     * Route: index.php?page=checkout_remove_voucher
     */
    public function removeVoucher()
    {
        if (isset($_SESSION['voucher'])) {
            unset($_SESSION['voucher']);
            $_SESSION['success'] = 'Đã hủy mã giảm giá.';
        }
        header('Location: index.php?page=checkout');
        exit;
    }

    // [POST] XỬ LÝ ĐẶT HÀNG (QUAN TRỌNG)
    public function process()
    {
        // 1. Lấy dữ liệu từ Form
        $name = $_POST['ten_nguoi_nhan'];
        $phone = $_POST['so_dien_thoai'];
        $address = $_POST['dia_chi'];
        $note = $_POST['ghi_chu'];
        $payment_method = $_POST['payment_method']; // 'cod' hoặc 'momo'
        $email = $_POST['email'] ?? ''; // Cần thêm input email vào form checkout

        // 2. Tính toán tiền lần cuối
        $total = $this->getCartTotal();
        $ship = 30000;
        $discount = $_SESSION['voucher']['discount_amount'] ?? 0;
        $final_total = ($total + $ship) - $discount;
        if ($final_total < 0) $final_total = 0;

        // 3. Tạo Mã đơn hàng duy nhất
        $orderCode = 'DH' . time();

        // 4. Chuẩn bị dữ liệu Order
        $idKhachHang = null;

        $idKhachHang = null;

        if (!empty($_SESSION['customer_id']) && is_numeric($_SESSION['customer_id'])) {
            $customerModel = new Customer($this->pdo);
            $customer = $customerModel->getById((int) $_SESSION['customer_id']);

            if ($customer) {
                $idKhachHang = (int) $_SESSION['customer_id'];
            }
        }

        $orderData = [
            'ma_don_hang' => $orderCode,
            'ten_nguoi_nhan' => $name,
            'so_dien_thoai' => $phone,
            'dia_chi_giao_hang' => $address,
            'tong_tien' => $total,
            'phi_van_chuyen' => $ship,
            'giam_gia' => $discount,
            'thanh_tien' => $final_total,
            'phuong_thuc_thanh_toan' => $payment_method,
            'ghi_chu' => $note,
            'trang_thai' => 'cho_xac_nhan'
        ];

        if ($idKhachHang !== null) {
            $orderData['id_khach_hang'] = $idKhachHang;
        }
        // --- XỬ LÝ THEO PHƯƠNG THỨC THANH TOÁN ---

        if ($payment_method == 'cod') {
            // === THANH TOÁN TIỀN MẶT ===
            $orderData['trang_thai_thanh_toan'] = 'chua_thanh_toan';
            $this->saveOrderToDB($orderData, $email); // Lưu DB và Gửi mail

            // Xóa giỏ hàng và chuyển hướng
            unset($_SESSION['cart']);
            unset($_SESSION['voucher']);
            $_SESSION['success'] = "Đặt hàng thành công! Mã đơn: $orderCode";
            header("Location: index.php?page=order_success&code=" . $orderCode);
            exit;
        } elseif ($payment_method == 'momo') {
            // === THANH TOÁN MOMO ===
            // Chưa lưu DB vội, chuyển hướng sang Momo trước
            // Lưu tạm thông tin đơn hàng vào Session để khi Momo trả về thì lưu DB sau
            $_SESSION['temp_order'] = $orderData;
            $_SESSION['temp_email'] = $email;

            $this->execMomoPayment($orderCode, $final_total);
        }
    }

    // --- HÀM LƯU ĐƠN HÀNG VÀO CSDL  ---
    private function saveOrderToDB($orderData, $email)
    {
        $orderModel = new Order($this->pdo);

        // 1. Tạo đơn hàng chính
        $orderId = $orderModel->createAndGetId($orderData);

        if ($orderId) {
            // --- CỘNG ĐIỂM TÍCH LŨY ---
            if (isset($_SESSION['customer_id'])) {
                $customerModel = new Customer($this->pdo);
                // Cộng điểm dựa trên TỔNG TIỀN CUỐI CÙNG (đã trừ khuyến mãi)
                $customerModel->addPoints($_SESSION['customer_id'], $orderData['thanh_tien']);
            }
            // 2. Lưu chi tiết đơn hàng 

            foreach ($_SESSION['cart'] as $item) {
                // SỬA LỖI: Lấy số lượng an toàn (qty hoặc quantity)
                $qty = $item['qty'] ?? $item['quantity'] ?? 1;
                $price = $item['price'] ?? 0;

                // Chuẩn bị dữ liệu cơ bản
                $detailData = [
                    'id_don_hang' => $orderId,
                    'ten_san_pham' => $item['name'],
                    'so_luong' => $qty,
                    'don_gia' => $price,
                    'thanh_tien' => $price * $qty,
                    'loai_san_pham' => 'san_pham', // Mặc định
                    // Các trường ID để null trước, điền sau
                    'id_san_pham' => null,
                    'id_combo' => null
                ];

                // Phân loại Sản phẩm hay Combo để điền ID đúng cột
                if (isset($item['type']) && $item['type'] == 'combo') {
                    $detailData['loai_san_pham'] = 'combo';
                    $detailData['id_combo'] = $item['id'];
                } else {
                    $detailData['loai_san_pham'] = 'san_pham';
                    $detailData['id_san_pham'] = $item['id'];
                }

                // Xóa các key có giá trị null để tránh lỗi SQL (nếu BaseModel không tự lọc)
                // Tuy nhiên, với BaseModel chuẩn, ta cứ để null cũng được nếu cột cho phép null.
                // Nhưng để an toàn nhất, ta lọc bỏ các key null:
                $detailData = array_filter($detailData, function ($value) {
                    return !is_null($value);
                });

                // Gọi Model để lưu
                $orderModel->addDetail($detailData);
            }

            // Gửi Email xác nhận
            if (!empty($email)) {
                $this->sendOrderEmail($email, $orderData);
            }
            return true;
        }
        return false;
    }

    // --- HÀM GỬI EMAIL ---
    private function sendOrderEmail($to, $orderData)
    {
        // 1. Nhúng thư viện PHPMailer thủ công
        require_once 'assets/lib/PHPMailer/Exception.php';
        require_once 'assets/lib/PHPMailer/PHPMailer.php';
        require_once 'assets/lib/PHPMailer/SMTP.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);

        try {
            // 2. Cấu hình Server (Dùng Gmail)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'vanphuc23ss@gmail.com'; // <--- EMAIL MAIL
            $mail->Password   = 'ynqq odbn skwk feyi'; // <--- PASS MAIL
            $mail->SMTPSecure = 'tls'; // Hoặc 'ssl'
            $mail->Port       = 587;   // 587 cho tls, 465 cho ssl
            $mail->CharSet    = 'UTF-8';

            // 3. Người gửi & Người nhận
            $mail->setFrom('vanphuc23ss@gmail.com', 'KFA Vietnam');
            $mail->addAddress($to, $orderData['ten_nguoi_nhan']);

            // 4. Nội dung Email
            $mail->isHTML(true);
            $mail->Subject = "Xác nhận đơn hàng #" . $orderData['ma_don_hang'] . " - Haneul Chicken";

            $bodyContent = "
<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; background-color: #fffdf9; color: #241712;'>
    <h2 style='color: #2b1a14; margin-top: 0;'>Cảm ơn bạn đã đặt hàng tại Haneul Chicken!</h2>
    <p>Xin chào <strong>{$orderData['ten_nguoi_nhan']}</strong>,</p>
    <p>Đơn hàng của bạn đã được tiếp nhận và đang được xử lý.</p>
    
    <table style='width: 100%; border-collapse: collapse; margin-top: 20px;'>
        <tr style='background-color: #f8f1e8;'>
            <td style='padding: 10px; border: 1px solid #ddd; color: #6c625d;'>Mã đơn hàng</td>
            <td style='padding: 10px; border: 1px solid #ddd; color: #241712;'><strong>{$orderData['ma_don_hang']}</strong></td>
        </tr>
        <tr>
            <td style='padding: 10px; border: 1px solid #ddd; color: #6c625d;'>Tổng thanh toán</td>
            <td style='padding: 10px; border: 1px solid #ddd; color: #c89a53; font-weight: bold;'>" . number_format($orderData['thanh_tien']) . "đ</td>
        </tr>
        <tr style='background-color: #f8f1e8;'>
            <td style='padding: 10px; border: 1px solid #ddd; color: #6c625d;'>Địa chỉ giao</td>
            <td style='padding: 10px; border: 1px solid #ddd; color: #241712;'>{$orderData['dia_chi_giao_hang']}</td>
        </tr>
        <tr>
            <td style='padding: 10px; border: 1px solid #ddd; color: #6c625d;'>Phương thức thanh toán</td>
            <td style='padding: 10px; border: 1px solid #ddd; color: #241712;'>" . strtoupper($orderData['phuong_thuc_thanh_toan'] ?? 'COD') . "</td>
        </tr>
    </table>
    
    <p style='margin-top: 20px; color: #5f5147;'>Chúng tôi sẽ liên hệ sớm để giao hàng.</p>
    <hr style='border: 0; border-top: 1px solid #ddd;'>
    <p style='font-size: 12px; color: #7b6d63;'>Nếu cần hỗ trợ, vui lòng liên hệ hotline: 1900 9999</p>
</div>
";

            $mail->Body = $bodyContent;

            $mail->Body = $bodyContent;
            $mail->send();
            // echo 'Email đã được gửi';
        } catch (Exception $e) {
            // Ghi log lỗi nếu cần, nhưng không chặn quy trình đặt hàng
            error_log("Lỗi gửi mail: {$mail->ErrorInfo}");
        }
    }

    // --- HÀM GỌI API MOMO (QR CODE) ---
    private function execMomoPayment($orderId, $amount)
    {
        // 1. CẤU HÌNH ĐÍCH ĐẾN (ENDPOINT)
        // đường dẫn API của Momo (Môi trường Test/Sandbox). 
        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";

        // 2. LẤY THÔNG TIN TÀI KHOẢN MOMO (CREDENTIALS)
        // Các thông tin này được cấp bởi Momo khi đăng ký tài khoản doanh nghiệp.
        // $partnerCode: Định danh cửa hàng của bạn.
        // $accessKey: Chìa khóa để truy cập vào hệ thống.
        // $secretKey: Chìa khóa bí mật dùng để mã hóa dữ liệu 
        $partnerCode = $this->partnerCode;
        $accessKey = $this->accessKey;
        $secretKey = $this->secretKey;

        // 3. CHUẨN BỊ THÔNG TIN GIAO DỊCH
        // $orderInfo: Nội dung hiển thị trên màn hình thanh toán của khách.
        $orderInfo = "Thanh toan don hang KFA " . $orderId;

        // $redirectUrl: Sau khi thanh toán xong (thành công hoặc thất bại), 
        // Momo sẽ chuyển hướng trình duyệt người dùng về link này.
        $redirectUrl = "http://localhost/cua_hang_ga_ran1/index.php?page=momo_return";

        // $ipnUrl (Instant Payment Notification): Link này dùng để Momo gọi ngầm về server 
        // của mình để báo kết quả (Server-to-Server). Dùng để cập nhật DB kể cả khi khách tắt trình duyệt.
        // (Lưu ý: Chạy localhost thì Momo không gọi được link này, cần đưa lên host thật).
        $ipnUrl = "http://localhost/cua_hang_ga_ran1/index.php?page=momo_ipn";

        // $requestId: Mã duy nhất cho mỗi lần gửi yêu cầu API. Dùng time() để không bị trùng.
        $requestId = time() . "";

        // $requestType: Loại thanh toán. 'captureWallet' nghĩa là thanh toán qua ví QR Code.
        $requestType = "captureWallet";

        // 4. TẠO CHỮ KÝ ĐIỆN TỬ (SIGNATURE) 
        // Momo quy định phải ghép các tham số lại thành 1 chuỗi theo đúng thứ tự:
        // accessKey -> amount -> extraData -> ipnUrl -> orderId -> orderInfo -> partnerCode -> redirectUrl -> requestId -> requestType
        $rawHash = "accessKey=" . $accessKey .
            "&amount=" . $amount .
            "&extraData=" . "" .
            "&ipnUrl=" . $ipnUrl .
            "&orderId=" . $orderId .
            "&orderInfo=" . $orderInfo .
            "&partnerCode=" . $partnerCode .
            "&redirectUrl=" . $redirectUrl .
            "&requestId=" . $requestId .
            "&requestType=" . $requestType;

        // Dùng thuật toán HMAC-SHA256 để mã hóa chuỗi trên cùng với $secretKey.
        // Kết quả là một chuỗi ký tự lộn xộn (Signature). 
        // Momo sẽ tự tạo lại Signature bên phía họ và so sánh. Nếu khớp => Dữ liệu toàn vẹn.
        $signature = hash_hmac("sha256", $rawHash, $secretKey);

        // 5. ĐÓNG GÓI DỮ LIỆU (PAYLOAD)
        // Gom tất cả thông tin + chữ ký vào một mảng để chuẩn bị gửi đi.
        $data = array(
            'partnerCode' => $partnerCode,
            'partnerName' => "Test KFA Store",
            "storeId" => "MomoTestStore",
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'lang' => 'vi',
            'extraData' => "",
            'requestType' => $requestType,
            'signature' => $signature // Gửi kèm chữ ký để xác thực
        );

        // 6. GỬI YÊU CẦU SANG MOMO (API CALL)
        // Dùng hàm execPostRequest (sử dụng cURL) để gửi dữ liệu JSON sang Endpoint của Momo.
        $result = $this->execPostRequest($endpoint, json_encode($data));

        // 7. XỬ LÝ KẾT QUẢ TRẢ VỀ
        // Giải mã JSON trả về từ Momo thành mảng PHP.
        $jsonResult = json_decode($result, true);

        // Kiểm tra xem Momo có trả về 'payUrl' (Link trang thanh toán) không?
        if (isset($jsonResult['payUrl'])) {
            // Nếu có, chuyển hướng trình duyệt của khách sang trang thanh toán của Momo.
            header('Location: ' . $jsonResult['payUrl']);
            exit;
        } else {
            // Nếu không (ví dụ sai chữ ký, sai số tiền...), hiện thông báo lỗi.
            echo "Lỗi kết nối Momo: " . $jsonResult['message'];
        }
    }

    // Hàm gửi request CURL
    private function execPostRequest($url, $data)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data)
            )
        );
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }

    // [GET] Xử lý khi quay về từ Momo (Route: momo_return)
    public function momoReturn()
    {
        // Kiểm tra chữ ký trả về để bảo mật (Tạm bỏ qua cho đơn giản)
        if (isset($_GET['resultCode']) && $_GET['resultCode'] == '0') {
            // Thanh toán thành công
            if (isset($_SESSION['temp_order'])) {
                $orderData = $_SESSION['temp_order'];
                $email = $_SESSION['temp_email'];

                $orderData['trang_thai_thanh_toan'] = 'da_thanh_toan';

                // Lưu vào CSDL
                $this->saveOrderToDB($orderData, $email);

                // Dọn dẹp
                unset($_SESSION['cart']);
                unset($_SESSION['voucher']);
                unset($_SESSION['temp_order']);

                $_SESSION['success'] = "Thanh toán Momo thành công! Đơn hàng đã được lưu.";
                header("Location: index.php?page=order_success&code=" . urlencode($orderData['ma_don_hang']));
            }
        } else {
            $_SESSION['error'] = "Thanh toán Momo thất bại hoặc bị hủy.";
            header("Location: index.php?page=checkout");
        }
        exit;
    }
    // [GET] Trang thông báo đặt hàng thành công
    public function success()
    {
        global $data;

        $orderCode = $_GET['code'] ?? '';
        if (empty($orderCode)) {
            header('Location: index.php?page=home');
            exit;
        }

        $orderModel = new Order($this->pdo);
        $order = $orderModel->getByCode($orderCode);

        if (!$order) {
            header('Location: index.php?page=home');
            exit;
        }

        $orderDetails = $orderModel->getOrderDetails($order['id_don_hang']);

        $data['order'] = $order;
        $data['order_details'] = $orderDetails;
        $data['title'] = 'Đặt hàng thành công';

        return 'views/customer/success.php';
    }
}
