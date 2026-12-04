<?php
require_once dirname(__DIR__,2).'/models/WarehouseConnection.php';
require_once dirname(__DIR__,2).'/models/FnbAnalytics.php';
require_once dirname(__DIR__,2).'/models/BusinessEvidence.php';
final class AnalyticsController
{
    public function index():string
    {
        if(($_SESSION['is_admin']??false)!==true){header('Location: index.php?page=login');exit;}
        global $data;$data['title']='Phân tích kinh doanh';
        // FNB_AI_CONTEXT
        if(empty($_SESSION['fnb_ai_csrf']))$_SESSION['fnb_ai_csrf']=bin2hex(random_bytes(32));
        $data['assistantCsrf']=$_SESSION['fnb_ai_csrf'];
        return 'views/admin/analytics.php';
    }
    public function data():void
    {
        ini_set('display_errors','0');
        header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store, private');
        header('X-Content-Type-Options: nosniff');
        if(($_SESSION['is_admin']??false)!==true){http_response_code(401);echo json_encode(['ok'=>false,'message'=>'Vui lòng đăng nhập admin.'],JSON_UNESCAPED_UNICODE);exit;}
        if(($_SERVER['REQUEST_METHOD']??'GET')!=='GET'){http_response_code(405);header('Allow: GET');echo '{"ok":false}';exit;}
        session_write_close();
        try{
            $filters=FnbAnalytics::filters($_GET);
            $snapshot=FnbAnalytics::snapshot(WarehouseConnection::open(),$filters);
            $snapshot['data_version']=BusinessEvidence::fingerprint($snapshot);
            echo json_encode($snapshot,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
        }catch(InvalidArgumentException $e){http_response_code(400);echo json_encode(['ok'=>false,'message'=>$e->getMessage()],JSON_UNESCAPED_UNICODE);}
        catch(Throwable $e){http_response_code(503);echo json_encode(['ok'=>false,'message'=>'Chưa đọc được dữ liệu phân tích. Kiểm tra kết nối PostgreSQL như trang Giám sát dữ liệu; nếu trang đó vẫn chạy, gửi thông báo này để kiểm tra truy vấn.'],JSON_UNESCAPED_UNICODE);}
        exit;
    }
}
