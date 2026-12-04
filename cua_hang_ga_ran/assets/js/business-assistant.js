(() => {
 'use strict';
 const root=document.getElementById('business-assistant');if(!root)return;
 const $=id=>document.getElementById(id),el=(tag,text,cls)=>{const node=document.createElement(tag);if(text!==undefined)node.textContent=text;if(cls)node.className=cls;return node;};
 const kindName={demo:'Mô phỏng',other:'Chưa gắn nhãn demo',all:'Tất cả dữ liệu'},channelName={'-1':'Tất cả kênh','0':'Chưa xác định','1':'Web','2':'POS'};
 let context=null,busy=false,answerMeta=null;
 function sameScope(a,b){return a&&b&&['start','end','channel','kind'].every(k=>String(a[k])===String(b[k]));}
 function enabled(){const ready=!!context&&!busy;$('ba-send').disabled=!ready;$('ba-summary').disabled=!ready;root.querySelectorAll('[data-question]').forEach(x=>x.disabled=!ready);}
 function scopeText(filters){return `${filters.start} → ${filters.end} · ${channelName[filters.channel]||filters.channel} · ${kindName[filters.kind]||filters.kind}`;}
 function matchesAnswer(){return context&&answerMeta&&sameScope(context.filters,answerMeta.filters)&&(context.data_version&&answerMeta.data_version?context.data_version===answerMeta.data_version:context.watermark===answerMeta.watermark);}
 function updateContext(value){if(!value?.filters)return;context={filters:{...value.filters},watermark:value.watermark||null,data_version:value.data_version||null};$('ba-scope').textContent='Phạm vi đang áp dụng: '+scopeText(context.filters);if(answerMeta)$('ba-stale').hidden=matchesAnswer();enabled();}
 document.addEventListener('fnb:analytics-rendered',event=>updateContext(event.detail));
 if(window.fnbAnalyticsContext)updateContext(window.fnbAnalyticsContext);
 function openView(view,segment='all'){
  const button=document.querySelector(`.fa-tabs button[data-tab="${view}"]`);if(button)button.click();
  if(view==='customers'&&$('fa-segment-filter')){$('fa-segment-filter').value=segment;$('fa-segment-filter').dispatchEvent(new Event('change'));}
  const target=$('fa-'+view);if(target)target.scrollIntoView({behavior:'smooth',block:'start'});
 }
 function viewButton(view,segment,label='Xem bảng liên quan'){const b=el('button',label,'ba-link');b.type='button';b.addEventListener('click',()=>{if(!sameScope(context?.filters,answerMeta?.filters)){$('ba-stale').hidden=false;$('ba-error').hidden=false;$('ba-error').textContent='Bộ lọc hiện tại khác phạm vi câu trả lời. Áp dụng lại bộ lọc đã ghi trên câu trả lời trước khi đối chiếu.';return;}openView(view,segment);});return b;}
 function renderBlock(target,blocks){target.replaceChildren();if(!blocks.length){target.appendChild(el('p','Không có nhận xét bổ sung.','ba-note'));return;}blocks.forEach(x=>{const card=el('article',undefined,'ba-block');card.append(el('p',x.text),el('span',(x.evidence_ids.length?'Căn cứ: '+x.evidence_ids.join(', '):'Đề xuất tham khảo — chưa có căn cứ định lượng trực tiếp'),'ba-cites'),viewButton(x.view,x.segment));target.appendChild(card);});}
 function render(result){const report=result.report;answerMeta=result.meta;$('ba-result').hidden=false;$('ba-answer').textContent=report.answer;$('ba-answer').style.whiteSpace='pre-line';
  $('ba-meta').textContent='Câu hỏi: '+result.question+' · '+scopeText(answerMeta.filters)+' · Checkpoint: '+(answerMeta.watermark||'chưa có')+' · Thu thập: '+answerMeta.generated_at+' · '+answerMeta.model+(answerMeta.contains_synthetic?' · Có dữ liệu mô phỏng':'');
  renderBlock($('ba-observations'),report.observations);renderBlock($('ba-actions'),report.actions);
  const limits=$('ba-limitations');limits.replaceChildren();report.limitations.forEach(x=>limits.appendChild(el('p',x)));
  if(answerMeta.contains_synthetic)limits.appendChild(el('p','Kết quả có dữ liệu mô phỏng, chỉ dùng minh họa và kiểm thử; không chứng minh hành vi hay hiệu quả kinh doanh thực tế.'));
  const body=$('ba-evidence');body.replaceChildren();if(!report.evidence.length){const row=el('tr'),cell=el('td','Không có chỉ số đủ căn cứ cho câu hỏi này.');cell.colSpan=4;row.appendChild(cell);body.appendChild(row);}report.evidence.forEach(x=>{const row=el('tr');row.append(el('td',x.id),el('td',x.label),el('td',x.display));const link=el('td');link.appendChild(viewButton(x.view,x.segment,'Mở báo cáo'));row.appendChild(link);body.appendChild(row);});
  $('ba-stale').hidden=!!matchesAnswer();
 }
 async function ask(question){if(!context||busy)return;busy=true;enabled();$('ba-wait').hidden=false;$('ba-error').hidden=true;
  const filters={...context.filters};const controller=new AbortController(),timer=setTimeout(()=>controller.abort(),100000);
  try{const response=await fetch('index.php?page=admin_analytics_ai',{method:'POST',credentials:'same-origin',cache:'no-store',headers:{'Content-Type':'application/json',Accept:'application/json'},body:JSON.stringify({question,filters,csrf:root.dataset.csrf}),signal:controller.signal});
   if(response.redirected||!(response.headers.get('content-type')||'').includes('application/json'))throw new Error('Phiên đăng nhập hoặc route AI chưa hợp lệ. Tải lại trang và đăng nhập admin.');
   const result=await response.json();if(!response.ok||!result.ok)throw new Error(result.message||'Chưa tạo được giải thích.');render(result);
  }catch(error){$('ba-error').hidden=false;$('ba-error').textContent=error.name==='AbortError'?'Yêu cầu chờ quá lâu. Bạn có thể thử lại; báo cáo gốc vẫn hoạt động.':error.message+' Câu trả lời trước, nếu có, được giữ nguyên.';}
  finally{clearTimeout(timer);busy=false;$('ba-wait').hidden=true;enabled();}
 }
 $('ba-form').addEventListener('submit',event=>{event.preventDefault();const question=$('ba-question').value.trim();if(question)ask(question);});
 $('ba-summary').addEventListener('click',()=>ask('Hãy giải thích ngắn gọn báo cáo đang lọc, nêu điểm đáng chú ý, giới hạn dữ liệu và việc người quản lý nên xem xét tiếp theo.'));
 root.querySelectorAll('[data-question]').forEach(button=>button.addEventListener('click',()=>{$('ba-question').value=button.dataset.question;ask(button.dataset.question);}));
 enabled();
})();
