<?php
final class PipelineMonitor
{
    public static function snapshot(PDO $pdo): array
    {
        $pdo->beginTransaction();
        try {
            $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ, READ ONLY');
            $now = (float)$pdo->query('SELECT EXTRACT(EPOCH FROM now())')->fetchColumn();
            $stats = $pdo->query("SELECT count(*) AS orders,
                count(*) FILTER (WHERE is_synthetic) AS synthetic_orders,
                count(*) FILTER (WHERE NOT is_synthetic) AS other_orders,
                count(*) FILTER (WHERE order_status='hoan_thanh') AS completed_orders,
                COALESCE(sum(gross_item_amount-discount_amount) FILTER (WHERE order_status='hoan_thanh'),0) AS net_item_sales
                FROM dw.fact_order")->fetch();
            $stats['lines'] = $pdo->query('SELECT count(*) FROM dw.fact_order_line')->fetchColumn();
            $runs = $pdo->query("SELECT batch_id,status,extracted_orders,error_message,
                EXTRACT(EPOCH FROM started_at) AS started_epoch,
                EXTRACT(EPOCH FROM finished_at) AS finished_epoch,
                EXTRACT(EPOCH FROM (COALESCE(finished_at,now())-started_at)) AS duration_seconds,
                watermark_before::text,watermark_after::text
                FROM ops.pipeline_run ORDER BY started_at DESC LIMIT 20")->fetchAll();
            $state = $pdo->query("SELECT pipeline_name,source_identity,watermark::text,
                EXTRACT(EPOCH FROM updated_at) AS updated_epoch
                FROM ops.pipeline_state WHERE pipeline_name='fnb_orders_v1'")->fetch();
            $health = $pdo->query("SELECT count(*) AS total,
                count(*) FILTER (WHERE status='success') AS success,
                count(*) FILTER (WHERE status='failed') AS failed,
                round(avg(EXTRACT(EPOCH FROM (finished_at-started_at))) FILTER (WHERE status='success'),3) AS avg_seconds
                FROM ops.pipeline_run WHERE started_at >= now()-interval '24 hours'")->fetch();
            $issues = $pdo->query("SELECT issue_id,batch_id,source_order_id,issue_code,message,
                EXTRACT(EPOCH FROM detected_at) AS detected_epoch
                FROM ops.quality_issue ORDER BY issue_id DESC LIMIT 20")->fetchAll();
            $recent = $pdo->query("SELECT o.source_order_id,o.order_status,o.payable_amount,
                o.ordered_at::text,o.source_updated_at::text,c.channel_code,o.is_synthetic
                FROM dw.fact_order o JOIN dw.dim_channel c USING(channel_key)
                ORDER BY o.source_updated_at DESC,o.source_order_id DESC LIMIT 10")->fetchAll();
            $lastBatch = $runs[0]['batch_id'] ?? null;
            $lastRaw = ['snapshots'=>0, 'lines'=>0];
            if ($lastBatch !== null) {
                $stmt = $pdo->prepare("SELECT count(*) AS snapshots,
                    COALESCE(sum(jsonb_array_length(COALESCE(payload->'lines','[]'::jsonb))),0) AS lines
                    FROM raw.order_snapshot WHERE batch_id=:batch");
                $stmt->execute(['batch'=>$lastBatch]);
                $lastRaw = $stmt->fetch();
            }
            $pdo->commit();
            return ['ok'=>true, 'server_epoch'=>$now, 'stats'=>$stats, 'runs'=>$runs,
                'state'=>$state ?: null, 'health'=>$health, 'issues'=>$issues,
                'recent_orders'=>$recent, 'last_raw'=>$lastRaw];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
