<?php
require_once dirname(__DIR__,2).'/models/WarehouseConnection.php';
require_once dirname(__DIR__,2).'/models/FnbAnalytics.php';
require_once dirname(__DIR__,2).'/models/BusinessEvidence.php';
require_once dirname(__DIR__,2).'/models/BusinessAiClient.php';
final class BusinessAssistantController
{
    private function fail(int $status,string $message,string $code):void
    {
        http_response_code($status);echo json_encode(['ok'=>false,'message'=>$message,'code'=>$code],JSON_UNESCAPED_UNICODE);exit;
    }
    public function ask():void
    {
        ini_set('display_errors','0');set_time_limit(110);
        header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store, private');header('X-Content-Type-Options: nosniff');
        if(($_SESSION['is_admin']??false)!==true)$this->fail(401,'Vui lòng đăng nhập admin.','login_required');
        if(($_SERVER['REQUEST_METHOD']??'')!=='POST'){header('Allow: POST');$this->fail(405,'Yêu cầu cần dùng POST.','method_invalid');}
        if((int)($_SERVER['CONTENT_LENGTH']??0)>12000)$this->fail(413,'Câu hỏi quá dài.','input_large');
        try{$body=json_decode(file_get_contents('php://input',false,null,0,12001),true,32,JSON_THROW_ON_ERROR);}catch(Throwable $e){$this->fail(400,'Dữ liệu gửi không hợp lệ.','input_invalid');}
        if(!is_array($body)||!is_string($body['csrf']??null)||!is_string($_SESSION['fnb_ai_csrf']??null)||!hash_equals($_SESSION['fnb_ai_csrf'],$body['csrf']))$this->fail(403,'Phiên hỏi đáp không hợp lệ. Tải lại trang phân tích.','csrf_invalid');
        $question=$body['question']??null;
        if(!is_string($question)||!preg_match('/\A.{1,1200}\z/us',trim($question)))$this->fail(400,'Nhập câu hỏi tối đa một nghìn hai trăm ký tự.','question_invalid');
        $question=trim($question);
        if(preg_match('/(?:sk-(?:proj-)?[A-Za-z0-9_-]{15,}|AIza[A-Za-z0-9_-]{20,})/',$question))$this->fail(400,'Không nhập API key vào câu hỏi. Dùng công cụ cấu hình key riêng trên máy.','secret_in_question');
        if(!is_array($body['filters']??null))$this->fail(400,'Chưa có bộ lọc báo cáo hợp lệ.','filters_missing');
        try{$filters=FnbAnalytics::filters($body['filters']);}catch(InvalidArgumentException $e){$this->fail(400,$e->getMessage(),'filters_invalid');}
        $calls=array_values(array_filter($_SESSION['fnb_ai_calls']??[],fn($t)=>is_int($t)&&$t>time()-60));
        if(count($calls)>=6)$this->fail(429,'Bạn đã hỏi nhiều lần liên tiếp. Vui lòng chờ khoảng một phút.','local_rate_limit');
        $calls[]=time();$_SESSION['fnb_ai_calls']=$calls;session_write_close();
        try{
            $cfg=BusinessAiClient::config();
            // Recompute trusted figures server-side; never accept a browser-supplied report as evidence.
            $snapshot=FnbAnalytics::snapshot(WarehouseConnection::open(),$filters);
            $evidence=BusinessEvidence::build($snapshot);
            $result=BusinessAiClient::ask($evidence,$question,$cfg);
            echo json_encode(['ok'=>true,'question'=>$question,'report'=>$result['report'],
                'meta'=>['filters'=>$filters,'watermark'=>$evidence['watermark'],'generated_at'=>$evidence['generated_at'],
                    'contains_synthetic'=>$evidence['contains_synthetic'],'data_version'=>BusinessEvidence::fingerprint($snapshot),'model'=>$result['model'],
                    'input_tokens'=>$result['usage']['input_tokens']??null,'output_tokens'=>$result['usage']['output_tokens']??null]],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
        }catch(Throwable $e){
            $messages=[
                'ai_config_missing'=>'Chưa có config/business-gemini.local.php trong thư mục web. Chạy công cụ cấu hình AI trước.',
                'ai_key_missing'=>'Chưa điền API key. Cấu hình key riêng phía server; không dùng mật khẩu ChatGPT hoặc PostgreSQL.',
                'ai_config_invalid'=>'Cấu hình AI chưa hợp lệ. Kiểm tra business-gemini.local.php.',
                'ai_permission_denied'=>'Gemini từ chối quyền truy cập. Kiểm tra project, API key restrictions và khả năng sử dụng Gemini API trong Google AI Studio.',
                'ai_request_invalid'=>'Gemini từ chối cấu hình yêu cầu. Kiểm tra khóa Google AI Studio, model và phiên bản bản vá Gemini.',
                'ai_disabled'=>'Trợ lý AI đang được tắt trong cấu hình.',
                'ai_curl_missing'=>'PHP chưa bật cURL. Bật extension=curl trong php.ini và khởi động lại Apache.',
                'ai_auth_failed'=>'Gemini API key bị từ chối. Kiểm tra key trên máy bạn; không gửi key vào chat.',
                'ai_model_unavailable'=>'Tài khoản API chưa truy cập được model đã cấu hình. Kiểm tra tên model và quyền truy cập.',
                'ai_quota_or_rate'=>'Gemini báo hết quota hoặc giới hạn tốc độ. Kiểm tra Rate limits trong Google AI Studio; chờ hạn mức được cấp lại. Đổi key cùng project không tăng quota.',
                'ai_timeout'=>'Dịch vụ AI chưa trả lời trong thời gian cho phép. Bạn có thể thử lại; báo cáo gốc vẫn dùng được.',
                'ai_tls_failed'=>'PHP không xác minh được chứng chỉ HTTPS. Cấu hình CA bundle hợp lệ cho cURL; không tắt kiểm tra SSL.',
                'ai_ca_missing'=>'Không tìm thấy file CA bundle trong cấu hình AI.',
                'ai_network_failed'=>'Không kết nối được dịch vụ AI. Kiểm tra Internet và kết nối HTTPS từ PHP.',
                'ai_provider_failed'=>'Dịch vụ AI trả lỗi. Hãy thử lại sau; không ảnh hưởng pipeline.',
                'ai_incomplete'=>'AI trả lời chưa hoàn tất. Thử câu hỏi ngắn hơn hoặc tăng giới hạn đầu ra trong cấu hình.',
                'ai_refused'=>'AI không trả lời yêu cầu này. Hãy hỏi về số liệu trong báo cáo đang xem.',
                'ai_invalid_output'=>'Câu trả lời AI chưa đạt kiểm tra cấu trúc hoặc căn cứ số liệu nên chưa được hiển thị. Bạn có thể hỏi lại ngắn gọn hơn.'
            ];
            $code=isset($messages[$e->getMessage()])?$e->getMessage():'assistant_failed';
            $this->fail(503,$messages[$code]??'Chưa lấy được báo cáo hoặc kết nối kho. Kiểm tra trang phân tích gốc và cấu hình AI.',$code);
        }
        exit;
    }
}
