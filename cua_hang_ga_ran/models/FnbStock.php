<?php
final class FnbStock
{
    private const FIELDS='id_san_pham AS id, ma_san_pham AS sku, ten_san_pham AS name, don_vi AS unit, ton_kho AS stock, nguong_ton_kho AS threshold, trang_thai AS active';
    public function __construct(private PDO $db) {}

    public function role(int $id, bool $lock=false): string
    {
        $q=$this->db->prepare('SELECT vai_tro FROM quan_tri_vien WHERE id_admin=? AND trang_thai=1'.($lock?' FOR UPDATE':''));
        $q->execute([$id]);
        return (string)$q->fetchColumn();
    }
    public static function canWrite(string $role): bool {return in_array($role,['Admin','Super Admin'],true);}
    private static function rows(PDOStatement $q): array
    {
        $rows=$q->fetchAll(PDO::FETCH_ASSOC);
        foreach($rows as &$r)foreach(['id','stock','threshold','active'] as $k)$r[$k]=(int)$r[$k];
        return $rows;
    }
    public function search(string $mode,string $term): array
    {
        $conditions=[
            'find'=>'1=1','low'=>'trang_thai=1 AND ton_kho<=nguong_ton_kho',
            'available'=>'trang_thai=1 AND ton_kho>0','empty'=>'ton_kho<=0','paused'=>'trang_thai=0'
        ];
        if(!isset($conditions[$mode]))throw new DomainException('Bộ lọc không hợp lệ.');
        $where=$conditions[$mode];$args=[];
        if($term!==''){
            $escaped='%'.strtr($term,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $where.=" AND (ma_san_pham=? OR ten_san_pham LIKE ? ESCAPE '!')";
            $args=[$term,$escaped];
        }
        $q=$this->db->prepare('SELECT '.self::FIELDS.' FROM san_pham WHERE '.$where.' ORDER BY '.($mode==='low'?'ton_kho, ':'').'id_san_pham LIMIT 101');
        $q->execute($args);$rows=self::rows($q);
        return ['rows'=>array_slice($rows,0,100),'truncated'=>count($rows)>100];
    }
    public function get(int $id,bool $lock=false): array
    {
        $q=$this->db->prepare('SELECT '.self::FIELDS.' FROM san_pham WHERE id_san_pham=?'.($lock?' FOR UPDATE':''));
        $q->execute([$id]);
        $row=self::rows($q)[0]??null;
        if(!$row)throw new DomainException('Không tìm thấy sản phẩm.');
        return $row;
    }
    public function history(): array
    {
        return $this->db->query('SELECT id,product_name,admin_id,kind,source,old_stock,new_stock,old_status,new_status,reason,created_at FROM fnb_inventory_movement ORDER BY id DESC LIMIT 30')->fetchAll(PDO::FETCH_ASSOC);
    }
    public function ready(): bool
    {
        $q=$this->db->query("SELECT TABLE_NAME,ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('san_pham','fnb_inventory_movement')");
        $eng=$q->fetchAll(PDO::FETCH_KEY_PAIR);
        return ($eng['san_pham']??'')==='InnoDB' && ($eng['fnb_inventory_movement']??'')==='InnoDB';
    }
    public static function plan(array $row,string $kind,?int $qty,string $reason): array
    {
        if(!preg_match('/\A.{2,240}\z/us',$reason))throw new DomainException('Nhập lý do từ 2 đến 240 ký tự.');
        $stock=$row['stock'];$active=$row['active'];
        if($kind==='receive'||$kind==='adjust'){
            if($qty===null||$qty<($kind==='receive'?1:0)||$qty>1000000)throw new DomainException('Số lượng không hợp lệ.');
            $stock=$kind==='receive'?$stock+$qty:$qty;
        }elseif($kind==='pause'||$kind==='resume'){
            if($qty!==null)throw new DomainException('Thao tác mở/ngừng bán không nhận số lượng.');
            $active=$kind==='pause'?0:1;
        }else throw new DomainException('Thao tác không được hỗ trợ.');
        if($stock<0||$stock>2147483647)throw new DomainException('Tồn sau cập nhật nằm ngoài giới hạn.');
        if($stock===$row['stock']&&$active===$row['active'])throw new DomainException('Không có thay đổi để ghi.');
        return ['product'=>$row,'kind'=>$kind,'qty'=>$qty,'reason'=>$reason,'new_stock'=>$stock,'new_active'=>$active];
    }
    public function commit(array $draft,int $admin,string $key): array
    {
        if(!$this->ready())throw new DomainException('Cần nhập file SQL cài đặt và dùng bảng InnoDB trước khi ghi.');
        $this->db->beginTransaction();
        try{
            if(!self::canWrite($this->role($admin,true)))throw new DomainException('Tài khoản không có quyền cập nhật.');
            $before=$draft['product'];$current=$this->get($before['id'],true);
            $q=$this->db->prepare('SELECT id,new_stock,new_status FROM fnb_inventory_movement WHERE request_key=? AND admin_id=?');
            $q->execute([$key,$admin]);$existing=$q->fetch(PDO::FETCH_ASSOC);
            if($existing){$this->db->commit();return $existing;}
            if($current!==$before)throw new DomainException('Sản phẩm đã thay đổi sau khi xem trước. Hãy tạo lại bản xem trước.');
            $p=self::plan($current,$draft['kind'],$draft['qty'],$draft['reason']);
            $q=$this->db->prepare('UPDATE san_pham SET ton_kho=?,trang_thai=? WHERE id_san_pham=?');
            $q->execute([$p['new_stock'],$p['new_active'],$current['id']]);
            $q=$this->db->prepare('INSERT INTO fnb_inventory_movement (request_key,product_id,product_name,admin_id,kind,source,old_stock,new_stock,old_status,new_status,reason) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
            $q->execute([$key,$current['id'],$current['name'],$admin,$p['kind'],$draft['source'],$current['stock'],$p['new_stock'],$current['active'],$p['new_active'],$p['reason']]);
            $result=['id'=>$this->db->lastInsertId(),'new_stock'=>$p['new_stock'],'new_status'=>$p['new_active']];
            $this->db->commit();return $result;
        }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
}
