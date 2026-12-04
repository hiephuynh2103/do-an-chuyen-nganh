<?php
final class BusinessEvidence
{
    public static function fingerprint(array $snapshot):string
    {
        $stable=[];foreach(['filters','kpi','daily','channels','products','hours','rfm','cohorts','vouchers'] as $key)$stable[$key]=$snapshot[$key]??null;
        return hash('sha256',json_encode($stable,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
    }
    public static function build(array $snapshot):array
    {
        $facts=[];
        $add=function(string $label,$value,string $unit,string $view='overview',string $segment='all')use(&$facts):string{
            $id=sprintf('F%03d',count($facts)+1);
            $display=$unit==='text'?(string)$value:number_format((float)$value,$unit==='%'?1:0,',','.') . ($unit==='VND'?'đ':($unit==='%'?'%':($unit?' '.$unit:'')));
            $facts[$id]=['id'=>$id,'label'=>$label,'value'=>(string)$value,'display'=>$display,'view'=>$view,'segment'=>$segment];return $id;
        };
        $k=$snapshot['kpi'];
        $add('Tổng đơn tiếp nhận trong kỳ',$k['total_orders'],'đơn');
        $add('Đơn hoàn thành',$k['completed_orders'],'đơn');
        $add('Doanh số món thuần của đơn hoàn thành',$k['net_sales'],'VND');
        $add('Giá trị đơn thuần trung bình',$k['average_order'],'VND');
        $add('Đơn đã hủy',$k['cancelled_orders'],'đơn');
        if((int)$k['total_orders']>0)$add('Tỷ lệ đơn hủy trong tổng đơn tiếp nhận',100*(int)$k['cancelled_orders']/(int)$k['total_orders'],'%');
        $add('Đơn được gắn nhãn mô phỏng',$k['demo_orders'],'đơn');
        $add('Tổng giảm giá trên đơn hoàn thành',$k['discounts'],'VND');
        $members=count($snapshot['rfm']);$repeat=count(array_filter($snapshot['rfm'],fn($c)=>(int)$c['frequency']>=2));
        $add('Khách có định danh có đơn hoàn thành trong kỳ',$members,'khách','customers');
        $add('Khách có ít nhất hai đơn hoàn thành trong kỳ',$repeat,'khách','customers');
        if($members>0)$add('Tỷ lệ khách mua ít nhất hai đơn trong kỳ',100*$repeat/$members,'%','customers');
        $names=['high_value'=>'Giá trị cao','regular'=>'Thường xuyên','new_recent'=>'Mới mua gần đây','reconnect'=>'Cần tái kết nối','once'=>'Mua một lần','developing'=>'Đang phát triển'];
        foreach($names as $key=>$name)$add('Số khách nhóm '.$name,count(array_filter($snapshot['rfm'],fn($c)=>$c['segment']===$key)),'khách','customers',$key);
        foreach($snapshot['channels'] as $row){
            $name=['web'=>'Web','pos'=>'POS','unknown'=>'Chưa xác định'][$row['channel_code']]??'Chưa xác định';
            $add('Doanh số món thuần kênh '.$name,$row['net_sales'],'VND');
            $add('Đơn hoàn thành kênh '.$name,$row['orders'],'đơn');
            if((float)$k['net_sales']>0)$add('Tỷ trọng doanh số món thuần kênh '.$name,100*(float)$row['net_sales']/(float)$k['net_sales'],'%');
        }
        foreach(array_slice($snapshot['products'],0,5) as $index=>$row){
            $add('Tên món đứng hạng '.($index+1).' theo số lượng',$row['item_name'],'text');
            $add('Số lượng bán của món đứng hạng '.($index+1),$row['units'],'suất/phần');
            $add('Doanh số dòng trước phân bổ giảm giá của món đứng hạng '.($index+1),$row['gross_line_sales'],'VND');
        }
        $hours=$snapshot['hours'];usort($hours,fn($a,$b)=>(int)$b['orders']<=>(int)$a['orders'] ?: (int)$a['hour']<=>(int)$b['hour']);
        if($hours && (int)$hours[0]['orders']>0){
            $add('Khung giờ đứng đầu theo số đơn hoàn thành được đặt',str_pad((string)$hours[0]['hour'],2,'0',STR_PAD_LEFT).':00','text');
            $add('Số đơn hoàn thành được đặt trong khung giờ đứng đầu',$hours[0]['orders'],'đơn');
        }
        // Daily extrema are computed by code, not invented by the language model.
        $days=$snapshot['daily'];usort($days,fn($a,$b)=>(float)$b['net_sales']<=>(float)$a['net_sales'] ?: strcmp($a['day'],$b['day']));
        if($days && (float)$days[0]['net_sales']>0){$add('Ngày có doanh số món thuần cao nhất',$days[0]['day'],'text');$add('Doanh số món thuần của ngày cao nhất',$days[0]['net_sales'],'VND');}
        // Bound context size. The full cohort matrix remains in the source report.
        $cohortCount=0;
        foreach($snapshot['cohorts'] as $row){
            if((int)$row['month_index']!==1||$cohortCount>=6)continue;
            $name=substr($row['cohort_month'],0,7);
            $add('Tỷ lệ quay lại tháng kế tiếp của cohort '.$name,$row['retention_pct'],'%','cohorts');
            $add('Số khách quay lại tháng kế tiếp của cohort '.$name,$row['active_customers'],'khách','cohorts');
            $add('Quy mô cohort '.$name,$row['cohort_size'],'khách','cohorts');$cohortCount++;
        }
        return ['filters'=>$snapshot['filters'],'watermark'=>$snapshot['state']['watermark']??null,
            'generated_at'=>(new DateTimeImmutable('now',new DateTimeZone('Asia/Ho_Chi_Minh')))->format(DATE_ATOM),
            'contains_synthetic'=>(int)$k['demo_orders']>0,'facts'=>$facts,
            'definitions'=>[
                'net_sales'=>'tong_tien - giam_gia trên đơn hoan_thanh; không gồm phí giao; không phải lợi nhuận hoặc tiền đã thu.',
                'rfm'=>'R/F/M tính trong khoảng ngày và kênh đang lọc; recency tại ngày kết thúc. Điểm/ngưỡng là quy tắc nghiệp vụ, không dự đoán churn.',
                'cohort'=>'Lần mua đầu ghi nhận trong lịch sử kho phù hợp bộ lọc. Tháng cuối có thể chưa đủ kỳ. Chỉ gửi một số cohort có hoạt động ở tháng kế tiếp.',
                'missing'=>'Không có giá vốn, thời gian phục vụ, hiệu quả nhân viên, dữ liệu lượt xem/chuyển đổi hoặc thử nghiệm nhân quả. Chưa có phép so sánh với kỳ trước trong gói căn cứ này.',
                'privacy'=>'Không gửi danh sách khách, ID khách, email, số điện thoại hoặc địa chỉ; chỉ gửi chỉ số tổng hợp và tên món.'
            ]];
    }

    public static function schema(array $evidence):array
    {
        $refs=['type'=>'array','items'=>['type'=>'string','enum'=>array_keys($evidence['facts'])],'maxItems'=>12];
        $block=['type'=>'object','properties'=>['text'=>['type'=>'string'],'evidence_ids'=>$refs],
            'required'=>['text','evidence_ids'],'additionalProperties'=>false];
        return ['type'=>'object','properties'=>[
            'schema_version'=>['type'=>'string','enum'=>['fnb_dialogue_v3']],
            'status'=>['type'=>'string','enum'=>['answered','insufficient_data','out_of_scope']],
            'answer'=>['type'=>'string'],'evidence_ids'=>$refs,
            'observations'=>['type'=>'array','items'=>$block,'maxItems'=>5],
            'actions'=>['type'=>'array','items'=>$block,'maxItems'=>5]
        ],'required'=>['schema_version','status','answer','evidence_ids','observations','actions'],'additionalProperties'=>false];
    }
    private static function keys(array $value,array $expected):void
    {
        if(count($value)!==count($expected)||array_diff(array_keys($value),$expected)||array_diff($expected,array_keys($value)))throw new RuntimeException('ai_invalid_output');
    }
    private static function refs($refs,array $facts):array
    {
        if(!is_array($refs)||array_keys($refs)!==array_keys(array_values($refs))||count($refs)>12)throw new RuntimeException('ai_invalid_output');
        foreach($refs as $id)if(!is_string($id)||!isset($facts[$id]))throw new RuntimeException('ai_invalid_output');
        return array_values(array_unique($refs));
    }
    private static function prose($text,array $refs,array $facts,array &$used):string
    {
        if(!is_string($text)||trim($text)===''||strlen($text)>12000)throw new RuntimeException('ai_invalid_output');
        // Every inserted value carries its own metric label, rather than a bare number.
        $plain=preg_replace('/\[\[(F[0-9]{3,})\]\]/u','',$text);
        if($plain===null||preg_match('/\p{N}|[<>\[\]{}]/u',$plain))throw new RuntimeException('ai_invalid_output');
        $text=preg_replace_callback('/\[\[(F[0-9]{3,})\]\]/u',function($m)use($refs,$facts,&$used){
            $id=$m[1];if(!isset($facts[$id])||!in_array($id,$refs,true))throw new RuntimeException('ai_invalid_output');
            $used[]=$id;return '('.$facts[$id]['label'].': '.$facts[$id]['display'].')';
        },trim($text));
        foreach($refs as $id)$used[]=$id;
        return $text;
    }
    public static function validate(array $plan,array $evidence):array
    {
        self::keys($plan,['schema_version','status','answer','evidence_ids','observations','actions']);
        if($plan['schema_version']!=='fnb_dialogue_v3'||!in_array($plan['status'],['answered','insufficient_data','out_of_scope'],true))throw new RuntimeException('ai_invalid_output');
        $facts=$evidence['facts'];$used=[];$status=$plan['status'];
        $refs=self::refs($plan['evidence_ids'],$facts);
        $answer=self::prose($plan['answer'],$refs,$facts,$used);
        $blocks=[];
        foreach(['observations','actions'] as $kind){
            $rows=$plan[$kind];if(!is_array($rows)||array_keys($rows)!==array_keys(array_values($rows))||count($rows)>5)throw new RuntimeException('ai_invalid_output');
            $blocks[$kind]=[];
            foreach($rows as $row){
                if(!is_array($row))throw new RuntimeException('ai_invalid_output');
                self::keys($row,['text','evidence_ids']);$ids=self::refs($row['evidence_ids'],$facts);
                $text=self::prose($row['text'],$ids,$facts,$used);
                if($kind==='observations'&&!$ids)throw new RuntimeException('ai_invalid_output');
                $primary=$ids?$facts[$ids[0]]:null;
                $blocks[$kind][]=['text'=>($kind==='actions'?'Đề xuất: ':'Nhận định AI: ').$text,
                    'evidence_ids'=>$ids,'view'=>$primary['view']??'overview','segment'=>$primary['segment']??'all'];
            }
        }
        if($status==='answered'&&!$used)throw new RuntimeException('ai_invalid_output');
        if($status==='out_of_scope'&&($plan['actions']||$plan['observations']))throw new RuntimeException('ai_invalid_output');
        $limits=[
            'Đề xuất: Các chiến lược và khuyến nghị do AI tạo để tham khảo, chưa được kiểm chứng hiệu quả; người quản lý cần đối chiếu và quyết định trước khi áp dụng.',
            'Số liệu trích dẫn được chèn từ báo cáo kèm tên chỉ số. Hệ thống kiểm tra mã căn cứ và định dạng, không bảo đảm mọi suy luận của AI đều đúng.',
            'Chỉ phân tích dữ liệu theo bộ lọc hiện tại. Chưa có giá vốn, tồn kho, lợi nhuận, so sánh kỳ trước hoặc bằng chứng nhân quả. Mục tiêu thử nghiệm là đề xuất, không phải dự báo.',
            'RFM tính trong kỳ; cohort phụ thuộc lịch sử kho và thời gian quan sát. Doanh số dòng món chưa phân bổ giảm giá cấp đơn.'
        ];
        if($evidence['contains_synthetic'])$limits[]='Có dữ liệu mô phỏng, chỉ dùng minh họa và kiểm thử.';
        return ['status'=>$status==='answered'?'answered':'insufficient_data',
            'answer'=>'Nhận định / Đề xuất của AI (tham khảo): '.$answer,
            'evidence_ids'=>array_values(array_unique($used)),
            'observations'=>$blocks['observations'],'actions'=>$blocks['actions'],'limitations'=>$limits,
            'evidence'=>array_values(array_intersect_key($facts,array_flip(array_unique($used))))];
    }
}
