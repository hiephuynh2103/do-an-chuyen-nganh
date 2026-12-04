<?php
final class FnbAnalytics
{
    private const BASE = <<<'SQL'
WITH p AS (
 SELECT CAST(:start AS date) AS starts, CAST(:end AS date) AS ends,
        CAST(:channel AS integer) AS channel, CAST(:kind AS text) AS kind
), history AS (
 SELECT o.* FROM dw.fact_order o CROSS JOIN p
 WHERE o.ordered_at < p.ends + interval '1 day'
   AND (p.channel=-1 OR o.channel_key=p.channel)
   AND (p.kind='all' OR (p.kind='demo' AND o.is_synthetic) OR (p.kind='other' AND NOT o.is_synthetic))
), selected AS (
 SELECT h.* FROM history h CROSS JOIN p WHERE h.ordered_at>=p.starts
)
SQL;
    public static function filters(array $input): array
    {
        $zone = new DateTimeZone('Asia/Ho_Chi_Minh');
        $today = new DateTimeImmutable('today', $zone);
        $start = $input['start'] ?? $today->modify('-179 days')->format('Y-m-d');
        $end = $input['end'] ?? $today->format('Y-m-d');
        foreach ([$start, $end] as $value) {
            if (!is_string($value)) throw new InvalidArgumentException('Ngày không hợp lệ.');
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $zone);
            if (!$date || $date->format('Y-m-d') !== $value) throw new InvalidArgumentException('Ngày phải có định dạng YYYY-MM-DD và tồn tại.');
        }
        $s = new DateTimeImmutable($start, $zone); $e = new DateTimeImmutable($end, $zone);
        if ($s>$e || $e>$today || $s->diff($e)->days>365) throw new InvalidArgumentException('Chọn khoảng tối đa 366 ngày, ngày bắt đầu không sau ngày kết thúc và không chọn ngày tương lai.');
        $channel=$input['channel'] ?? '-1'; $kind=$input['kind'] ?? 'demo';
        if (!is_string($channel) || !in_array($channel,['-1','0','1','2'],true)) throw new InvalidArgumentException('Kênh bán không hợp lệ.');
        if (!is_string($kind) || !in_array($kind,['all','demo','other'],true)) throw new InvalidArgumentException('Loại dữ liệu không hợp lệ.');
        return ['start'=>$start,'end'=>$end,'channel'=>$channel,'kind'=>$kind];
    }
    private static function rows(PDO $pdo,string $sql,array $params): array
    {
        $stmt=$pdo->prepare(self::BASE . $sql);$stmt->execute($params);return $stmt->fetchAll();
    }
    public static function snapshot(PDO $pdo,array $params): array
    {
        $pdo->beginTransaction();
        try {
            $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ, READ ONLY');
            $kpi=self::rows($pdo, <<<'SQL'
SELECT count(*) AS total_orders,
 count(*) FILTER(WHERE order_status='hoan_thanh') AS completed_orders,
 count(*) FILTER(WHERE order_status='da_huy') AS cancelled_orders,
 count(*) FILTER(WHERE is_synthetic) AS demo_orders,
 COALESCE(sum(gross_item_amount-discount_amount) FILTER(WHERE order_status='hoan_thanh'),0) AS net_sales,
 COALESCE(avg(gross_item_amount-discount_amount) FILTER(WHERE order_status='hoan_thanh'),0) AS average_order,
 COALESCE(sum(discount_amount) FILTER(WHERE order_status='hoan_thanh'),0) AS discounts,
 COALESCE(sum(shipping_amount) FILTER(WHERE order_status='hoan_thanh'),0) AS shipping
FROM selected
SQL, $params)[0];
            $daily=self::rows($pdo, <<<'SQL'
SELECT day::date::text AS day,
 count(s.source_order_id) FILTER(WHERE s.order_status='hoan_thanh') AS orders,
 COALESCE(sum(s.gross_item_amount-s.discount_amount) FILTER(WHERE s.order_status='hoan_thanh'),0) AS net_sales
FROM p CROSS JOIN LATERAL generate_series(p.starts::timestamp,p.ends::timestamp,interval '1 day') day
LEFT JOIN selected s ON s.ordered_at::date=day::date GROUP BY day ORDER BY day
SQL, $params);
            $channels=self::rows($pdo, <<<'SQL'
SELECT c.channel_code,count(*) AS orders,sum(s.gross_item_amount-s.discount_amount) AS net_sales
FROM selected s JOIN dw.dim_channel c USING(channel_key)
WHERE s.order_status='hoan_thanh' GROUP BY c.channel_code ORDER BY net_sales DESC
SQL, $params);
            $products=self::rows($pdo, <<<'SQL'
SELECT i.item_key,i.item_name,i.item_type,i.category_name,
 sum(l.quantity) AS units,sum(l.line_amount) AS gross_line_sales
FROM selected s JOIN dw.fact_order_line l USING(source_order_id)
JOIN dw.dim_item i USING(item_key) WHERE s.order_status='hoan_thanh'
GROUP BY i.item_key,i.item_name,i.item_type,i.category_name ORDER BY units DESC,gross_line_sales DESC,i.item_key LIMIT 10
SQL, $params);
            $hours=self::rows($pdo, <<<'SQL'
SELECT h AS hour,count(s.source_order_id) AS orders
FROM generate_series(0,23) h LEFT JOIN selected s
ON EXTRACT(HOUR FROM s.ordered_at)::integer=h AND s.order_status='hoan_thanh'
GROUP BY h ORDER BY h
SQL, $params);
            $rfm=self::rows($pdo, <<<'SQL'
, customers AS (
 SELECT c.source_customer_id,max(s.ordered_at)::date AS last_purchase,
 (SELECT ends FROM p)-max(s.ordered_at)::date AS recency_days,
 count(*) AS frequency,sum(s.gross_item_amount-s.discount_amount) AS monetary
 FROM selected s JOIN dw.dim_customer c USING(customer_key)
 WHERE s.order_status='hoan_thanh' AND NOT c.is_guest GROUP BY c.source_customer_id
), scores AS (
 SELECT *,CASE WHEN recency_days<=7 THEN 5 WHEN recency_days<=14 THEN 4 WHEN recency_days<=30 THEN 3 WHEN recency_days<=60 THEN 2 ELSE 1 END AS r,
 CASE WHEN frequency>=15 THEN 5 WHEN frequency>=8 THEN 4 WHEN frequency>=4 THEN 3 WHEN frequency>=2 THEN 2 ELSE 1 END AS f,
 CASE WHEN monetary>=5000000 THEN 5 WHEN monetary>=2000000 THEN 4 WHEN monetary>=1000000 THEN 3 WHEN monetary>=300000 THEN 2 ELSE 1 END AS m
 FROM customers
)
SELECT *,CASE WHEN recency_days>60 AND frequency>=2 THEN 'reconnect'
 WHEN r>=4 AND f>=4 AND m>=4 THEN 'high_value'
 WHEN frequency=1 AND recency_days<=30 THEN 'new_recent'
 WHEN frequency>=4 AND recency_days<=30 THEN 'regular'
 WHEN frequency=1 THEN 'once' ELSE 'developing' END AS segment
FROM scores ORDER BY monetary DESC,source_customer_id
SQL, $params);
            $cohorts=self::rows($pdo, <<<'SQL'
, firsts AS (
 SELECT h.customer_key,min(h.ordered_at) AS first_at
 FROM history h JOIN dw.dim_customer c USING(customer_key)
 WHERE h.order_status='hoan_thanh' AND NOT c.is_guest GROUP BY h.customer_key
), eligible AS (
 SELECT f.*,date_trunc('month',f.first_at)::date AS cohort_month
 FROM firsts f CROSS JOIN p WHERE f.first_at>=p.starts
), sizes AS (
 SELECT cohort_month,count(*) AS customers FROM eligible GROUP BY cohort_month
), activity AS (
 SELECT DISTINCT e.cohort_month,e.customer_key,
 (EXTRACT(YEAR FROM h.ordered_at)::integer-EXTRACT(YEAR FROM e.first_at)::integer)*12
 + EXTRACT(MONTH FROM h.ordered_at)::integer-EXTRACT(MONTH FROM e.first_at)::integer AS month_index
 FROM eligible e JOIN history h USING(customer_key) WHERE h.order_status='hoan_thanh'
)
SELECT a.cohort_month::text,a.month_index,count(*) AS active_customers,s.customers AS cohort_size,
 round(100.0*count(*)/s.customers,1) AS retention_pct
FROM activity a JOIN sizes s USING(cohort_month)
GROUP BY a.cohort_month,a.month_index,s.customers ORDER BY a.cohort_month,a.month_index
SQL, $params);
            $vouchers=self::rows($pdo, <<<'SQL'
SELECT voucher_source_id,count(*) AS orders,sum(discount_amount) AS discounts,
 avg(gross_item_amount-discount_amount) AS average_net_order
FROM selected WHERE order_status='hoan_thanh' AND voucher_source_id IS NOT NULL
GROUP BY voucher_source_id ORDER BY orders DESC,voucher_source_id LIMIT 10
SQL, $params);
            $state=$pdo->query("SELECT watermark::text,EXTRACT(EPOCH FROM updated_at) AS updated_epoch FROM ops.pipeline_state WHERE pipeline_name='fnb_orders_v1'")->fetch();
            $pdo->commit();
            return ['ok'=>true,'filters'=>$params,'kpi'=>$kpi,'daily'=>$daily,'channels'=>$channels,
                'products'=>$products,'hours'=>$hours,'rfm'=>$rfm,'cohorts'=>$cohorts,'vouchers'=>$vouchers,'state'=>$state?:null];
        } catch(Throwable $e) {
            if($pdo->inTransaction())$pdo->rollBack();throw $e;
        }
    }
}
