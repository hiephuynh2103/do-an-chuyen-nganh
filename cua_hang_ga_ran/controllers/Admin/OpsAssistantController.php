<?php
require_once dirname(__DIR__,2).'/models/FnbStock.php';

final class OpsAssistantController
{
    private FnbStock $stock;
    public function __construct(PDO $db){$this->stock=new FnbStock($db);}
    public function index():string
    {
        $_SESSION['fnb_ops_csrf']??=bin2hex(random_bytes(32));
        return 'views/admin/ops-assistant.php';
    }
    private function send(array $body,int $code=200): void
    {
        http_response_code($code);echo json_encode($body,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);exit;
    }
    private function field(array $r,string $key,int $len):string
    {
        $v=$r[$key]??'';
        if(!is_string($v)||!preg_match('/\A.{0,'.$len.'}\z/us',$v))throw new DomainException('Dữ liệu nhập không hợp lệ.');
        return trim($v);
    }
    private function draft(array $row,string $kind,string $qty,string $reason,string $source,int $admin):array
    {
        if($qty!==''&&!preg_match('/\A[0-9]{1,7}\z/',$qty))throw new DomainException('Số lượng phải là số nguyên.');
        if(!$this->stock->ready())throw new DomainException('Hãy nhập migration MySQL trước khi tạo phiếu.');
        $d=FnbStock::plan($row,$kind,$qty===''?null:(int)$qty,$reason);
        $token=bin2hex(random_bytes(32));
        $_SESSION['fnb_ops_drafts']=[$token=>['draft'=>$d+['source'=>$source],'admin'=>$admin,'expires'=>time()+300]];
        return ['draft'=>$d,'token'=>$token];
    }
    public function api():void
    {
        ini_set('display_errors','0');
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, private');
        header('X-Content-Type-Options: nosniff');
        if(($_SESSION['is_admin']??false)!==true)$this->send(['ok'=>false,'message'=>'Vui lòng đăng nhập admin.'],401);
        if(($_SERVER['REQUEST_METHOD']??'')!=='POST')$this->send(['ok'=>false,'message'=>'Chỉ hỗ trợ POST.'],405);
        $input=file_get_contents('php://input',false,null,0,8193);
        $r=is_string($input)&&strlen($input)<=8192?json_decode($input,true):null;
        if(!is_array($r)||!is_string($r['csrf']??null)||!is_string($_SESSION['fnb_ops_csrf']??null)||!hash_equals($_SESSION['fnb_ops_csrf'],$r['csrf']))
            $this->send(['ok'=>false,'message'=>'Phiên thao tác không hợp lệ. Hãy tải lại trang.'],403);
        try {
            $admin=(int)($_SESSION['user_id']??0);$role=$admin>0?$this->stock->role($admin):'';
            if(!in_array($role,['Super Admin','Admin','Nhân viên'],true))$this->send(['ok'=>false,'message'=>'Tài khoản không có quyền truy cập.'],403);
            $can=FnbStock::canWrite($role);$op=$this->field($r,'op',20);
            $out=['can_write'=>$can];
            if($op==='search'){
                $out+=$this->stock->search($this->field($r,'mode',20),$this->field($r,'term',200));
            }elseif($op==='history'){
                $out+=['history'=>$this->stock->history()];
            }elseif($op==='cancel'){
                $token=$this->field($r,'token',64);
                unset($_SESSION['fnb_ops_drafts'][$token]);
                $out['message']='Đã hủy bản xem trước.';
            }elseif($op==='confirm'){
                if(!$can)throw new DomainException('Bạn không có quyền cập nhật kho.');
                $token=$this->field($r,'token',64);
                $pending=$_SESSION['fnb_ops_drafts'][$token]??null;
                if(!$pending||$pending['admin']!==$admin||$pending['expires']<time())throw new DomainException('Bản xem trước đã hết hạn hoặc không còn hiệu lực.');
                $out['receipt']=$this->stock->commit($pending['draft'],$admin,$token)+['product_id'=>$pending['draft']['product']['id']];
                unset($_SESSION['fnb_ops_drafts'][$token]);
            }elseif($op==='manual'){
                if(!$can)throw new DomainException('Bạn không có quyền cập nhật kho.');
                $id=$this->field($r,'id',10);
                if(!preg_match('/\A[1-9][0-9]{0,9}\z/',$id))throw new DomainException('Hãy chọn sản phẩm.');
                $out+=$this->draft($this->stock->get((int)$id),$this->field($r,'kind',16),$this->field($r,'quantity',8),$this->field($r,'reason',240),'manual',$admin);
            }elseif($op==='chat'){
                $question=$this->field($r,'question',600);
                if($question==='')throw new DomainException('Hãy nhập yêu cầu.');
                if(preg_match('/AIza[\w-]{20,}|sk-[\w-]{15,}/',$question))throw new DomainException('Không nhập khóa API vào ô trợ lý.');
                $calls=array_values(array_filter($_SESSION['fnb_ops_calls']??[],fn($t)=>$t>time()-60));
                if(count($calls)>=6)$this->send(['ok'=>false,'message'=>'Bạn hỏi quá nhanh. Hãy chờ một phút.'],429);
                $calls[]=time();$_SESSION['fnb_ops_calls']=$calls;
                $csrf=$_SESSION['fnb_ops_csrf'];session_write_close();
                require_once dirname(__DIR__,2).'/models/FnbOpsAi.php';
                require_once dirname(__DIR__,2).'/models/BusinessAiClient.php';
                $intent=FnbOpsAi::ask($question,BusinessAiClient::config());
                session_start();
                if(($_SESSION['is_admin']??false)!==true||(int)($_SESSION['user_id']??0)!==$admin||($_SESSION['fnb_ops_csrf']??null)!==$csrf)
                    $this->send(['ok'=>false,'message'=>'Phiên đăng nhập đã thay đổi.'],403);
                $kind=$intent['intent'];$term=$intent['term'];
                if(in_array($kind,['find','low','available','empty','paused'],true)){
                    $out+=$this->stock->search($kind,$term);
                    $out['message']='Kết quả đọc trực tiếp từ MySQL tại thời điểm tra cứu.';
                }elseif($kind==='history'){
                    $out['history']=$this->stock->history();
                }elseif(in_array($kind,['receive','adjust','pause','resume'],true)){
                    if(!FnbStock::canWrite($this->stock->role($admin)))throw new DomainException('Bạn không có quyền cập nhật kho.');
                    if($term==='')throw new DomainException('Hãy nêu tên hoặc mã sản phẩm cần cập nhật.');
                    $matches=$this->stock->search('find',$term);
                    $exact=array_values(array_filter($matches['rows'],fn($row)=>strcasecmp($row['sku']??'',$term)===0||strcasecmp($row['name'],$term)===0));
                    $rows=$exact?:$matches['rows'];
                    if(count($rows)!==1||$matches['truncated']){
                        $out+=['rows'=>$rows,'truncated'=>$matches['truncated'],'message'=>$rows?'Có nhiều sản phẩm phù hợp. Hãy chọn đúng dòng bên dưới hoặc nhập mã sản phẩm.':'Không tìm thấy sản phẩm. Hãy nhập mã sản phẩm chính xác.'];
                    }else{
                        $row=$rows[0];
                        if($intent['unit']!==''&&strcasecmp($intent['unit'],$row['unit']??'')!==0)
                            throw new DomainException('Đơn vị bạn nhập không trùng với đơn vị lưu trong kho. Hãy kiểm tra bảng sản phẩm và nhập theo đơn vị đó.');
                        $reason=$intent['reason']!==''?$intent['reason']:($kind==='adjust'?'':'Theo yêu cầu quản trị viên');
                        $out+=$this->draft($row,$kind,$intent['quantity'],$reason,'assistant',$admin);
                    }
                }else{
                    $out['message']=$kind==='clarify'&&$intent['message']!==''?$intent['message'].' Chưa thay đổi dữ liệu.':'Yêu cầu ngoài phạm vi trợ lý kho. Chưa thay đổi dữ liệu.';
                }
            }else throw new DomainException('Thao tác không hỗ trợ.');
            $this->send(['ok'=>true]+$out);
        }catch(DomainException $e){$this->send(['ok'=>false,'message'=>$e->getMessage()],422);}
        catch(Throwable $e){
            $messages=[
                'ai_config_missing'=>'Chưa có cấu hình Gemini. Bạn vẫn có thể thao tác thủ công.',
                'ai_key_missing'=>'Chưa có khóa Gemini hợp lệ. Bạn vẫn có thể thao tác thủ công.',
                'ai_quota_or_rate'=>'Gemini đang giới hạn lượt gọi. Bạn vẫn có thể thao tác thủ công.',
                'ai_incomplete'=>'Gemini không phân tích xong yêu cầu. Thử hỏi lại ngắn hơn hoặc dùng bảng bên dưới.'
            ];
            $this->send(['ok'=>false,'message'=>$messages[$e->getMessage()]??'Không hoàn tất được yêu cầu. Kiểm tra kết nối, file SQL cài đặt hoặc cấu hình Gemini. Nếu đã bấm xác nhận, hãy đối chiếu lịch sử trước khi tạo phiếu mới.'],503);
        }
    }
}
