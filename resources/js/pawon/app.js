/* pop-up status pesanan untuk akun yang sudah masuk (semua halaman memuat app.js) */
import './notif.js';
window.Pawon=window.Pawon||{};
(function(P){
/* konfigurasi dari Blade: halaman aktif (kunci lama, mis. 'menu.html') dan daftar URL rute */
P.page=document.body.dataset.page||'';
try{P.routes=JSON.parse(document.body.dataset.routes||'{}')}catch(e){P.routes={}}
P.url=f=>{const m=/^([^?#]*)(.*)$/.exec(f);return (P.routes[m[1]]||m[1])+m[2]};
const get=(k,d)=>{try{return JSON.parse(localStorage.getItem(k))??d}catch(e){return d}};
const set=(k,v)=>localStorage.setItem(k,JSON.stringify(v));
P.get=get;P.set=set;
/* escape teks sebelum dimasukkan ke innerHTML */
P.esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
/* akun dari session Laravel (data-user di layout), null untuk tamu */
P.me=()=>{try{return JSON.parse(document.body.dataset.user||'null')}catch(e){return null}};
/* pesanan milik akun ini, dikirim Blade di halaman Profil (<script id="pawon-orders">) */
P.orders=()=>{const el=document.getElementById('pawon-orders');return el?JSON.parse(el.textContent):[]};
P.WA='6281213865343';
/* ikon garis untuk jenis acara dan kategori booking (pengganti emoji dari desain Figma, artinya sama) */
const svg=d=>`<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${d}</svg>`;
P.ICON={
 'Ulang Tahun':svg('<path d="M4 21h16M5 21v-7a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v7"/><path d="M5 16c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0M12 12V8"/><path d="M12 3.5c1 1.2 1 2.6 0 3.5-1-.9-1-2.3 0-3.5z"/>'),
 'Acara Kantor / Organisasi':svg('<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"/>'),
 'Reuni / Kumpul Keluarga':svg('<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9.5" r="2.5"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0M14.5 15a4.5 4.5 0 0 1 6 5"/>'),
 'Lainnya':svg('<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/>'),
 makanan:svg('<circle cx="12" cy="13" r="7"/><circle cx="12" cy="13" r="4"/><path d="M3 4v4a2 2 0 0 0 2 2v10M5 4v3M21 4c-1.5 1.5-2 3.5-2 6h2v10"/>'),
 minuman:svg('<path d="M6 8h12l-1.5 12a1 1 0 0 1-1 1h-7a1 1 0 0 1-1-1z"/><path d="M5 8h14M14 8l2-5h3"/>')
};
/* Beranda: navbar transparan di atas foto hero, jadi padat setelah halaman di-scroll */
const nav=document.querySelector('.nav');
if(nav&&document.body.classList.contains('home')){const f=()=>nav.classList.toggle('solid',scrollY>40);f();addEventListener('scroll',f,{passive:true})}
const b=document.querySelector('.burger');if(b)b.onclick=()=>{const o=document.getElementById('mainnav').classList.toggle('open');b.setAttribute('aria-expanded',o)};
})(window.Pawon);