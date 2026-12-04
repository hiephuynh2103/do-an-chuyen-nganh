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
    private static function factId(array $evidence,string $label):?string
    {
        foreach($evidence['facts'] as $id=>$fact)if($fact['label']===$label)return $id;
        return null;
    }
    public static function actions(array $evidence):array
    {
        $catalog=[];
        $add=function(string $code,string $text,array $labels)use(&$catalog,$evidence):void{
            $ids=[];foreach($labels as $label){$id=self::factId($evidence,$label);if($id===null)return;$ids[]=$id;}
            $catalog[$code]=['code'=>$code,'text'=>$text,'evidence_ids'=>$ids];
        };
        $nonzero=function(string $label)use($evidence):bool{$id=self::factId($evidence,$label);return $id!==null&&(float)$evidence['facts'][$id]['value']>0;};
        if($nonzero('Số khách nhóm Cần tái kết nối'))$add('review_reconnect','Xem lịch sử nhóm cần tái kết nối và cân nhắc một chiến dịch thử nghiệm. Chưa tự gửi khuyến mại.',['Số khách nhóm Cần tái kết nối']);
        if($nonzero('Số khách nhóm Giá trị cao'))$add('review_high_value','Xem nhu cầu của nhóm giá trị cao để cân nhắc chăm sóc phù hợp.',['Số khách nhóm Giá trị cao']);
        if($nonzero('Số lượng bán của món đứng hạng 1'))$add('review_top_item','Kiểm tra khả năng chuẩn bị món bán nhiều. Cần đối chiếu giá vốn và tồn kho trước khi điều chỉnh thực đơn.',['Tên món đứng hạng 1 theo số lượng','Số lượng bán của món đứng hạng 1']);
        if($nonzero('Số đơn hoàn thành được đặt trong khung giờ đứng đầu'))$add('review_peak_hour','Đối chiếu giờ đặt nhiều đơn với tình hình phục vụ thực tế trước khi cân nhắc bố trí nhân sự.',['Khung giờ đứng đầu theo số đơn hoàn thành được đặt','Số đơn hoàn thành được đặt trong khung giờ đứng đầu']);
        if($nonzero('Tổng giảm giá trên đơn hoàn thành'))$add('review_discounts','Đối chiếu các chương trình giảm giá đang dùng. Số liệu hiện tại chưa chứng minh hiệu quả nhân quả của khuyến mại.',['Tổng giảm giá trên đơn hoàn thành']);
        $channelLabels=[];foreach($evidence['facts'] as $fact)if(str_starts_with($fact['label'],'Doanh số món thuần kênh '))$channelLabels[]=$fact['label'];
        if(count($channelLabels)>1)$add('review_channels','So sánh các kênh trong cùng phạm vi; cần thêm chi phí từng kênh để đánh giá lợi nhuận.',$channelLabels);
        foreach($evidence['facts'] as $fact){
            if(str_starts_with($fact['label'],'Tỷ lệ quay lại tháng kế tiếp của cohort ')){
                $add('review_cohorts','Đối chiếu những cohort đã đủ kỳ quan sát. Tránh so tháng đang diễn ra với tháng đã kết thúc mà bỏ qua thời gian quan sát.',[$fact['label']]);break;
            }
        }
        $repeatLabel='Tỷ lệ khách mua ít nhất hai đơn trong kỳ';
        if(self::factId($evidence,$repeatLabel)!==null)$add('review_repeat','Theo dõi nhóm khách mua lặp trong các kỳ có cách lọc tương đương. Đây chưa phải tỷ lệ chuyển đổi.',['Khách có định danh có đơn hoàn thành trong kỳ',$repeatLabel]);
        // A fixed suggestion is shown only with the actual source fact as its context.
        $add('collect_costs','Bổ sung dữ liệu giá vốn và chi phí trước khi đánh giá lợi nhuận.',['Doanh số món thuần của đơn hoàn thành']);
        $add('review_scope','Kiểm tra khoảng ngày, kênh, loại dữ liệu và trạng thái đơn khi đối chiếu báo cáo.',['Tổng đơn tiếp nhận trong kỳ']);
        return $catalog;
    }
    public static function schema(array $evidence):array
    {
        return ['type'=>'object','properties'=>[
            'schema_version'=>['type'=>'string','enum'=>['fnb_plan_v2']],
            'status'=>['type'=>'string','enum'=>['answered','insufficient_data','out_of_scope']],
            'focus'=>['type'=>'string','enum'=>['overview','channels','products','customers','cohorts','hours','discounts']],
            'fact_ids'=>['type'=>'array','items'=>['type'=>'string','enum'=>array_keys($evidence['facts'])],'maxItems'=>4],
            'action_codes'=>['type'=>'array','items'=>['type'=>'string','enum'=>array_keys(self::actions($evidence))],'maxItems'=>2]
        ],'required'=>['schema_version','status','focus','fact_ids','action_codes'],'additionalProperties'=>false];
    }
    public static function validate(array $plan,array $evidence):array
    {
        $keys=['schema_version','status','focus','fact_ids','action_codes'];
        if(count($plan)!==count($keys)||array_diff(array_keys($plan),$keys)||array_diff($keys,array_keys($plan)))throw new RuntimeException('ai_invalid_output');
        if($plan['schema_version']!=='fnb_plan_v2'||!in_array($plan['status'],['answered','insufficient_data','out_of_scope'],true)||!in_array($plan['focus'],['overview','channels','products','customers','cohorts','hours','discounts'],true))throw new RuntimeException('ai_invalid_output');
        if(!is_array($plan['fact_ids'])||(array_keys($plan['fact_ids'])!==array_keys(array_values($plan['fact_ids'])))||count($plan['fact_ids'])>4||!is_array($plan['action_codes'])||(array_keys($plan['action_codes'])!==array_keys(array_values($plan['action_codes'])))||count($plan['action_codes'])>2)throw new RuntimeException('ai_invalid_output');
        $facts=$evidence['facts'];$catalog=self::actions($evidence);
        foreach($plan['fact_ids'] as $id)if(!is_string($id)||!isset($facts[$id]))throw new RuntimeException('ai_invalid_output');
        foreach($plan['action_codes'] as $code)if(!is_string($code)||!isset($catalog[$code]))throw new RuntimeException('ai_invalid_output');
        if($plan['status']==='answered'&&!$plan['fact_ids'])throw new RuntimeException('ai_invalid_output');
        $used=[];
        $line=function(string $id)use($facts,&$used):string{$used[]=$id;return $facts[$id]['label'].': '.$facts[$id]['display'].'.';};
        $core=[];foreach(['Tổng đơn tiếp nhận trong kỳ','Đơn hoàn thành','Doanh số món thuần của đơn hoàn thành','Giá trị đơn thuần trung bình'] as $label){$id=self::factId($evidence,$label);if($id!==null)$core[]=$line($id);}
        $f=$evidence['filters'];
        $channelNames=['-1'=>'tất cả kênh','0'=>'kênh chưa xác định','1'=>'kênh Web','2'=>'kênh POS'];
        $kindNames=['demo'=>'dữ liệu mô phỏng','other'=>'dữ liệu chưa gắn nhãn demo','all'=>'tất cả loại dữ liệu'];
        $scope='Phạm vi từ '.$f['start'].' đến '.$f['end'].', '.($channelNames[(string)$f['channel']]??'kênh đã lọc').', '.($kindNames[$f['kind']]??'loại dữ liệu đã lọc').'. ';
        $status=$plan['status'];
        $prefix=$status==='insufficient_data'?'Dữ liệu đang có chưa đủ để trả lời đầy đủ câu hỏi. ':($status==='out_of_scope'?'Câu hỏi nằm ngoài phạm vi báo cáo được hỗ trợ. ':'');
        $answer=$prefix.$scope.implode(' ',$core);
        $observations=[];
        // Model chooses what to highlight. Backend owns every factual sentence, including its unit.
        if($status!=='out_of_scope')foreach(array_unique($plan['fact_ids']) as $id){
            $fact=$facts[$id];$observations[]=['text'=>$line($id),'evidence_ids'=>[$id],'view'=>$fact['view'],'segment'=>$fact['segment']];
        }
        $actions=[];
        if($status!=='out_of_scope')foreach(array_unique($plan['action_codes']) as $code){
            $action=$catalog[$code];$refs=$action['evidence_ids'];$primary=$facts[$refs[0]];$context=[];
            foreach($refs as $id)$context[]=$line($id);
            $actions[]=['text'=>$action['text'].' Căn cứ: '.implode(' ',$context),'evidence_ids'=>$refs,'view'=>$primary['view'],'segment'=>$primary['segment']];
        }
        $limits=[
            'Phần số liệu do backend dựng từ báo cáo. AI chọn dữ kiện cần chú ý và hành động trong danh mục được phép; không viết số liệu hoặc diễn giải định lượng tự do.',
            'Chỉ có dữ liệu trong phạm vi đang lọc. Chưa có giá vốn, lợi nhuận, so sánh kỳ trước hoặc bằng chứng nhân quả.',
            'Tiền dòng món bán chạy tính trước phân bổ giảm giá cấp đơn. RFM tính trong kỳ; cohort phụ thuộc lịch sử kho và thời gian quan sát.'
        ];
        if($evidence['contains_synthetic'])$limits[]='Có dữ liệu mô phỏng, chỉ dùng minh họa và kiểm thử.';
        return ['status'=>$status==='answered'?'answered':'insufficient_data','answer'=>$answer,'evidence_ids'=>array_values(array_unique($used)),
            'observations'=>$observations,'actions'=>$actions,'limitations'=>$limits,
            'evidence'=>array_values(array_intersect_key($facts,array_flip(array_unique($used))))];
    }
}
