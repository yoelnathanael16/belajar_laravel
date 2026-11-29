/* Helper menu. Item: id,name,desc,price,unit,cat,img,cold,tags */
window.Pawon=window.Pawon||{};
(function(P){
const fmt=n=>'Rp'+n.toLocaleString('id-ID');
/* Data menu dari tabel menus (dikirim Blade lewat <script id="pawon-menu">, lihat App\Support\MenuCatalog) */
const el=document.getElementById('pawon-menu');
const data=el?JSON.parse(el.textContent):{favorites:[],items:[]};
const DRINK=/Khas|Seger|Ombe/;
P.menu=data.items.map(m=>({...m,drink:DRINK.test(m.cat),weekend:/Weekend/.test(m.cat)}));
P.fav=data.favorites;
P.fmt=fmt;
P.byId=id=>P.menu.find(m=>m.id===id);
/* nama & keterangan bisa diubah admin, jadi di-escape sebelum masuk HTML */
/* menu tanpa foto memakai placeholder seukuran foto (4:3), jadi semua kartu sama tinggi */
const PLATE='<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="24" cy="25" r="11"/><circle cx="24" cy="25" r="6.5"/><path d="M8 13v8a3 3 0 0 0 3 3v11M11 13v6M14 13v8a3 3 0 0 1-3 3M40 13c-2.5 2-3.5 5.5-3.5 9h3.5v13"/></svg>';
/* baris untuk tampilan Daftar: nama ..... harga, keterangan di bawah, foto kecil bila ada */
P.row=m=>{const src=m.img?P.img(m.img):'';return`<article class="mrow" id="m-${m.id}">${src?`<img src="${P.esc(src)}" alt="" loading="lazy">`:''}<div class="mrow-main"><div class="mrow-head"><h3>${P.esc(m.name)}</h3><span class="mrow-dots" aria-hidden="true"></span><span class="mrow-price">${m.cold?`${fmt(m.price)} / ${fmt(m.cold)}`:fmt(m.price)}</span></div><p>${P.esc(m.desc)}${m.desc?' · ':''}per ${m.unit}${m.cold?' (biasa / dingin)':''}${m.weekend?' · <span class="tag">Sabtu & Minggu</span>':''}</p></div></article>`};
P.card=m=>{const src=m.img?P.img(m.img):'';return`<article class="item" id="m-${m.id}">${src?`<img src="${P.esc(src)}" alt="${P.esc(m.name)}" loading="lazy">`:`<div class="ph" role="img" aria-label="Foto ${P.esc(m.name)} belum tersedia">${PLATE}</div>`}<div class="body"><h3>${P.esc(m.name)}</h3><p>${P.esc(m.desc)}</p>${m.weekend?'<span class="tag">Sabtu & Minggu</span>':''}<div class="pr">${m.cold?`${fmt(m.price)}<span> / dingin ${fmt(m.cold)}</span>`:`${fmt(m.price)}<span> / ${m.unit}</span>`}</div></div></article>`};
})(window.Pawon);