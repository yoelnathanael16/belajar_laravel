/* Helper menu. Item: id,name,desc,price,unit,cat,img,cold,tags,about,bahan[],best,rating,nrev,reviews[] */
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
const esc=s=>P.esc(s);
/* nama & keterangan bisa diubah admin, jadi di-escape sebelum masuk HTML */
/* menu tanpa foto memakai placeholder seukuran foto (4:3), jadi semua kartu sama tinggi */
const PLATE='<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="24" cy="25" r="11"/><circle cx="24" cy="25" r="6.5"/><path d="M8 13v8a3 3 0 0 0 3 3v11M11 13v6M14 13v8a3 3 0 0 1-3 3M40 13c-2.5 2-3.5 5.5-3.5 9h3.5v13"/></svg>';
const STAR='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.8l2.8 5.8 6.4.9-4.6 4.5 1.1 6.3L12 17.3l-5.7 3 1.1-6.3-4.6-4.5 6.4-.9z"/></svg>';
const price=m=>m.cold?`${fmt(m.price)} / ${fmt(m.cold)}`:fmt(m.price);
/* ringkasan bintang: "★ 4.8 (12 ulasan)"; menu tanpa ulasan tidak menampilkan apa-apa */
P.rate=m=>m.rating?`<span class="rate" aria-label="Rating ${m.rating} dari 5, ${m.nrev} ulasan">${STAR}<b>${m.rating.toFixed(1)}</b><span>(${m.nrev})</span></span>`:'';
/* deretan 5 bintang untuk satu ulasan */
const stars=r=>`<span class="stars" aria-label="${r} dari 5 bintang">${[1,2,3,4,5].map(i=>`<i class="${i<=r?'on':''}">${STAR}</i>`).join('')}</span>`;
const best=m=>m.best?'<span class="best">Best Seller</span>':'';
/* nama menu berupa tombol yang membuka detail; ::after tombol menutupi seluruh kartu supaya kartu bisa diklik */
const open=m=>`<button type="button" class="open" data-open="${esc(m.id)}">${esc(m.name)}</button>`;

/* baris untuk tampilan Daftar: nama ..... harga, keterangan di bawah, foto kecil bila ada */
P.row=m=>{const src=m.img?P.img(m.img):'';return`<article class="mrow" id="m-${m.id}">${src?`<img src="${esc(src)}" alt="" loading="lazy">`:''}<div class="mrow-main"><div class="mrow-head"><h3>${open(m)}</h3>${best(m)}<span class="mrow-dots" aria-hidden="true"></span><span class="mrow-price">${price(m)}</span></div><p>${P.rate(m)}${esc(m.desc)}${m.desc?' · ':''}per ${m.unit}${m.cold?' (biasa / dingin)':''}${m.weekend?' · <span class="tag">Sabtu & Minggu</span>':''}</p></div></article>`};
P.card=m=>{const src=m.img?P.img(m.img):'';return`<article class="item" id="m-${m.id}">${src?`<img src="${esc(src)}" alt="${esc(m.name)}" loading="lazy">`:`<div class="ph" role="img" aria-label="Foto ${esc(m.name)} belum tersedia">${PLATE}</div>`}${best(m)}<div class="body"><h3>${open(m)}</h3>${P.rate(m)}<p>${esc(m.desc)}</p>${m.weekend?'<span class="tag">Sabtu & Minggu</span>':''}<div class="pr">${m.cold?`${fmt(m.price)}<span> / dingin ${fmt(m.cold)}</span>`:`${fmt(m.price)}<span> / ${m.unit}</span>`}</div></div></article>`};

/* detail menu: deskripsi, bahan & bumbu, ulasan. Satu <dialog> dipakai ulang untuk semua menu. */
let dlg;
P.detail=id=>{const m=P.byId(id);if(!m)return;
 if(!dlg){dlg=document.createElement('dialog');dlg.className='mdetail';dlg.setAttribute('aria-labelledby','mdTitle');document.body.appendChild(dlg);
  /* klik di luar kotak (di latar gelap) menutup dialog */
  dlg.addEventListener('click',e=>{if(e.target===dlg||e.target.closest('[data-close]'))dlg.close()})}
 const src=m.img?P.img(m.img):'';
 const date=s=>new Date(s+'T00:00').toLocaleDateString('id-ID',{day:'numeric',month:'short',year:'numeric'});
 dlg.innerHTML=`<div class="md-photo">${src?`<img src="${esc(src)}" alt="${esc(m.name)}">`:`<div class="ph" role="img" aria-label="Foto ${esc(m.name)} belum tersedia">${PLATE}</div>`}${best(m)}
  <button type="button" class="md-x" data-close aria-label="Tutup detail"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>
  <div class="md-body">
   <h2 id="mdTitle">${esc(m.name)}</h2>
   <p class="md-meta">${P.rate(m)}<span class="md-price">${price(m)}</span> / ${m.unit}${m.cold?' (biasa / dingin)':''}</p>
   <p>${esc(m.about||m.desc)}</p>
   ${m.weekend?'<span class="tag">Tersedia Sabtu & Minggu</span>':''}
   <h3 class="label">Bahan &amp; bumbu</h3>
   ${m.bahan.length?`<ul class="bahan">${m.bahan.map(b=>`<li>${esc(b)}</li>`).join('')}</ul>`:'<p class="small">Racikan khas Pawon. Tanyakan ke kami bila punya alergi.</p>'}
   <h3 class="label">Ulasan pelanggan</h3>
   ${m.reviews.length?`<ul class="revs">${m.reviews.map(r=>`<li>${stars(r.r)}<p>${esc(r.c)||'<span class="small">Tanpa komentar</span>'}</p><small>${esc(r.by)} · ${date(r.at)}</small></li>`).join('')}</ul>`:'<p class="small">Belum ada ulasan untuk menu ini.</p>'}
   <p class="small">Ulasan hanya bisa diberikan oleh pelanggan yang booking-nya sudah selesai.</p>
  </div>`;
 dlg.showModal()};
document.addEventListener('click',e=>{const b=e.target.closest('[data-open]');if(b)P.detail(b.dataset.open)});
})(window.Pawon);
