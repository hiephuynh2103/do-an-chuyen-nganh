(() => {
    'use strict';
    if (!document.getElementById('pipeline-monitor')) return;
    const $ = id => document.getElementById(id);
    const labels = {success:'Thành công',failed:'Thất bại',running:'Chưa kết thúc'};
    const orderLabels = {cho_xac_nhan:'Chờ xác nhận',dang_chuan_bi:'Đang chuẩn bị',dang_giao:'Đang giao',hoan_thanh:'Hoàn thành',da_huy:'Đã hủy'};
    const count = value => new Intl.NumberFormat('vi-VN').format(Number(value || 0));
    const date = epoch => epoch ? new Date(Number(epoch)*1000).toLocaleString('vi-VN',{timeZone:'Asia/Ho_Chi_Minh',hour12:false}) : '—';
    const seconds = value => value === null || value === undefined ? '—' : Number(value).toLocaleString('vi-VN',{maximumFractionDigits:2}) + ' giây';
    const text = (id,value) => { $(id).textContent = value; };
    const boolean = value => value === true || value === 't' || value === 'true' || value === 1 || value === '1';
    let busy = false, timer = null;
    function cell(tr,value,cls='') {
        const td=document.createElement('td');
        td.textContent=value === null || value === undefined ? '—' : String(value);
        if(cls) td.className=cls;
        tr.appendChild(td);
        return td;
    }
    function table(id,rows,columns,render) {
        const body=$(id); body.replaceChildren();
        if(!rows.length) {
            const tr=document.createElement('tr');
            const td=cell(tr,'Chưa có bản ghi.'); td.colSpan=columns;body.appendChild(tr);return;
        }
        rows.forEach(row => {const tr=document.createElement('tr');render(tr,row);body.appendChild(tr);});
    }
    function render(data) {
        const latest=data.runs[0];
        const state=data.state;
        const age=latest ? Math.max(0,data.server_epoch-Number(latest.started_epoch)) : null;
        let health='Chưa có lượt xử lý',note='Chạy pipeline để tạo dữ liệu giám sát.',tone='warn';
        if(latest) {
            if(latest.status==='failed') {health='Lượt gần nhất thất bại';note='Xem lỗi và Terminal trước khi chạy lại.';tone='bad';}
            else if(latest.status==='running') {health='Lượt xử lý chưa kết thúc';note=age>180?'Có thể chạy lâu hoặc đã bị gián đoạn; cần kiểm tra Terminal.':'Chưa có kết quả commit của lượt này.';}
            else if(age>90) {health='Chưa có lượt mới trong 90 giây';note='Có thể đang dùng chế độ chạy tay hoặc watch đã dừng.';}
            else {health='Có lượt thành công gần đây';note='Đây là tín hiệu từ log, không phải heartbeat của tiến trình.';tone='good';}
        }
        $('pm-dot').className='pm-dot '+tone;
        text('pm-health',health);text('pm-health-note',note);
        text('pm-updated','Dữ liệu tải lúc '+date(data.server_epoch));
        text('pm-status',latest ? labels[latest.status] || latest.status : 'Chưa chạy');
        text('pm-last-time',latest ? date(latest.started_epoch) : 'Chưa có batch');
        text('pm-orders',count(data.stats.orders));
        text('pm-order-split',count(data.stats.other_orders)+' chưa gắn nhãn demo · '+count(data.stats.synthetic_orders)+' mô phỏng');
        const read=latest?.extracted_orders ?? data.last_raw.snapshots;
        text('pm-read',count(read));
        text('pm-read-note',latest?.status==='failed'?'Snapshot đã lưu; fact có thể chưa được nạp.':'Gồm cả đơn được đọc lại nếu có');
        text('pm-duration',latest ? seconds(latest.duration_seconds) : '—');
        text('pm-duration-note',latest?.status==='running'?'Thời gian kể từ lúc bắt đầu, chưa kết thúc':'Thời gian toàn lượt');
        text('pm-raw',count(data.last_raw.snapshots)+' snapshot · '+count(data.last_raw.lines)+' dòng món');
        text('pm-watermark',state?.watermark || 'Chưa có checkpoint');
        text('pm-source',state?.source_identity || 'Chưa gắn nguồn');
        text('pm-day',count(data.health.success)+' thành công · '+count(data.health.failed)+' thất bại');
        table('pm-runs',data.runs,6,(tr,row)=>{
            cell(tr,date(row.started_epoch));cell(tr,row.batch_id.slice(0,8),'pm-id').title=row.batch_id;
            const td=cell(tr,'');const badge=document.createElement('span');badge.className='pm-badge '+({success:'success',failed:'failed',running:'running'}[row.status] || '');badge.textContent=labels[row.status] || row.status;td.appendChild(badge);
            cell(tr,row.extracted_orders === null ? '—' : count(row.extracted_orders));
            cell(tr,seconds(row.duration_seconds));cell(tr,row.error_message || '—','pm-message');
        });
        table('pm-recent',data.recent_orders,5,(tr,row)=>{
            cell(tr,'#'+row.source_order_id);cell(tr,row.channel_code);cell(tr,orderLabels[row.order_status] || row.order_status);
            cell(tr,boolean(row.is_synthetic)?'Mô phỏng':'Chưa gắn nhãn demo');cell(tr,row.source_updated_at);
        });
        table('pm-issues',data.issues,4,(tr,row)=>{
            cell(tr,date(row.detected_epoch));cell(tr,row.source_order_id);cell(tr,row.issue_code);cell(tr,row.message,'pm-message');
        });
    }
    function schedule() { clearTimeout(timer); if($('pm-auto').checked) timer=setTimeout(load,5000); }
    async function load() {
        if(busy) return;
        if(document.hidden) {schedule();return;}
        busy=true;$('pm-refresh').disabled=true;
        const controller=new AbortController();const timeout=setTimeout(()=>controller.abort(),10000);
        try {
            const response=await fetch('index.php?page=admin_pipeline_status',{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'},signal:controller.signal});
            if(response.redirected || !(response.headers.get('content-type') || '').includes('application/json')) {
                $('pm-auto').checked=false;
                throw new Error('API trả về trang HTML. Hãy đăng nhập lại admin; nếu vẫn lỗi, kiểm tra bản vá route đã cài.');
            }
            const data=await response.json();
            if(response.status===401) $('pm-auto').checked=false;
            if(!response.ok || !data.ok) throw new Error(data.message || 'Chưa đọc được trạng thái pipeline.');
            render(data);$('pm-error').hidden=true;
        } catch(error) {
            $('pm-error').hidden=false;
            $('pm-error').textContent=(error.name==='AbortError'?'Yêu cầu quá thời gian. Kiểm tra kết nối PostgreSQL.':error.message)+' Số liệu cũ, nếu có, được giữ lại.';
            $('pm-dot').className='pm-dot bad';text('pm-health','Không cập nhật được màn hình');text('pm-health-note','');
        } finally {
            clearTimeout(timeout);busy=false;$('pm-refresh').disabled=false;schedule();
        }
    }
    $('pm-refresh').addEventListener('click',()=>{clearTimeout(timer);load();});
    $('pm-auto').addEventListener('change',()=>{$('pm-auto').checked?load():clearTimeout(timer);});
    document.addEventListener('visibilitychange',()=>{if(!document.hidden && $('pm-auto').checked) load();});
    load();
})();
