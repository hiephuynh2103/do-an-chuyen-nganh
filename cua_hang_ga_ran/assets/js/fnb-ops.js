(() => {
  'use strict';
  const root=document.getElementById('fnb-ops'); if(!root)return;
  const $=id=>document.getElementById('fo-'+id);
  const labels={receive:'Nhập hàng',adjust:'Kiểm kê',pause:'Tạm ngừng bán',resume:'Mở bán'};
  const status=v=>Number(v)===1?'Đang mở bán':'Tạm ngừng bán';
  let selected=null,token=null,busy=false;
  const button=(label,fn)=>{const b=document.createElement('button');b.className='fo-secondary';b.type='button';b.textContent=label;b.onclick=fn;return b;};
  function append(table,values){const tr=table.insertRow();for(const v of values){const td=tr.insertCell();if(v instanceof Node)td.append(v);else td.textContent=v??'—';}}
  function clearDraft(){token=null;$('draft').hidden=true;}
  function showRows(rows,write){
    const body=$('products');body.replaceChildren();
    if(!rows.length)append(body,['Không có sản phẩm phù hợp.','','','','','']);
    for(const p of rows){append(body,[p.name+(p.sku?' · '+p.sku:' · #'+p.id),p.unit||'—',p.stock,p.threshold,status(p.active),
      write?button('Chọn',()=>{if(busy)return;clearDraft();selected=p;$('selected').textContent=p.name+' · mã #'+p.id+' · đơn vị: '+(p.unit||'chưa khai báo');$('manual-card').hidden=false;$('manual-card').scrollIntoView({block:'nearest'});}):'—']);body.lastElementChild.dataset.productId=p.id;}
  }
  function showHistory(rows){
    const body=$('history');body.replaceChildren();
    if(!rows.length)append(body,['Chưa có thao tác.','','','','','']);
    for(const h of rows)append(body,['#'+h.id,h.created_at,h.product_name,(labels[h.kind]||h.kind)+' · '+h.old_stock+' → '+h.new_stock+
      (h.old_status!==h.new_status?' · '+status(h.old_status)+' → '+status(h.new_status):''),h.reason,'#'+h.admin_id+' · '+(h.source==='assistant'?'Trợ lý':'Thủ công')]);
  }
  function setBusy(v){busy=v;root.setAttribute('aria-busy',String(v));for(const b of root.querySelectorAll('button'))b.disabled=v;}
  function render(r){
    if(r.rows)showRows(r.rows,r.can_write);
    if(r.history)showHistory(r.history);
    if(r.draft){
      token=r.token;const d=r.draft,p=d.product;
      $('preview').textContent=[labels[d.kind]+': '+p.name+' (#'+p.id+')','Đơn vị kho: '+(p.unit||'chưa khai báo'),
      'Tồn: '+p.stock+' → '+d.new_stock,'Trạng thái: '+status(p.active)+' → '+status(d.new_active),'Lý do: '+d.reason].join('\n');
      $('draft').hidden=false;$('draft').scrollIntoView({block:'nearest'});
    }
    if(r.receipt){
      clearDraft();
      const row=Array.from($('products').rows).find(x=>x.dataset.productId===String(r.receipt.product_id));
      if(row){row.cells[2].textContent=r.receipt.new_stock;row.cells[4].textContent=status(r.receipt.new_status);}
    }
    $('message').textContent=r.receipt?'Đã lưu phiếu #'+r.receipt.id+' · Tồn ghi nhận: '+r.receipt.new_stock+' · '+status(r.receipt.new_status):
      (r.draft?'Chưa cập nhật. Hãy kiểm tra và xác nhận bản xem trước.':(r.message||''))+(r.truncated?' Hiển thị tối đa 100 kết quả; hãy lọc thêm.':'');
  }
  async function run(op,data={}){
    if(busy)return false;
    if(['chat','manual','search'].includes(op))clearDraft();
    setBusy(true);$('message').textContent='Đang xử lý…';
    try{
      const response=await fetch('index.php?page=admin_ops_assistant_api',{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',
        body:JSON.stringify({op,csrf:root.dataset.csrf,...data})});
      if(response.redirected)throw new Error('Phiên đăng nhập đã hết hạn. Hãy tải lại trang.');
      const r=await response.json();
      if(!response.ok||!r.ok)throw new Error(r.message||'Không hoàn tất được thao tác.');
      render(r);return true;
    }catch(e){$('message').textContent=(e instanceof SyntaxError?'Phản hồi không hợp lệ từ website.':e.message)+(op==='confirm'?' Hãy đối chiếu lịch sử trước khi tạo phiếu mới.':'');return false;}
    finally{setBusy(false);}
  }
  $('search').onsubmit=e=>{e.preventDefault();run('search',{mode:$('mode').value,term:$('term').value});};
  $('chat').onsubmit=e=>{e.preventDefault();run('chat',{question:$('question').value});};
  $('kind').onchange=()=>{$('qty-label').hidden=!['receive','adjust'].includes($('kind').value);};
  $('manual').onsubmit=e=>{e.preventDefault();if(selected)run('manual',{id:String(selected.id),kind:$('kind').value,
    quantity:$('qty-label').hidden?'':$('qty').value,reason:$('reason').value});};
  $('confirm').onclick=async()=>{if(token)await run('confirm',{token});};
  $('cancel').onclick=async()=>{if(token&&await run('cancel',{token}))clearDraft();};
  $('history-load').onclick=()=>run('history');
  run('search',{mode:'find',term:''});
})();
