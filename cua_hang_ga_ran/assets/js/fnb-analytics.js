(() => {
 'use strict';
 if(!document.getElementById('fnb-analytics'))return;
 const $=id=>document.getElementById(id),form=$('fa-filter');
 const fmt=n=>new Intl.NumberFormat('vi-VN',{maximumFractionDigits:0}).format(Number(n||0));
 const money=n=>fmt(n)+'đ';
 const pct=n=>Number(n||0).toLocaleString('vi-VN',{maximumFractionDigits:1})+'%';
 const names={high_value:'Giá trị cao',regular:'Thường xuyên',new_recent:'Mới mua gần đây',reconnect:'Cần tái kết nối',once:'Mua một lần',developing:'Đang phát triển'};
 const channelNames={web:'Web',pos:'POS',unknown:'Chưa xác định'};
 let data=null,timer=null,busy=false;
 const text=(id,value)=>$(id).textContent=value;
 function el(tag,value,cls){const x=document.createElement(tag);if(value!==undefined)x.textContent=value;if(cls)x.className=cls;return x;}
 function cell(row,value,cls){const x=el('td',value??'—',cls);row.appendChild(x);return x;}
 function rows(id,items,n,render){const body=$(id);body.replaceChildren();if(!items.length){const row=el('tr');cell(row,'Không có dữ liệu phù hợp.').colSpan=n;body.appendChild(row);return;}items.forEach(x=>{const row=el('tr');render(row,x);body.appendChild(row);});}
 function localDate(d){return new Intl.DateTimeFormat('en-CA',{timeZone:'Asia/Ho_Chi_Minh',year:'numeric',month:'2-digit',day:'2-digit'}).format(d);}
 const today=new Date();$('fa-end').value=localDate(today);$('fa-end').max=localDate(today);
 const start=new Date(today);start.setUTCDate(start.getUTCDate()-179);$('fa-start').value=localDate(start);$('fa-start').max=localDate(today);
 function svgNode(tag,attrs,textValue){const n=document.createElementNS('http://www.w3.org/2000/svg',tag);for(const[k,v]of Object.entries(attrs))n.setAttribute(k,String(v));if(textValue!==undefined)n.textContent=textValue;return n;}
 function trend(items){
  const target=$('fa-trend');target.replaceChildren();
  if(!items.length||!items.some(x=>Number(x.net_sales)>0)){target.appendChild(el('div','Chưa có doanh số trong khoảng lọc.','fa-chart-empty'));return;}
  const width=760,height=240,left=72,right=12,top=12,bottom=28;
  const max=Math.max(...items.map(x=>Number(x.net_sales)),1);
  const x=i=>left+i*(width-left-right)/Math.max(items.length-1,1),y=v=>height-bottom-Number(v)/max*(height-top-bottom);
  const svg=svgNode('svg',{viewBox:`0 0 ${width} ${height}`,role:'img','aria-label':'Doanh số món thuần theo từng ngày'});
  for(let i=0;i<=4;i++){const value=max*i/4,py=y(value);svg.appendChild(svgNode('line',{x1:left,y1:py,x2:width-right,y2:py,stroke:'#e7ebe1'}));svg.appendChild(svgNode('text',{x:left-8,y:py+4,'text-anchor':'end',fill:'#75816f','font-size':10},fmt(value)));}
  const path=items.map((d,i)=>(i?'L':'M')+x(i)+','+y(d.net_sales)).join(' ');
  svg.appendChild(svgNode('path',{d:path+` L${x(items.length-1)},${height-bottom} L${x(0)},${height-bottom} Z`,fill:'#dfe9d4',opacity:.65}));
  svg.appendChild(svgNode('path',{d:path,fill:'none',stroke:'#173f35','stroke-width':2,'stroke-linejoin':'round'}));
  const indexes=[...new Set([0,Math.floor((items.length-1)/2),items.length-1])];
  indexes.forEach(i=>svg.appendChild(svgNode('text',{x:x(i),y:height-6,'text-anchor':i===0?'start':i===items.length-1?'end':'middle',fill:'#75816f','font-size':10},items[i].day)));
  items.forEach((d,i)=>{const p=svgNode('circle',{cx:x(i),cy:y(d.net_sales),r:3,fill:'#173f35',opacity:items.length<=2?1:0});p.appendChild(svgNode('title',{},`${d.day}: ${money(d.net_sales)}, ${fmt(d.orders)} đơn`));p.addEventListener('mouseenter',()=>p.setAttribute('opacity','1'));p.addEventListener('mouseleave',()=>p.setAttribute('opacity',items.length<=2?'1':'0'));svg.appendChild(p);});
  target.appendChild(svg);
 }
 function channelBars(items){const target=$('fa-channels');target.replaceChildren();const total=items.reduce((s,x)=>s+Number(x.net_sales),0);if(!items.length){target.appendChild(el('p','Chưa có đơn hoàn thành.','fa-note'));return;}items.forEach(x=>{const wrap=el('div',undefined,'fa-bar');const title=el('div',undefined,'fa-bar-title');title.append(el('strong',channelNames[x.channel_code]||x.channel_code),el('span',money(x.net_sales)));const track=el('div',undefined,'fa-bar-track'),fill=el('div',undefined,'fa-bar-fill');fill.style.width=(total?100*Number(x.net_sales)/total:0)+'%';track.appendChild(fill);wrap.append(title,track,el('small',fmt(x.orders)+' đơn · '+pct(total?100*Number(x.net_sales)/total:0)));target.appendChild(wrap);});}
 function hours(items){const target=$('fa-hours');target.replaceChildren();const max=Math.max(...items.map(x=>Number(x.orders)),1);items.forEach(x=>{const n=el('div',undefined,'fa-hour'+(Number(x.orders)===max?' peak':''));n.style.height=Math.max(1,Number(x.orders)/max*135)+'px';n.title=`${x.hour}:00 · ${fmt(x.orders)} đơn`;if(Number(x.hour)%3===0)n.appendChild(el('span',String(x.hour).padStart(2,'0')));target.appendChild(n);});}
 function rfmTable(){if(!data)return;const selected=$('fa-segment-filter').value;const filtered=data.rfm.filter(x=>selected==='all'||x.segment===selected);rows('fa-rfm',filtered.slice(0,100),7,(tr,x)=>{cell(tr,'#'+x.source_customer_id);cell(tr,x.last_purchase);cell(tr,fmt(x.recency_days));cell(tr,fmt(x.frequency));cell(tr,money(x.monetary));cell(tr,`${x.r}/${x.f}/${x.m}`);cell(tr,names[x.segment]||x.segment);});text('fa-rfm-limit',`Hiển thị ${Math.min(filtered.length,100)} / ${filtered.length} khách trong nhóm đang chọn, xếp theo chi tiêu giảm dần.`);}
 function cohort(items,end){const head=$('fa-cohort-head'),body=$('fa-cohort-body');head.replaceChildren();body.replaceChildren();if(!items.length){const r=el('tr');cell(r,'Không có cohort phù hợp.');body.appendChild(r);return;}const endMonth=Number(end.slice(0,4))*12+Number(end.slice(5,7));const groups=new Map();items.forEach(x=>{if(!groups.has(x.cohort_month))groups.set(x.cohort_month,{size:x.cohort_size,values:new Map()});groups.get(x.cohort_month).values.set(Number(x.month_index),x);});const max=Math.max(...[...groups.keys()].map(k=>endMonth-(Number(k.slice(0,4))*12+Number(k.slice(5,7)))));const row=el('tr');row.append(el('th','Tháng mua đầu'),el('th','Khách'));for(let i=0;i<=max;i++)row.appendChild(el('th','M'+i));head.appendChild(row);for(const[k,g]of groups){const tr=el('tr');cell(tr,k.slice(0,7));cell(tr,fmt(g.size));const observed=endMonth-(Number(k.slice(0,4))*12+Number(k.slice(5,7)));for(let i=0;i<=max;i++){if(i>observed){cell(tr,'—','fa-unobserved');continue;}const value=g.values.get(i);const p=Number(value?.retention_pct||0);const td=cell(tr,pct(p),'fa-retention');td.style.backgroundColor=`rgba(23,63,53,${0.04+p/100*0.84})`;td.style.color=p>55?'white':'#173f35';td.title=`${fmt(value?.active_customers||0)} / ${fmt(g.size)} khách`; }body.appendChild(tr);}}
 function render(snapshot){data=snapshot;window.fnbAnalyticsContext={filters:{...snapshot.filters},watermark:snapshot.state?.watermark||null,data_version:snapshot.data_version||null};document.dispatchEvent(new CustomEvent('fnb:analytics-rendered',{detail:window.fnbAnalyticsContext}));const k=data.kpi;
 text('fa-sales',money(k.net_sales));text('fa-completed',fmt(k.completed_orders));text('fa-total-note','Tổng đơn tiếp nhận: '+fmt(k.total_orders));text('fa-aov',money(k.average_order));
 const repeats=data.rfm.filter(x=>Number(x.frequency)>=2).length;text('fa-repeat',`${fmt(repeats)} / ${fmt(data.rfm.length)}`);
 text('fa-scope-text',`${data.filters.start} → ${data.filters.end} · ${{'-1':'Tất cả kênh','0':'Chưa xác định','1':'Web','2':'POS'}[data.filters.channel]} · ${{demo:'Mô phỏng',other:'Chưa gắn nhãn demo',all:'Tất cả dữ liệu'}[data.filters.kind]} · ${Number(k.demo_orders)>0?'Có dữ liệu mô phỏng; kết quả dùng để kiểm thử.':'Không có đơn được gắn nhãn mô phỏng trong phạm vi này.'}`);
 text('fa-watermark','Checkpoint: '+(data.state?.watermark||'chưa có'));
 text('fa-cancel-note',`Đơn hủy: ${fmt(k.cancelled_orders)} / ${fmt(k.total_orders)} (${pct(Number(k.total_orders)?100*Number(k.cancelled_orders)/Number(k.total_orders):0)}). Trạng thái hiện tại của đơn đặt trong kỳ.`);
 trend(data.daily);channelBars(data.channels);hours(data.hours);
 rows('fa-products',data.products,4,(tr,x)=>{cell(tr,x.item_name,'fa-name');cell(tr,x.category_name||'—');cell(tr,fmt(x.units));cell(tr,money(x.gross_line_sales));});
 rows('fa-vouchers',data.vouchers,4,(tr,x)=>{cell(tr,'#'+x.voucher_source_id);cell(tr,fmt(x.orders));cell(tr,money(x.discounts));cell(tr,money(x.average_net_order));});
 const segments=Object.fromEntries(Object.keys(names).map(key=>[key,data.rfm.filter(x=>x.segment===key).length]));
 const target=$('fa-segments');target.replaceChildren();Object.entries(names).forEach(([key,name])=>{const card=el('div',undefined,'fa-segment');card.append(el('span',name),el('strong',fmt(segments[key])));target.appendChild(card);});text('fa-customer-count',fmt(data.rfm.length)+' khách có định danh');
 rfmTable();cohort(data.cohorts,data.filters.end);
 const actions=$('fa-actions');actions.replaceChildren();const peak=[...data.hours].sort((a,b)=>Number(b.orders)-Number(a.orders))[0];const top=data.products[0];
 const suggestions=[['Theo dõi giờ cao điểm',peak&&Number(peak.orders)>0?`${peak.hour}:00 có ${fmt(peak.orders)} đơn hoàn thành được đặt trong kỳ. Cân nhắc kiểm tra bố trí nhân sự; chưa có dữ liệu thời gian phục vụ.`:'Chưa đủ đơn hoàn thành để xác định khung giờ.'],['Chọn nhóm để tái kết nối',`${fmt(segments.reconnect)} khách đã mua ít nhất 2 lần trong kỳ nhưng hơn 60 ngày chưa mua tại mốc kết thúc. Có thể lên kế hoạch ưu đãi; chưa kết luận khách đã rời bỏ.`],['Theo dõi món bán nhiều',top?`${top.item_name}: ${fmt(top.units)} suất/phần được bán. Kiểm tra khả năng đáp ứng món này trước khi lên chương trình bán hàng.`:'Chưa có dữ liệu món bán trong phạm vi đang chọn.']];
 suggestions.forEach(([title,body])=>{const c=el('div',undefined,'fa-action');c.append(el('h4',title),el('p',body));actions.appendChild(c);});
 }
 Object.entries(names).forEach(([key,name])=>{const option=el('option',name);option.value=key;$('fa-segment-filter').appendChild(option);});
 $('fa-segment-filter').addEventListener('change',rfmTable);
 document.querySelectorAll('.fa-tabs button').forEach(button=>button.addEventListener('click',()=>{document.querySelectorAll('.fa-tabs button').forEach(x=>x.classList.toggle('active',x===button));['overview','customers','cohorts'].forEach(id=>$('fa-'+id).hidden=id!==button.dataset.tab);}));
 function schedule(){clearTimeout(timer);if($('fa-auto').checked)timer=setTimeout(load,15000);}
 async function load(){if(busy)return;if(document.hidden){schedule();return;}busy=true;$('fa-apply').disabled=true;const controller=new AbortController(),timeout=setTimeout(()=>controller.abort(),20000);try{const params=new URLSearchParams(new FormData(form));params.set('page','admin_analytics_data');const response=await fetch('index.php?'+params,{credentials:'same-origin',cache:'no-store',headers:{Accept:'application/json'},signal:controller.signal});if(response.redirected||!(response.headers.get('content-type')||'').includes('application/json')){$('fa-auto').checked=false;throw new Error('Vui lòng đăng nhập lại admin hoặc kiểm tra route phân tích.');}const result=await response.json();if(response.status===401)$('fa-auto').checked=false;if(!response.ok||!result.ok)throw new Error(result.message||'Không đọc được dữ liệu.');render(result);$('fa-error').hidden=true;}catch(error){$('fa-error').hidden=false;$('fa-error').textContent=(error.name==='AbortError'?'Truy vấn quá thời gian. Hãy thu hẹp khoảng lọc.':error.message)+' Các số liệu cũ, nếu có, chưa được cập nhật theo bộ lọc mới.';}finally{clearTimeout(timeout);busy=false;$('fa-apply').disabled=false;schedule();}}
 form.addEventListener('submit',event=>{event.preventDefault();clearTimeout(timer);load();});$('fa-auto').addEventListener('change',()=>{$('fa-auto').checked?load():clearTimeout(timer);});document.addEventListener('visibilitychange',()=>{if(!document.hidden&&$('fa-auto').checked)load();});load();
})();
