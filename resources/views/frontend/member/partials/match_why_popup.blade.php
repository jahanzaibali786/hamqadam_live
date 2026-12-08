{{-- "Why this match?" popup (same weighted partner-preference breakdown as the app)
     + premium styling for the compact match card. --}}
<div id="hm-why-pop" class="hm-why-pop" role="dialog" aria-modal="true" aria-labelledby="hm-why-title" hidden>
  <div class="hm-why-card">
    <button type="button" class="hm-why-close" aria-label="Close">&times;</button>
    <div class="hm-why-head">
      <div class="hm-why-ring"><svg viewBox="0 0 36 36"><circle cx="18" cy="18" r="15.9" class="bg"/><circle cx="18" cy="18" r="15.9" class="fg" stroke-dasharray="0 100"/></svg><b>0%</b></div>
      <div><span class="hm-why-kicker">WHY THIS MATCH?</span><h3 id="hm-why-title"></h3><p class="hm-why-summary"></p></div>
    </div>
    <ul class="hm-why-list"></ul>
    <p class="hm-why-note">Based on your partner preferences. Each preference carries a fixed weight; only the ones you filled in count.</p>
    <a class="hm-why-more" href="#">See full match details <i class="las la-arrow-right"></i></a>
  </div>
</div>
<style>
.hm-why-pop{position:fixed;inset:0;z-index:2000;background:rgba(40,16,30,.45);display:flex;align-items:center;justify-content:center;padding:16px}
.hm-why-pop[hidden]{display:none}
.hm-why-card{position:relative;width:100%;max-width:420px;max-height:88vh;overflow:auto;background:#fff;border-radius:24px;padding:22px 22px 18px;box-shadow:0 30px 60px -20px rgba(60,20,40,.5)}
.hm-why-close{position:absolute;top:10px;right:12px;border:0;background:#f6edf1;width:32px;height:32px;border-radius:50%;font-size:20px;line-height:1;color:#7a5566;cursor:pointer}
.hm-why-head{display:flex;gap:14px;align-items:center;margin-bottom:12px;padding-right:30px}
.hm-why-ring{position:relative;width:74px;height:74px;flex:none}.hm-why-ring svg{width:74px;height:74px;transform:rotate(-90deg)}
.hm-why-ring circle{fill:none;stroke-width:3.4}.hm-why-ring .bg{stroke:#F6DDE6}.hm-why-ring .fg{stroke:#B25C82;stroke-linecap:round;transition:stroke-dasharray .6s ease}
.hm-why-ring b{position:absolute;inset:0;display:grid;place-items:center;font-size:18px;font-weight:800;color:#9B627A}
.hm-why-kicker{font-size:10.5px;font-weight:800;letter-spacing:.12em;color:#B25C82}
.hm-why-head h3{margin:2px 0 2px;font-size:18px;font-weight:700;color:#2a1a22}
.hm-why-summary{margin:0;font-size:12.5px;color:#8a7a82}
.hm-why-list{list-style:none;margin:6px 0 0;padding:0}
.hm-why-list li{display:flex;align-items:center;gap:10px;padding:9px 0;border-top:1px solid #f4e6ec;font-size:13.5px;color:#3c3137}
.hm-why-list li i{width:24px;height:24px;border-radius:50%;display:grid;place-items:center;font-size:13px;flex:none}
.hm-why-list li.match i{background:#e6f6ee;color:#2E9E6A}.hm-why-list li.partial i{background:#fff4dc;color:#c98a12}
.hm-why-list li.mismatch i{background:#fde8e8;color:#c24545}.hm-why-list li.unknown i{background:#f3eef1;color:#a99aa2}
.hm-why-list li small{margin-left:auto;font-size:11px;color:#a99aa2;white-space:nowrap}
.hm-why-list li em{font-style:normal;font-size:11px;color:#8a7a82}
.hm-why-note{margin:12px 0 8px;font-size:11px;color:#8a7a82;line-height:1.5}
.hm-why-more{font-size:12.5px;font-weight:700;color:#B25C82;text-decoration:none}
/* Compact match card v2 (ID selector: older palette CSS pins the pill with #hamqadam-main-content) */
html body.hq-site #hamqadam-main-content .hm-unified-profile-card .hm-card-match.hm-card-match--v2,
html body #hamqadam-main-content .hm-member-app .hm-unified-profile-card .hm-card-match.hm-card-match--v2{position:absolute!important;top:10px!important;right:10px!important;left:auto!important;bottom:auto!important;margin:0!important;z-index:3!important}
html body .hm-unified-profile-card .hm-card-match.hm-card-match--v2{position:absolute!important;top:10px!important;right:10px!important;left:auto!important;bottom:auto!important;z-index:3;display:inline-flex!important;align-items:center;gap:4px;padding:5px 10px!important;border-radius:999px!important;background:rgba(255,255,255,.95)!important;color:#9B627A!important;font-size:13px!important;font-weight:800!important;line-height:1!important;box-shadow:0 6px 16px -6px rgba(90,40,65,.45)!important;width:auto!important;height:auto!important}
html body .hm-unified-profile-card .hm-card-match--v2 i{color:#d64f86;font-size:13px}
html body .hm-unified-profile-card .hm-card-match--v2 small{font-size:10px;font-weight:700;color:#B25C82;margin-left:1px}
.hm-card-body--v2{padding-top:12px!important}
.hm-card-body--v2 .hm-card-headline{display:flex;align-items:center;gap:6px}
.hm-card-body--v2 .hm-card-name{font-size:15.5px!important;font-weight:700!important;color:#2a1a22!important;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.hm-card-body--v2 .hm-card-name-tick{color:#1D9BF0;font-size:16px}
.hm-card-chips{display:flex;flex-wrap:wrap;gap:6px;margin:8px 0 10px}
.hm-card-chips span{display:inline-flex;align-items:center;gap:4px;padding:4px 9px;border-radius:999px;background:#fdf0f5;color:#9B627A;font-size:11.5px;font-weight:600}
.hm-card-chips i{font-size:13px}
.hm-card-facts{margin:0 0 12px;padding:10px 12px;border-radius:14px;background:#faf6f8;display:grid;gap:6px}
.hm-card-facts div{display:flex;align-items:center;gap:8px;margin:0}
.hm-card-facts dt{margin:0;width:22px;height:22px;border-radius:7px;background:#fff;display:grid;place-items:center;color:#B25C82;font-size:13px;flex:none}
.hm-card-facts dd{margin:0;font-size:12px;color:#5d4f57;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

/* ---- Match card v3: premium, clean ---- */
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3{border:0!important;border-radius:22px!important;background:#fff!important;overflow:hidden!important;box-shadow:0 18px 40px -26px rgba(122,58,86,.55),0 0 0 1px rgba(178,92,130,.08)!important;transition:transform .2s ease,box-shadow .2s ease!important;padding:0!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3:hover{transform:translateY(-4px);box-shadow:0 26px 50px -24px rgba(122,58,86,.65),0 0 0 1px rgba(178,92,130,.12)!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 > a:first-child{position:relative!important;display:block!important;aspect-ratio:4/5!important;height:auto!important;border-radius:0!important;overflow:hidden!important;margin:0!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 > a:first-child img{width:100%!important;height:100%!important;object-fit:cover!important;transition:transform .5s ease}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3:hover > a:first-child img{transform:scale(1.04)}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-v3-shade{position:absolute;inset:auto 0 0 0;height:55%;background:linear-gradient(180deg,rgba(43,15,30,0) 0%,rgba(43,15,30,.55) 55%,rgba(43,15,30,.85) 100%);z-index:1;pointer-events:none}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-v3-id{position:absolute;left:14px;right:14px;bottom:12px;z-index:2;color:#fff;text-align:left}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-v3-id strong{display:block;font-size:17px;font-weight:700;line-height:1.25;color:#fff;text-shadow:0 2px 10px rgba(0,0,0,.35);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-v3-id strong i{color:#6cc4ff;font-size:16px;vertical-align:-1px}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-v3-id small{display:block;margin-top:3px;font-size:12px;font-weight:500;color:rgba(255,255,255,.88)}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-card-presence{z-index:3!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-card-body{padding:14px 14px 14px!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-card-facts{margin:0 0 12px!important;padding:0!important;background:none!important;gap:7px!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-card-facts dt{width:26px!important;height:26px!important;border-radius:9px!important;background:#fdf0f5!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-card-facts dd{font-size:12.5px!important;color:#4a3c44!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-match-controls{display:grid!important;grid-template-columns:repeat(6,minmax(0,1fr))!important;gap:7px!important;margin:0!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-match-controls > a,html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-match-controls button{height:36px!important;min-height:36px!important;width:100%!important;margin:0!important;padding:0!important;border:0!important;border-radius:12px!important;background:#fbf2f6!important;color:#9B627A!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;font-size:15px!important;box-shadow:none!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-match-controls > a:hover,html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-match-controls button:hover{background:#f6e1ea!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-match-controls .hm-act-label,html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-profile-appreciations button span{display:none!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-match-controls > a.hm-card-action--profile{grid-column:1/-1!important;order:-1;height:40px!important;border-radius:14px!important;background:linear-gradient(135deg,#C97A9C,#9B627A)!important;color:#fff!important;font-size:13px!important;font-weight:700!important;gap:6px!important;box-shadow:0 10px 20px -12px rgba(155,98,122,.9)!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-match-controls > a.hm-card-action--profile:hover{filter:brightness(1.05)}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-profile-appreciations{display:contents!important}
html body.hq-site #hamqadam-main-content .hm-unified-profile-card.hm-card-v3.hm-card-v3.hm-card-v3 .hm-badge-photos{top:12px!important;bottom:auto!important;left:auto!important;right:auto!important;inset:auto auto auto 34px!important;z-index:3!important}
</style>
<script>
(function(){
  var pop=document.getElementById('hm-why-pop'); if(!pop) return;
  var ring=pop.querySelector('.fg'), pct=pop.querySelector('.hm-why-ring b');
  function close(){pop.hidden=true;}
  pop.addEventListener('click',function(e){ if(e.target===pop||e.target.closest('.hm-why-close')) close(); });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape') close(); });
  var icons={match:'la-check',partial:'la-adjust',mismatch:'la-times',unknown:'la-question'};
  var words={match:'Matches',partial:'Close',mismatch:'Different',unknown:'Not shared'};
  window.addEventListener('click',function(e){
    var t=e.target.closest && e.target.closest('.hm-why-trigger[data-why-url]'); if(!t) return;
    e.preventDefault(); e.stopPropagation(); e.stopImmediatePropagation();
    pop.querySelector('#hm-why-title').textContent='Loading…'; pop.querySelector('.hm-why-summary').textContent='';
    pop.querySelector('.hm-why-list').innerHTML=''; ring.setAttribute('stroke-dasharray','0 100'); pct.textContent='';
    pop.querySelector('.hm-why-more').href=t.href; pop.hidden=false;
    fetch(t.getAttribute('data-why-url'),{headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},credentials:'same-origin'})
      .then(function(r){ if(!r.ok) throw r; return r.json(); })
      .then(function(d){
        pop.querySelector('#hm-why-title').textContent=d.name||'';
        pop.querySelector('.hm-why-summary').textContent=d.summary||'';
        pct.textContent=(d.percentage||0)+'%';
        setTimeout(function(){ ring.setAttribute('stroke-dasharray',(d.percentage||0)+' 100'); },30);
        var ul=pop.querySelector('.hm-why-list');
        (d.items||[]).forEach(function(it){
          var li=document.createElement('li'); li.className=it.status;
          li.innerHTML='<i class="las '+(icons[it.status]||'la-question')+'"></i><span></span><small></small>';
          li.querySelector('span').textContent=it.label;
          li.querySelector('small').textContent=(words[it.status]||'')+' · '+it.weight+'%';
          ul.appendChild(li);
        });
        if(!(d.items||[]).length){ ul.innerHTML='<li class="unknown"><i class="las la-info"></i><span>Add partner preferences to see how you match.</span></li>'; }
      })
      .catch(function(){ window.location.href=t.href; });
  }, true);
})();
</script>
<style>
html body.hq-site #hamqadam-main-content .hm-card-v3 [data-tip]{position:relative!important;overflow:visible!important}
html body.hq-site #hamqadam-main-content .hm-card-v3 [data-tip]::after{content:attr(data-tip);position:absolute;bottom:calc(100% + 8px);left:50%;transform:translate(-50%,4px);background:#3d2230;color:#fff;font:600 11.5px/1 'Inter',sans-serif;white-space:nowrap;padding:7px 10px;border-radius:8px;box-shadow:0 6px 16px rgba(61,34,48,.25);opacity:0;pointer-events:none;transition:opacity .15s,transform .15s;z-index:30}
html body.hq-site #hamqadam-main-content .hm-card-v3 [data-tip]::before{content:"";position:absolute;bottom:calc(100% + 3px);left:50%;transform:translate(-50%,4px);border:5px solid transparent;border-top-color:#3d2230;border-bottom:0;opacity:0;pointer-events:none;transition:opacity .15s,transform .15s;z-index:30}
html body.hq-site #hamqadam-main-content .hm-card-v3 [data-tip]:hover::after,html body.hq-site #hamqadam-main-content .hm-card-v3 [data-tip]:hover::before,html body.hq-site #hamqadam-main-content .hm-card-v3 [data-tip]:focus-visible::after,html body.hq-site #hamqadam-main-content .hm-card-v3 [data-tip]:focus-visible::before{opacity:1;transform:translate(-50%,0)}
html body.hq-site #hamqadam-main-content .hm-card-v3 .hm-card-body,html body.hq-site #hamqadam-main-content .hm-card-v3 .hm-match-controls{overflow:visible!important}
</style>
