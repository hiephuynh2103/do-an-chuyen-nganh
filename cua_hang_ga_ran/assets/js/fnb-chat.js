(() => {
  'use strict';
  const root=document.querySelector('[data-hc]');
  if(!root)return;
  const $=sel=>root.querySelector(sel);
  const admin=root.dataset.hc==='admin';
  const panel=$('.hc-panel'), launcher=$('.hc-launch'), list=$('[data-messages]');
  let thread='',busy=false,state='ai',stamp='';
  const label={ai:'Đầu bếp AI',staff:'Nhân viên',customer:'Khách',system:'Haneul'};
  const element=(name,text)=>{const el=document.createElement(name);el.textContent=text;return el;};
  function messages(items){
    const tag=JSON.stringify(items);
    if(tag===stamp)return;
    stamp=tag;list.replaceChildren();
    if(!items.length&&!admin)list.append(element('p','Xin chào! Bạn muốn tìm món gì hay xem ưu đãi mới?'));
    for(const m of items){
      const p=element('article','');p.className='hc-msg hc-'+m.author;
      p.append(element('strong',!admin&&m.author==='customer'?'Bạn':label[m.author]||'Haneul'),element('p',m.body));
      try{
        for(const l of JSON.parse(m.links||'[]')){
          if(!/^index\.php\?page=(?:menu|news|news_detail&id=[0-9]+)$/.test(l.href))continue;
          const a=element('a',l.title);a.href=l.href;p.append(a);
        }
      }catch(e){ /* Text remains visible if the link data is invalid. */ }
      list.append(p);
    }
    list.scrollTop=list.scrollHeight;
  }
  function render(data){
    if(admin){
      $('[data-status]').textContent=data.online?'Online · Đang trực':'Offline';
      const queue=$('[data-queue]');queue.replaceChildren();
      if(!data.queue.length)queue.append(element('p',data.online?'Chưa có cuộc trò chuyện.':'Bật Online để xem hộp thư.'));
      for(const row of data.queue){
        const id=String(row.id), btn=element('button',(row.state==='human'?'Mở chat':'Nhận chat')+' #'+id+(row.target==='manager'?' · Gặp quản lý':''));
        btn.type='button';btn.onclick=()=>request(row.state==='human'?'poll':'claim',{thread:id});
        queue.append(btn);
      }
      thread=data.active?.id||'';
      $('[data-thread]').textContent=thread?'Hội thoại #'+thread:'Chọn một cuộc trò chuyện';
      $('[data-form]').hidden=$('[data-end]').hidden=!thread;
      messages(data.active?.messages||[]);
    }else{
      state=data.state;
      $('[data-status]').textContent=state==='human'?'Đang trò chuyện với nhân viên':state==='waiting'?'Đang chờ người hỗ trợ':'Trợ lý AI';
      for(const b of root.querySelectorAll('[data-handoff],[data-ask]'))b.hidden=state!=='ai';
      messages(data.messages);
    }
  }
  async function request(op,params={}){
    if(busy)return false;
    busy=true;
    const timer=new AbortController();
    const deadline=setTimeout(()=>timer.abort(),42000);
    try{
      if(op!=='poll')$('[data-error]').textContent='Đang xử lý…';
      const r=await fetch('index.php?page='+(admin?'admin_customer_support_api':'customer_support_api'),{
        method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},signal:timer.signal,
        body:JSON.stringify({csrf:root.dataset.csrf,op,thread,...params})
      });
      if(r.redirected)throw new Error('Phiên đã hết hạn. Hãy tải lại trang.');
      const data=await r.json();
      if(!r.ok||!data.ok)throw new Error(data.message||'Không hoàn tất được yêu cầu.');
      render(data);$('[data-error]').textContent='';return true;
    }catch(e){
      $('[data-error]').textContent=e.name==='AbortError'?'Yêu cầu mất quá nhiều thời gian.':'Không thể cập nhật chat: '+(e instanceof SyntaxError?'kiểm tra cài đặt và tải lại trang.':e.message);
      return false;
    }finally{clearTimeout(deadline);busy=false;}
  }
  $('[data-form]').onsubmit=async e=>{
    e.preventDefault();
    const input=$('[data-input]'),text=input.value.trim();
    if(text&&await request(admin?'reply':'send',{text})&&input.value.trim()===text)input.value='';
  };
  if(admin){
    $('[data-online]').onclick=()=>request('online');
    $('[data-offline]').onclick=()=>request('offline');
    $('[data-end]').onclick=()=>request('close');
    request('poll');
  }else{
    const toggle=()=>{panel.hidden=!panel.hidden;launcher.setAttribute('aria-expanded',String(!panel.hidden));if(!panel.hidden){request('poll');$('[data-input]').focus();}else launcher.focus();};
    launcher.onclick=toggle;
    $('[data-close-panel]').onclick=toggle;
    root.addEventListener('keydown',e=>{if(e.key==='Escape'&&!panel.hidden)toggle();});
    $('[data-handoff]').onclick=()=>request('handoff');
    for(const b of root.querySelectorAll('[data-ask]'))b.onclick=()=>request('send',{text:b.dataset.ask});
  }
  setInterval(()=>{if(admin||!panel.hidden)request('poll');},3500);
})();
