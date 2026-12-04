<?php
require_once dirname(__DIR__).'/models/FnbCustomerChat.php';

final class CustomerChatController
{
    private FnbCustomerChat $store;
    public function __construct(PDO $db){$this->store=new FnbCustomerChat($db);}
    public function index():string{return 'views/admin/customer-support.php';}
    private function send(array $res,int $status=200):void
    {
        http_response_code($status);echo json_encode($res,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);exit;
    }
    private function input(array $r,string $key,int $max):string
    {
        $v=$r[$key]??'';
        if(!is_string($v)||!preg_match('/\A.{0,'.$max.'}\z/us',$v))throw new DomainException('Dữ liệu chưa hợp lệ.');
        return trim($v);
    }
    public function api(bool $admin):void
    {
        ini_set('display_errors','0');
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, private');
        header('X-Content-Type-Options: nosniff');
        if(($_SERVER['REQUEST_METHOD']??'')!=='POST')$this->send(['message'=>'Chỉ hỗ trợ POST.'],405);
        $body=file_get_contents('php://input',false,null,0,8193);
        $r=is_string($body)&&strlen($body)<=8192?json_decode($body,true):null;
        if(!is_array($r)||!is_string($r['csrf']??null)||!is_string($_SESSION['fnb_chat_csrf']??null)||!hash_equals($_SESSION['fnb_chat_csrf'],$r['csrf']))
            $this->send(['message'=>'Phiên đã thay đổi. Hãy tải lại trang.'],403);
        try{
            $op=$this->input($r,'op',20);
            if($admin){
                $id=(int)($_SESSION['user_id']??0);
                if(($_SESSION['is_admin']??false)!==true||$id<1)$this->send(['message'=>'Hãy đăng nhập admin.'],403);
                // Serialize per-session presence toggles so a stale heartbeat cannot outlive Offline.
                $role=$this->store->staff($id);
                if(!in_array($role,['Admin','Super Admin','Nhân viên'],true))$this->send(['message'=>'Tài khoản không có quyền hỗ trợ.'],403);
                $result=$this->admin($op,$r,$id,$role);
            }else{
                $guest=$_SESSION['fnb_chat_guest']??'';
                if(!is_string($guest)||!preg_match('/\A[a-f0-9]{64}\z/',$guest))$this->send(['message'=>'Hãy tải lại trang.'],403);
                session_write_close();
                $result=$this->guest($op,$r,hash('sha256',$guest));
            }
            $this->send(['ok'=>true]+$result);
        }catch(DomainException $e){$this->send(['message'=>$e->getMessage()],422);}
        catch(Throwable $e){error_log('Haneul support: '.get_class($e));$this->send(['message'=>'Chat chưa sẵn sàng. Hãy thử lại sau.'],503);}
    }
    private function snapshot(?array $t):array
    {
        return $t?['state'=>$t['state'],'target'=>$t['target'],'messages'=>$this->store->messages((int)$t['id'])]:['state'=>'ai','messages'=>[]];
    }
    private function guest(string $op,array $r,string $key):array
    {
        if(!in_array($op,['poll','handoff','send'],true))throw new DomainException('Thao tác không hợp lệ.');
        $text=$op==='send'?$this->input($r,'text',900):'';
        if($op==='send'&&$text==='')throw new DomainException('Bạn chưa nhập tin nhắn.');
        if($op!=='poll'){
            $this->store->limit('guest:'.$key,12);
            $this->store->limit('ip:'.($_SERVER['REMOTE_ADDR']??'local'),45);
        }
        $target=$op==='handoff'?($this->input($r,'target',10)==='manager'?'manager':'staff'):FnbCustomerChat::target($text);
        $work=$this->store->atomic(function()use($key,$op,$text,$target){
            $s=$this->store;$t=$s->thread($key,$op!=='poll');
            if(!$t)return ['result'=>$this->snapshot(null)];
            $t=$s->refresh($t);$id=(int)$t['id'];
            if($op==='send')$s->add($id,'customer',$text);
            if($target!==null&&$t['state']==='ai'){
                if($s->present($target)){
                    $s->run("UPDATE fnb_chat_thread SET state='waiting',target=?,queued_at=NOW(),revision=revision+1 WHERE id=?",[$target,$id]);
                    $s->add($id,'system',$target==='manager'?'Đang chờ quản lý nhận cuộc trò chuyện.':'Đang chờ nhân viên nhận cuộc trò chuyện.');
                }else $s->toAi($id,FnbCustomerChat::CONTACTS);
                return ['result'=>$this->snapshot($s->thread($key,false))];
            }
            if($op!=='send'||$t['state']!=='ai')return ['result'=>$this->snapshot($t)];
            $last=$s->run('SELECT MAX(id) FROM fnb_chat_message WHERE thread_id=?',[$id])->fetchColumn();
            return ['id'=>$id,'rev'=>(int)$t['revision'],'last'=>$last,'context'=>$s->messages($id)];
        });
        if(isset($work['result']))return $work['result'];
        $answer='Trợ lý AI hiện chưa trả lời được. Bạn có thể mở menu, đọc tin mới hoặc bấm Gặp nhân viên.';
        $links=[['title'=>'Xem menu','href'=>'index.php?page=menu'],['title'=>'Xem tin mới','href'=>'index.php?page=news']];
        $author='system';
        try{
            $this->store->limit('ai-ip:'.($_SERVER['REMOTE_ADDR']??'local'),8);
            $this->store->limit('ai-store',24);
            $root=dirname(__DIR__);
            require_once $root.'/models/BusinessAiClient.php';
            require_once $root.'/models/FnbCafeAi.php';
            $cfg=BusinessAiClient::config();
            $cfg['timeout']=30;
            $catalog=$this->store->catalog();
            $history=[];
            foreach(array_slice($work['context'],-9,-1) as $m){
                if(in_array($m['author'],['customer','ai'],true))$history[]=['role'=>$m['author'],'text'=>$m['body']];
            }
            $out=FnbCafeAi::ask(['question'=>$text,'history'=>$history,'menu_news'=>$catalog],$cfg);
            $answer=trim($out['answer']);$author='ai';$links=[];
            foreach($catalog['news'] as $n)if(in_array((int)$n['id'],$out['news_ids'],true))
                $links[]=['title'=>$n['name'],'href'=>'index.php?page=news_detail&id='.(int)$n['id']];
        }catch(Throwable $e){error_log('Haneul AI: '.get_class($e));}
        return $this->store->atomic(function()use($key,$work,$answer,$links,$author){
            $s=$this->store;$t=$s->thread($key,false);
            if($t&&$t['state']==='ai'&&(int)$t['revision']===$work['rev']&&
                (string)$s->run('SELECT MAX(id) FROM fnb_chat_message WHERE thread_id=?',[$work['id']])->fetchColumn()===(string)$work['last'])
                $s->add($work['id'],$author,$answer,$links);
            return $this->snapshot($t);
        });
    }
    private function admin(string $op,array $r,int $id,string $role):array
    {
        $s=$this->store;$lease=$_SESSION['fnb_chat_lease']??'';
        if(!in_array($op,['online','offline','poll','claim','reply','close'],true))throw new DomainException('Thao tác không hợp lệ.');
        if($op==='online'){
            $lease=bin2hex(random_bytes(32));$_SESSION['fnb_chat_lease']=$lease;
            $s->run('INSERT INTO fnb_chat_presence (admin_id,lease,seen) VALUES (?,?,NOW()) ON DUPLICATE KEY UPDATE lease=VALUES(lease),seen=NOW()',[$id,$lease]);
        }
        if($op==='offline'){
            unset($_SESSION['fnb_chat_lease']);$lease='';
            $s->run('DELETE FROM fnb_chat_presence WHERE admin_id=?',[$id]);
        }
        $online=false;
        if($lease!==''){
            $s->run('UPDATE fnb_chat_presence SET seen=NOW() WHERE admin_id=? AND lease=? AND seen>DATE_SUB(NOW(),INTERVAL 45 SECOND)',[$id,$lease]);
            $online=(bool)$s->run('SELECT 1 FROM fnb_chat_presence WHERE admin_id=? AND lease=? AND seen>DATE_SUB(NOW(),INTERVAL 45 SECOND)',[$id,$lease])->fetchColumn();
            if(!$online)unset($_SESSION['fnb_chat_lease']);
        }
        $thread=(int)$this->input($r,'thread',18);
        $manager=FnbCustomerChat::manager($role);
        if(in_array($op,['claim','reply','close'],true)){
            if(!$online||$thread<1)throw new DomainException('Hãy bật Online và chọn một cuộc trò chuyện.');
            $txt=$op==='reply'?$this->input($r,'text',1200):'';
            if($op==='reply'&&$txt==='')throw new DomainException('Bạn chưa nhập tin nhắn.');
            $s->atomic(function()use($s,$op,$thread,$id,$manager,$txt){
                $t=$s->run('SELECT *, (queued_at<=DATE_SUB(NOW(),INTERVAL 90 SECOND)) AS expired FROM fnb_chat_thread WHERE id=? FOR UPDATE',[$thread])->fetch(PDO::FETCH_ASSOC);
                if(!$t||(!$manager&&$t['target']==='manager'))throw new DomainException('Cuộc trò chuyện không khả dụng.');
                if($op==='claim'){
                    if($t['state']!=='waiting'||(int)$t['expired']===1)throw new DomainException('Yêu cầu đã hết hạn hoặc được người khác nhận.');
                    $s->run("UPDATE fnb_chat_thread SET state='human',assigned=?,revision=revision+1 WHERE id=?",[$id,$thread]);
                    $s->add($thread,'system','Đã kết nối với người hỗ trợ của cửa hàng.');
                }else{
                    if($t['state']!=='human'||(int)$t['assigned']!==$id)throw new DomainException('Bạn chưa nhận cuộc trò chuyện này.');
                    if($op==='reply')$s->add($thread,'staff',$txt);
                    else $s->toAi($thread,'Nhân viên đã kết thúc hỗ trợ. Bạn có thể tiếp tục hỏi trợ lý AI.');
                }
            });
        }
        $queue=[];
        if($online)$queue=$s->run("SELECT id,target,state FROM fnb_chat_thread WHERE (state='waiting' AND queued_at>DATE_SUB(NOW(),INTERVAL 90 SECOND)".($manager?'':" AND target='staff'").") OR (state='human' AND assigned=?) ORDER BY state DESC,id LIMIT 50",[$id])->fetchAll(PDO::FETCH_ASSOC);
        $active=null;
        if($online&&$thread>0){
            $active=$s->atomic(function()use($s,$id,$thread){
                $t=$s->run("SELECT id,target,state FROM fnb_chat_thread WHERE id=? AND state='human' AND assigned=? FOR UPDATE",[$thread,$id])->fetch(PDO::FETCH_ASSOC);
                return $t?['id'=>(string)$thread,'messages'=>$s->messages($thread)]:null;
            });
        }
        return ['online'=>$online,'queue'=>$queue,'active'=>$active];
    }
}
