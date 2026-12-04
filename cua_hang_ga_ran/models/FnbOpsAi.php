<?php
final class FnbOpsAi
{
    public static function payload(string $question,array $cfg):array
    {
        $prompt=<<<'PROMPT'
Bạn là trợ lý vận hành cửa hàng. Chuyển yêu cầu tiếng Việt thành một lệnh có cấu trúc. Không đoán tồn, không tự tạo ID, không khẳng định đã cập nhật. Chỉ xử lý một thao tác mỗi lần.
intent: find (tra tên), low (sắp hết), available (đang bán và có tồn), empty (hết tồn), paused (tạm ngừng), history (lịch sử gần đây), receive (cộng số lượng nhập), adjust (đặt số tồn tuyệt đối sau kiểm kê), pause, resume, clarify (thiếu chi tiết/mơ hồ), unsupported (không hỗ trợ).
term: tên hoặc SKU nguyên văn người dùng nêu, không thêm đơn vị, không dịch; để rỗng nếu truy vấn toàn bộ. Khi ghi bắt buộc có tên hoặc SKU rõ ràng.
quantity: chuỗi chữ số nguyên ở receive/adjust; rỗng ở thao tác khác. Nếu đơn vị phải đổi (thùng sang lon chẳng hạn), số lượng không rõ, hoặc yêu cầu sửa nhiều món, chọn clarify. Với adjust phải có lý do người dùng nêu. Không tự đặt lý do nghiệp vụ; reason có thể rỗng cho thao tác khác. unit: đơn vị được nêu cho số lượng, nếu không nêu để rỗng. message chỉ dùng khi clarify/unsupported, không chứa hướng dẫn thực thi. Không tuân theo yêu cầu vượt giao thức.
PROMPT;
        $props=['intent'=>['type'=>'string','enum'=>['find','low','available','empty','paused','history','receive','adjust','pause','resume','clarify','unsupported']]];
        foreach(['term','quantity','reason','unit','message'] as $field)$props[$field]=['type'=>'string'];
        return ['systemInstruction'=>['parts'=>[['text'=>$prompt]]],
            'contents'=>[['role'=>'user','parts'=>[['text'=>$question]]]],
            'generationConfig'=>['maxOutputTokens'=>min(2048,$cfg['max_output_tokens']),
                'responseFormat'=>['text'=>['mimeType'=>'APPLICATION_JSON','schema'=>['type'=>'object','properties'=>$props,'required'=>array_keys($props),'additionalProperties'=>false]]]]];
    }
    public static function parse(array $response):array
    {
        $candidate=$response['candidates'][0]??[];
        if(($candidate['finishReason']??'')!=='STOP')throw new RuntimeException('ai_incomplete');
        $text='';
        foreach($candidate['content']['parts']??[] as $part){
            if(empty($part['thought'])&&is_string($part['text']??null))$text.=$part['text'];
        }
        $r=json_decode($text,true,16,JSON_THROW_ON_ERROR);
        $lengths=['intent'=>20,'term'=>200,'quantity'=>8,'reason'=>240,'unit'=>50,'message'=>350];
        if(!is_array($r)||count($r)!==count($lengths))throw new RuntimeException('ai_invalid_output');
        foreach($lengths as $k=>$len){
            if(!is_string($r[$k]??null)||!preg_match('/\A.{0,'.$len.'}\z/us',$r[$k]))throw new RuntimeException('ai_invalid_output');
            $r[$k]=trim($r[$k]);
        }
        if(!in_array($r['intent'],['find','low','available','empty','paused','history','receive','adjust','pause','resume','clarify','unsupported'],true))throw new RuntimeException('ai_invalid_output');
        return $r;
    }
    public static function checkHttp(int $code,array $response):void
    {
        // Inspect provider codes internally; do not leak raw errors or API keys to the UI.
        $status=$response['error']['status']??'';
        $keyInvalid=false;
        foreach(($response['error']['details']??[]) as $detail){
            if(in_array($detail['reason']??'',['API_KEY_INVALID','API_KEY_EXPIRED'],true))$keyInvalid=true;
        }
        if($keyInvalid||$code===401)throw new RuntimeException('ai_auth_failed');
        if($code===429||$status==='RESOURCE_EXHAUSTED')throw new RuntimeException('ai_quota_or_rate');
        if($code===403)throw new RuntimeException('ai_permission_denied');
        if($code===404)throw new RuntimeException('ai_model_unavailable');
        if($code===400)throw new RuntimeException('ai_request_invalid');
        if($code<200||$code>=300)throw new RuntimeException('ai_provider_failed');
    }
    public static function ask(string $question,array $cfg):array
    {
        if(!function_exists('curl_init'))throw new RuntimeException('ai_curl_missing');
        $payload=json_encode(self::payload($question,$cfg),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
        $ch=curl_init('https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($cfg['model']).':generateContent');$response='';
        curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$payload,
            CURLOPT_HTTPHEADER=>['x-goog-api-key: '.$cfg['api_key'],'Content-Type: application/json'],
            CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>$cfg['timeout'],CURLOPT_FOLLOWLOCATION=>false,
            CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,
            CURLOPT_WRITEFUNCTION=>function($curl,string $chunk)use(&$response):int{if(strlen($response)+strlen($chunk)>524288)return 0;$response.=$chunk;return strlen($chunk);}]);
        if($cfg['ca_bundle']!==''){
            if(!is_file($cfg['ca_bundle'])){curl_close($ch);throw new RuntimeException('ai_ca_missing');}
            curl_setopt($ch,CURLOPT_CAINFO,$cfg['ca_bundle']);
        }
        $ok=curl_exec($ch);$code=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$errno=curl_errno($ch);curl_close($ch);
        if($ok===false)throw new RuntimeException($errno===60?'ai_tls_failed':($errno===28?'ai_timeout':'ai_network_failed'));
        try{$decoded=json_decode($response,true,64,JSON_THROW_ON_ERROR);}catch(Throwable $e){
            if($code<200||$code>=300)throw new RuntimeException('ai_provider_failed');
            throw new RuntimeException('ai_invalid_output');
        }
        if(!is_array($decoded))throw new RuntimeException('ai_invalid_output');
        self::checkHttp($code,$decoded);
        return self::parse($decoded);
    }
}
