(function(P){
/* pesanan dari database (terbaru dulu); open = menunggu atau diterima */
const os=P.orders(),proc=o=>o.open;
const nOpen=os.filter(proc).length;
document.getElementById('c1').textContent=nOpen;document.getElementById('c2').textContent=os.length;
document.getElementById('n1').textContent=nOpen;document.getElementById('n2').textContent=os.length-nOpen;
const dt=s=>new Date(s+'T00:00').toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'});
const esc=P.esc;
/* ikon acara seperti di desain Figma, digambar sebagai ikon garis (lihat P.ICON di app.js) */
const IC=P.ICON;
const porsi=o=>o.items.reduce((a,i)=>a+i.q,0);
let tab='p';
function show(){const L=os.filter(o=>tab==='p'?proc(o):!proc(o));
 document.getElementById('orders').innerHTML=L.map(o=>`<article class="ord">
  <header><span class="oic" aria-hidden="true">${IC[o.ev]||IC.makanan}</span><div><h3>${esc(o.ev)}</h3><span class="small">Kode Pesanan: <span class="nowrap">${o.code}</span></span></div><span class="badge">${esc(o.status)}</span></header>
  <div class="meta"><span>Tanggal <b>${dt(o.date)}</b></span><span>Jam <b>${o.time}</b></span><span>Tamu <b>${esc(o.g)}</b></span></div>
  ${o.reason?`<p class="reason">Alasan penolakan: ${esc(o.reason)}</p>`:''}
  <details><summary class="small">Lihat detail menu (${porsi(o)} porsi)</summary>${o.items.map(i=>`<div>${esc(i.n)} x${i.q}</div>`).join('')}<b>Total ${P.fmt(o.total)}</b><div class="small">Pembayaran awal (${o.pay}): ${P.fmt(o.bayar)}</div></details>
  ${o.review?`<button type="button" class="btn ghost" data-review="${o.id}">${o.items.some(i=>i.r)?'Ubah Ulasan':'Beri Ulasan'}</button>`:''}
  <a class="btn wa" target="_blank" rel="noopener" href="https://wa.me/${P.WA}?text=${encodeURIComponent('Halo admin, saya ingin menanyakan pesanan '+o.code)}">Hubungi Admin via WhatsApp</a></article>`).join('')||`<p class="small">Belum ada pesanan di sini. <a href="${P.url('booking.html')}">Buat booking baru</a>.</p>`}
/* form ulasan: bintang 1-5 + komentar untuk tiap menu di pesanan yang sudah selesai */
const STAR='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.8l2.8 5.8 6.4.9-4.6 4.5 1.1 6.3L12 17.3l-5.7 3 1.1-6.3-4.6-4.5 6.4-.9z"/></svg>';
let dlg;
function review(o){
 if(!dlg){dlg=document.createElement('dialog');dlg.className='mdetail rdlg';dlg.setAttribute('aria-labelledby','rvTitle');document.body.appendChild(dlg);
  dlg.addEventListener('click',e=>{if(e.target===dlg||e.target.closest('[data-close]'))dlg.close()})}
 const csrf=document.querySelector('meta[name="csrf-token"]').content;
 dlg.innerHTML=`<form method="POST" action="${esc(o.review)}" class="md-body">
  <input type="hidden" name="_token" value="${esc(csrf)}">
  <h2 id="rvTitle">Ulasan untuk ${esc(o.code)}</h2>
  <p class="small">Beri bintang untuk menu yang Anda nikmati. Menu yang tidak diberi bintang dilewati.</p>
  ${o.items.map(i=>`<fieldset class="rv">
   <legend>${esc(i.n)}</legend>
   <div class="rstar">${[5,4,3,2,1].map(s=>`<input type="radio" id="r${i.id}-${s}" name="rating[${i.id}]" value="${s}"${i.r===s?' checked':''}><label for="r${i.id}-${s}" title="${s} bintang">${STAR}<span class="sr-only">${s} bintang</span></label>`).join('')}</div>
   <textarea name="komentar[${i.id}]" rows="2" maxlength="500" placeholder="Komentar (boleh dikosongkan)" aria-label="Komentar untuk ${esc(i.n)}">${esc(i.c)}</textarea>
  </fieldset>`).join('')}
  <div class="rv-acts"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn" type="submit">Kirim Ulasan</button></div>
 </form>`;
 dlg.showModal()}
document.getElementById('orders').addEventListener('click',e=>{const b=e.target.closest('[data-review]');if(b)review(os.find(o=>o.id===+b.dataset.review))});
document.querySelector('.tabs').onclick=e=>{const b=e.target.closest('button');if(!b)return;tab=b.dataset.t;document.querySelectorAll('.tabs button').forEach(x=>x.classList.toggle('on',x===b));show()};
show();
})(window.Pawon);
