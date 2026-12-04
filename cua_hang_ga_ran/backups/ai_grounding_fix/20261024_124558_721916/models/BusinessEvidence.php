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
        $ids=array_keys($evidence['facts']);
        $refs=['type'=>'array','items'=>['type'=>'string','enum'=>$ids]];
        $block=['type'=>'object','properties'=>[
            'text'=>['type'=>'string'],'evidence_ids'=>$refs,
            'view'=>['type'=>'string','enum'=>['overview','customers','cohorts']],
            'segment'=>['type'=>'string','enum'=>['all','high_value','regular','new_recent','reconnect','once','developing']]],
            'required'=>['text','evidence_ids','view','segment'],'additionalProperties'=>false];
        return ['type'=>'object','properties'=>[
            'status'=>['type'=>'string','enum'=>['answered','insufficient_data']],
            'answer'=>['type'=>'string'],'evidence_ids'=>$refs,
            'observations'=>['type'=>'array','items'=>$block],
            'actions'=>['type'=>'array','items'=>$block],
            'limitations'=>['type'=>'array','items'=>['type'=>'string']]],
            'required'=>['status','answer','evidence_ids','observations','actions','limitations'],'additionalProperties'=>false];
    }
    private static function resolve(string $text,array $refs,array $facts):string
    {
        if(strlen($text)>7000)throw new RuntimeException('ai_invalid_output');
        foreach($refs as $id)if(!is_string($id)||!isset($facts[$id]))throw new RuntimeException('ai_invalid_output');
        $plain=preg_replace('/\{\{F\d{3}\}\}/u','',$text);
        // Numeric claims must come from backend-owned markers, not model arithmetic.
        if(preg_match('/\p{N}/u',$plain)||str_contains($plain,'{{')||str_contains($plain,'}}'))throw new RuntimeException('ai_invalid_output');
        return preg_replace_callback('/\{\{(F\d{3})\}\}/u',function($m)use($refs,$facts){
            if(!isset($facts[$m[1]])||!in_array($m[1],$refs,true))throw new RuntimeException('ai_invalid_output');
            return $facts[$m[1]]['display'];
        },$text);
    }
    public static function validate(array $output,array $evidence):array
    {
        if(array_diff(array_keys($output),['status','answer','evidence_ids','observations','actions','limitations']))throw new RuntimeException('ai_invalid_output');
        foreach(['status','answer','evidence_ids','observations','actions','limitations'] as $key)if(!array_key_exists($key,$output))throw new RuntimeException('ai_invalid_output');
        if(!in_array($output['status'],['answered','insufficient_data'],true)||!is_string($output['answer'])||!is_array($output['evidence_ids']))throw new RuntimeException('ai_invalid_output');
        if(!is_array($output['observations'])||count($output['observations'])>5||!is_array($output['actions'])||count($output['actions'])>3||!is_array($output['limitations'])||count($output['limitations'])>6)throw new RuntimeException('ai_invalid_output');
        $used=$output['evidence_ids'];
        $output['answer']=self::resolve($output['answer'],$output['evidence_ids'],$evidence['facts']);
        foreach(['observations','actions'] as $group){
            foreach($output[$group] as &$block){
                if(!is_array($block)||!isset($block['text'],$block['evidence_ids'],$block['view'],$block['segment'])||!is_string($block['text'])||!is_array($block['evidence_ids'])||!$block['evidence_ids']||!in_array($block['view'],['overview','customers','cohorts'],true)||!in_array($block['segment'],['all','high_value','regular','new_recent','reconnect','once','developing'],true))throw new RuntimeException('ai_invalid_output');
                $block['text']=self::resolve($block['text'],$block['evidence_ids'],$evidence['facts']);
                $primary=$evidence['facts'][$block['evidence_ids'][0]];
                $block['view']=$primary['view'];$block['segment']=$primary['segment'];
                $used=array_merge($used,$block['evidence_ids']);
            }unset($block);
        }
        foreach($output['limitations'] as &$limitation){if(!is_string($limitation))throw new RuntimeException('ai_invalid_output');$limitation=self::resolve($limitation,[],$evidence['facts']);}unset($limitation);
        if($output['status']==='answered'&&!$used)throw new RuntimeException('ai_invalid_output');
        $output['evidence']=array_values(array_intersect_key($evidence['facts'],array_flip(array_unique($used))));
        return $output;
    }
}
