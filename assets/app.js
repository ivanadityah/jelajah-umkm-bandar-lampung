(() => {
  const menu=document.querySelector('.menu-toggle'), nav=document.querySelector('.main-nav');
  if(menu&&nav) menu.addEventListener('click',()=>{const open=nav.classList.toggle('open');menu.setAttribute('aria-expanded',String(open));});
  document.querySelectorAll('.view-btn').forEach(btn=>btn.addEventListener('click',()=>{
    document.querySelectorAll('.view-btn').forEach(b=>b.classList.toggle('active',b===btn));
    const layout=document.getElementById('catalog-layout'); if(layout){layout.dataset.view=btn.dataset.view;}
  }));
  const filterForm=document.getElementById('filter-form');
  if(filterForm){
    document.querySelectorAll('select[form="filter-form"]').forEach(select=>select.addEventListener('change',()=>filterForm.requestSubmit()));
  }
  const mapEl=document.getElementById('map');
  if(mapEl&&window.L){
    const items=JSON.parse(mapEl.dataset.items||'[]');
    const map=L.map(mapEl,{scrollWheelZoom:false}).setView([-5.3971,105.2668],12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'© OpenStreetMap contributors'}).addTo(map);
    const credit=document.getElementById('map-credit'); if(credit) credit.textContent='© OpenStreetMap contributors';
    const icon=L.divIcon({className:'custom-pin',html:'<span></span>',iconSize:[22,22],iconAnchor:[11,11]});
    items.forEach(item=>{
      const marker=L.marker([Number(item.latitude),Number(item.longitude)],{icon}).addTo(map);
      marker.bindPopup(`<strong>${escapeHtml(item.name)}</strong><br>${escapeHtml(item.region)}<br><a href="?page=detail&slug=${encodeURIComponent(item.slug)}">Lihat detail →</a>`);
    });
    const empty=document.getElementById('map-empty'); if(empty&&items.length) empty.hidden=true;
    setTimeout(()=>map.invalidateSize(),200);
  }
  document.querySelectorAll('.application-form').forEach(form=>form.addEventListener('submit',e=>{
    if(!form.reportValidity()){e.preventDefault();}
  }));
  function escapeHtml(v){return String(v).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
})();
