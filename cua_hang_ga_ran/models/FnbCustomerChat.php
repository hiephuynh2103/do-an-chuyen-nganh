<?php
final class FnbCustomerChat
{
    public const CONTACTS = "Hiện chưa kết nối được với nhân viên. Bạn có thể liên hệ trực tiếp hoặc tiếp tục hỏi mình nhé!\n\nQuản lý (Mạnh): 0898148723\nNhân viên 1: 0998148823\nNhân viên 2: 0356605331";
    public function __construct(private PDO $db) {}
    public function run(string $sql,array $args=[]):PDOStatement
    {
        $q=$this->db->prepare($sql);$q->execute($args);return $q;
    }
    public function atomic(callable $fn):mixed
    {
        $this->db->beginTransaction();
        try{$v=$fn();$this->db->commit();return $v;}
        catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    public function limit(string $scope,int $max):void
    {
        $bucket=hash('sha256',$scope.'|'.intdiv(time(),60));
        if(random_int(1,30)===1)$this->run('DELETE FROM fnb_chat_limits WHERE expires<NOW() LIMIT 500');
        $this->run('INSERT INTO fnb_chat_limits VALUES (?,1,DATE_ADD(NOW(),INTERVAL 2 MINUTE)) ON DUPLICATE KEY UPDATE hits=hits+1',[$bucket]);
        if((int)$this->run('SELECT hits FROM fnb_chat_limits WHERE bucket=?',[$bucket])->fetchColumn()>$max)
            throw new DomainException('Bạn gửi yêu cầu quá nhanh. Hãy thử lại sau một phút.');
    }
    public function staff(int $id):string
    {
        return (string)$this->run('SELECT vai_tro FROM quan_tri_vien WHERE id_admin=? AND trang_thai=1',[$id])->fetchColumn();
    }
    public static function manager(string $role):bool{return in_array($role,['Admin','Super Admin'],true);}
    public function present(string $target='staff',?int $id=null):bool
    {
        $sql="SELECT 1 FROM fnb_chat_presence p JOIN quan_tri_vien a ON a.id_admin=p.admin_id WHERE a.trang_thai=1 AND p.seen>DATE_SUB(NOW(),INTERVAL 45 SECOND)";
        $args=[];
        if($target==='manager')$sql.=" AND a.vai_tro IN ('Admin','Super Admin')";
        if($id!==null){$sql.=' AND p.admin_id=?';$args[]=$id;}
        return (bool)$this->run($sql.' LIMIT 1',$args)->fetchColumn();
    }
    public function thread(string $key,bool $create):?array
    {
        if($create)$this->run('INSERT IGNORE INTO fnb_chat_thread (guest_key) VALUES (?)',[$key]);
        return $this->run('SELECT *, (queued_at<=DATE_SUB(NOW(),INTERVAL 90 SECOND)) AS expired FROM fnb_chat_thread WHERE guest_key=? FOR UPDATE',[$key])->fetch(PDO::FETCH_ASSOC)?:null;
    }
    public function add(int $id,string $author,string $body,array $links=[]):void
    {
        $this->run('INSERT INTO fnb_chat_message (thread_id,author,body,links) VALUES (?,?,?,?)',
            [$id,$author,$body,$links?json_encode($links,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR):null]);
    }
    public function messages(int $id):array
    {
        return array_reverse($this->run('SELECT id,author,body,links FROM fnb_chat_message WHERE thread_id=? ORDER BY id DESC LIMIT 60',[$id])->fetchAll(PDO::FETCH_ASSOC));
    }
    public function toAi(int $id,string $notice):void
    {
        $this->run("UPDATE fnb_chat_thread SET state='ai',assigned=NULL,queued_at=NULL,revision=revision+1 WHERE id=?",[$id]);
        $this->add($id,'system',$notice);
    }
    public function refresh(array $t):array
    {
        $id=(int)$t['id'];
        if(($t['state']==='waiting'&&((int)$t['expired']===1||!$this->present($t['target'])))||
            ($t['state']==='human'&&!$this->present($t['target'],(int)$t['assigned']))){
            $this->toAi($id,self::CONTACTS);$t['state']='ai';$t['revision']=(int)$t['revision']+1;
        }
        return $t;
    }
    public static function target(string $question):?string
    {
        if(!preg_match('/\b(?:gặp|kết nối|nói chuyện|trò chuyện|chuyển|cho (?:tôi|mình|em) (?:gọi|xin)|cần|muốn|meet|speak to|talk to|connect to)\b.{0,45}\b(quản lý|nhân viên|người thật|manager|staff|human|agent)\b/ui',$question,$m))return null;
        return preg_match('/quản lý|manager/ui',$m[1])?'manager':'staff';
    }
    public function catalog():array
    {
        $products=$this->run("SELECT s.id_san_pham AS id,s.ten_san_pham AS name,s.gia_ban AS price,LEFT(s.mo_ta_ngan,220) AS info FROM san_pham s JOIN danh_muc d ON d.id_danh_muc=s.id_danh_muc WHERE s.trang_thai=1 AND d.trang_thai=1 ORDER BY s.id_san_pham LIMIT 120")->fetchAll(PDO::FETCH_ASSOC);
        $combos=$this->run("SELECT id_combo AS id,ten_combo AS name,gia_combo AS price,loai_combo AS size,LEFT(mo_ta,220) AS info FROM combo WHERE trang_thai=1 ORDER BY id_combo LIMIT 40")->fetchAll(PDO::FETCH_ASSOC);
        $news=$this->run("SELECT id_tin_tuc AS id,tieu_de AS name,ngay_dang,LEFT(tom_tat,400) AS info,LEFT(noi_dung,2400) AS content FROM tin_tuc WHERE trang_thai=1 AND ngay_dang<=NOW() ORDER BY ngay_dang DESC,id_tin_tuc DESC LIMIT 15")->fetchAll(PDO::FETCH_ASSOC);
        foreach($news as &$n){$n['content']=trim(strip_tags($n['content']??''));$n['info']=trim(strip_tags($n['info']??''));}
        unset($n);
        return ['products'=>$products,'combos'=>$combos,'news'=>$news];
    }
}
