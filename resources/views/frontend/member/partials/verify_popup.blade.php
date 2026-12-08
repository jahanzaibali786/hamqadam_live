{{-- "What is verified" popup for the blue tick on member photos (badge_frame). --}}
<div id="hm-verify-pop" class="hm-verify-pop" role="dialog" aria-modal="true" aria-labelledby="hm-verify-title" hidden>
  <div class="hm-verify-card">
    <button type="button" class="hm-verify-close" aria-label="Close">&times;</button>
    <div class="hm-verify-head"><span class="hm-verify-seal"><i class="las la-check"></i></span>
      <div><h3 id="hm-verify-title">Verified member</h3><p class="hm-verify-name"></p></div></div>
    <ul class="hm-verify-list"></ul>
    <p class="hm-verify-foot">Checks are done with the member's CNIC and a live selfie. HamQadam never shows the documents themselves.</p>
  </div>
</div>
<style>
.hm-verify-trigger{border:0;padding:0;cursor:pointer;font:inherit}
.hm-verify-pop{position:fixed;inset:0;z-index:2000;background:rgba(40,16,30,.45);display:flex;align-items:center;justify-content:center;padding:16px}
.hm-verify-pop[hidden]{display:none}
.hm-verify-card{position:relative;width:100%;max-width:360px;background:#fff;border-radius:22px;padding:22px 22px 16px;box-shadow:0 30px 60px -20px rgba(60,20,40,.5)}
.hm-verify-close{position:absolute;top:10px;right:12px;border:0;background:#f6edf1;width:32px;height:32px;border-radius:50%;font-size:20px;line-height:1;color:#7a5566;cursor:pointer}
.hm-verify-head{display:flex;gap:12px;align-items:center;margin-bottom:14px}
.hm-verify-seal{width:44px;height:44px;border-radius:50%;background:#1D9BF0;color:#fff;display:grid;place-items:center;font-size:22px;flex:none}
.hm-verify-head h3{margin:0;font-size:17px;font-weight:700;color:#2a1a22}
.hm-verify-name{margin:2px 0 0;font-size:12.5px;color:#8a7a82}
.hm-verify-list{list-style:none;margin:0;padding:0}
.hm-verify-list li{display:flex;align-items:center;gap:10px;padding:10px 0;border-top:1px solid #f4e6ec;font-size:14px;color:#3c3137}
.hm-verify-list li i{width:24px;height:24px;border-radius:50%;display:grid;place-items:center;font-size:14px;flex:none}
.hm-verify-list li.ok i{background:#e6f6ee;color:#2E9E6A}
.hm-verify-list li.no i{background:#f3eef1;color:#a99aa2}
.hm-verify-list li.no span{color:#a99aa2}
.hm-verify-list li small{margin-left:auto;font-size:11px;color:#a99aa2}
.hm-verify-foot{margin:12px 0 0;font-size:11px;color:#8a7a82;line-height:1.5}
</style>
<script>
(function(){
  var pop=document.getElementById('hm-verify-pop'); if(!pop) return;
  function close(){pop.hidden=true;}
  pop.addEventListener('click',function(e){ if(e.target===pop||e.target.closest('.hm-verify-close')) close(); });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape') close(); });
  // Member cards sit inside links and carousels that react to raw pointer events,
  // so swallow those on the tick before anything else (window, capture phase).
  ['pointerdown','mousedown','touchstart','pointerup','mouseup','touchend'].forEach(function(type){
    window.addEventListener(type,function(e){
      if(e.target.closest && e.target.closest('.hm-verify-trigger')){ e.stopPropagation(); e.stopImmediatePropagation(); }
    },{capture:true,passive:false});
  });
  window.addEventListener('click',function(e){
    var t=e.target.closest && e.target.closest('.hm-verify-trigger'); if(!t) return;
    e.preventDefault(); e.stopPropagation(); e.stopImmediatePropagation();
    var d={}; try{ d=JSON.parse(t.getAttribute('data-verify')||'{}'); }catch(_){}
    pop.querySelector('.hm-verify-name').textContent=(d.name||'')+(d.since?' · verified since '+d.since:'');
    var ul=pop.querySelector('.hm-verify-list'); ul.innerHTML='';
    (d.items||[]).forEach(function(it){
      var li=document.createElement('li'); li.className=it.ok?'ok':'no';
      li.innerHTML='<i class="las '+(it.ok?'la-check':'la-minus')+'"></i><span></span><small>'+(it.ok?'Verified':'Not yet')+'</small>';
      li.querySelector('span').textContent=it.label; ul.appendChild(li);
    });
    pop.hidden=false; pop.querySelector('.hm-verify-close').focus();
  }, true);
})();
</script>
