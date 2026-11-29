(function(P){
const root=document.getElementById('menuRoot'),q=document.getElementById('q'),cnt=document.getElementById('count');
const order=['Best Seller','Menu Favorit','Menu Baru','Menu 12k','Menu Khusus Weekend','Menu Daging','Menu Utama','Menu Cemilan','Menu Khas Pawon','Menu Seger-seger',"Menu Ombe'an"];
/* bagian pilihan: Best Seller (dicentang admin) dan Favorit; isinya juga ada di kategori asalnya */
const curated={'Best Seller':{pre:'b',get:()=>P.menu.filter(m=>m.best)},'Menu Favorit':{pre:'f',get:()=>P.fav.map(P.byId)}};
const note={'Best Seller':'Pilihan terlaris kami','Menu 12k':'(Nasi + Sayur + 2 Gorengan + Free Sambel Terasi)','Menu Cemilan':'Serba 12k'};
/* tampilan Kartu (desain Figma) atau Daftar (ringkas); pilihan disimpan di browser */
let view=P.get('pawon_menu_view','card')==='list'?'list':'card';
const toggle=document.querySelector('.viewtoggle');
function render(){const k=q.value.trim().toLowerCase();let n=0;
 const item=view==='list'?P.row:P.card,box=view==='list'?'list':'grid';
 const ok=m=>!k||(m.name+' '+m.desc+' '+m.tags+' '+m.cat).toLowerCase().includes(k);
 root.innerHTML=order.map(o=>{const pick=curated[o];let items=pick?pick.get():P.menu.filter(m=>m.cat.split('|')[0]===o);
  items=items.filter(ok);if(!items.length)return'';if(!pick)n+=items.length;
  let h;if(o==='Menu 12k'){const g={};items.forEach(m=>(g[m.cat.split('|')[1]]=g[m.cat.split('|')[1]]||[]).push(m));
   h=Object.keys(g).map(s=>`<h3 class="sub">${s}</h3><div class="${box}">${g[s].map(item).join('')}</div>`).join('')}
  /* menu pilihan juga tampil di kategorinya sendiri, jadi id-nya diberi awalan supaya tidak kembar */
  else h=`<div class="${box}">${items.map(m=>pick?item(m).replace('id="m-','data-f="').replace('<article',`<article id="${pick.pre}-${m.id}"`):item(m)).join('')}</div>`;
  return`<section class="sec"><h2>${o}${note[o]?`<small>${note[o]}</small>`:''}</h2>${h}</section>`}).join('')||'<p>Menu tidak ditemukan. Coba kata kunci lain atau tanya Pawon lewat chat.</p>';
 cnt.textContent=k?n+' menu ditemukan':n+' menu';
 toggle.querySelectorAll('button').forEach(b=>b.setAttribute('aria-pressed',b.dataset.view===view));}
toggle.onclick=e=>{const b=e.target.closest('button');if(!b||b.dataset.view===view)return;view=b.dataset.view;P.set('pawon_menu_view',view);render()};
q.oninput=render;render();
P.goto=id=>{const el=document.getElementById('m-'+id);if(!el)return;q.value='';render();const t=document.getElementById('m-'+id);t.scrollIntoView({block:'center'});t.classList.add('flash');setTimeout(()=>t.classList.remove('flash'),2200)};
if(location.hash.startsWith('#m-'))setTimeout(()=>P.goto(location.hash.slice(3)),100);
})(window.Pawon);
