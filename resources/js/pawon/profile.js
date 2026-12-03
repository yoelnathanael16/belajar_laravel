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
  ${o.open?`<div class="ord-acts">${o.resched?`<button type="button" class="btn ghost" data-resched="${o.id}">Ganti Tanggal</button>`:''}${o.cancel?`<button type="button" class="btn ghost danger" data-cancel="${o.id}">Batalkan Pesanan</button>`:''}</div>
   ${o.resched?'':`<p class="small">${o.reschedDone?'Tanggal pesanan ini sudah pernah diganti, jadi tidak bisa diganti lagi.':'Ganti tanggal hanya bisa paling lambat H-3 sebelum acara.'}</p>`}`:''}
  ${o.review?`<button type="button" class="btn ghost" data-review="${o.id}">${o.items.some(i=>i.r)?'Ubah Ulasan':'Beri Ulasan'}</button>`:''}
  <a class="btn wa" target="_blank" rel="noopener" href="https://wa.me/${P.WA}?text=${encodeURIComponent('Halo admin, saya ingin menanyakan pesanan '+o.code)}">Hubungi Admin via WhatsApp</a></article>`).join('')||`<p class="small">Belum ada pesanan di sini. <a href="${P.url('booking.html')}">Buat booking baru</a>.</p>`}
/* satu <dialog> dipakai ulang untuk ulasan, ganti tanggal, dan pembatalan */
const STAR='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.8l2.8 5.8 6.4.9-4.6 4.5 1.1 6.3L12 17.3l-5.7 3 1.1-6.3-4.6-4.5 6.4-.9z"/></svg>';
const csrf=()=>`<input type="hidden" name="_token" value="${esc(document.querySelector('meta[name="csrf-token"]').content)}">`;
let dlg;
function open(html){
 if(!dlg){dlg=document.createElement('dialog');dlg.className='mdetail rdlg';dlg.setAttribute('aria-labelledby','dlgTitle');document.body.appendChild(dlg);
  dlg.addEventListener('click',e=>{if(e.target===dlg||e.target.closest('[data-close]'))dlg.close()})}
 dlg.innerHTML=html;dlg.showModal()}
/* ganti tanggal: pelanggan memilih tanggal dan jam baru, lalu mengajukannya ke admin lewat WhatsApp.
   Admin mengecek ketersediaan meja dan mengubah jadwal di panel admin. */
const iso=d=>`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
const fd=s=>{const[y,m,d]=s.split('-');return`${d}-${m}-${y}`};
function resched(o){
 const besok=new Date();besok.setDate(besok.getDate()+1);
 open(`<form class="md-body" id="rsForm">
  <h2 id="dlgTitle">Ganti tanggal ${esc(o.code)}</h2>
  <p class="small">Jadwal sekarang: ${dt(o.date)}, ${o.time}. Ganti tanggal hanya bisa satu kali, paling lambat H-3 sebelum acara. Pembayaran ikut pindah ke tanggal baru selama meja masih tersedia.</p>
  <label>Tanggal baru<input type="date" name="d" min="${iso(besok)}" required></label>
  <label>Jam<select name="t" required><option value="">Pilih jam</option>${[8,9,10,11,12,13,14,15,16].map(h=>`<option>${String(h).padStart(2,'0')}.00 WIB</option>`).join('')}</select></label>
  <p class="small">Permintaan dikirim ke admin lewat WhatsApp. Jadwal di Pesanan Saya berubah setelah admin menyetujuinya.</p>
  <div class="rv-acts"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn wa" type="submit">Kirim ke WhatsApp Admin</button></div>
 </form>`);
 document.getElementById('rsForm').onsubmit=e=>{e.preventDefault();const f=new FormData(e.target);
  const msg=`Halo admin Pawon Ratu Roso, saya ingin ganti tanggal pesanan ${o.code}.\nJadwal lama: ${fd(o.date)}, ${o.time}\nJadwal baru: ${fd(f.get('d'))}, ${f.get('t')}\nApakah meja masih tersedia?`;
  window.open(`https://wa.me/${P.WA}?text=${encodeURIComponent(msg)}`,'_blank','noopener');dlg.close()}}
/* pembatalan langsung tercatat di sistem; pesanan yang sudah diterima berarti pembayarannya hangus */
function cancel(o){
 open(`<form method="POST" action="${esc(o.cancel)}" class="md-body">${csrf()}
  <h2 id="dlgTitle">Batalkan ${esc(o.code)}?</h2>
  <p>${o.paid?'Pesanan ini sudah diterima admin. Sesuai Syarat &amp; Ketentuan, pembayaran yang sudah Anda transfer <b>tidak dapat dikembalikan</b>.':'Pesanan ini belum diterima admin, jadi belum ada pembayaran yang hangus.'}</p>
  <p class="small">Pembatalan tidak bisa diurungkan. Untuk acara di tanggal lain, Anda perlu membuat booking baru.</p>
  <div class="rv-acts"><button type="button" class="btn ghost" data-close>Kembali</button><button class="btn danger" type="submit">Ya, Batalkan Pesanan</button></div>
 </form>`)}
/* form ulasan: bintang 1-5 + komentar untuk tiap menu di pesanan yang sudah selesai.
   Minuman yang dipesan panas dan dingin tetap satu ulasan per menu. */
function review(o){
 const menu=o.items.filter((i,k,a)=>a.findIndex(x=>x.id===i.id)===k);
 open(`<form method="POST" action="${esc(o.review)}" class="md-body">${csrf()}
  <h2 id="dlgTitle">Ulasan untuk ${esc(o.code)}</h2>
  <p class="small">Beri bintang untuk menu yang Anda nikmati. Menu yang tidak diberi bintang dilewati.</p>
  ${menu.map(i=>`<fieldset class="rv">
   <legend>${esc(i.rv)}</legend>
   <div class="rstar">${[5,4,3,2,1].map(s=>`<input type="radio" id="r${i.id}-${s}" name="rating[${i.id}]" value="${s}"${i.r===s?' checked':''}><label for="r${i.id}-${s}" title="${s} bintang">${STAR}<span class="sr-only">${s} bintang</span></label>`).join('')}</div>
   <textarea name="komentar[${i.id}]" rows="2" maxlength="500" placeholder="Komentar (boleh dikosongkan)" aria-label="Komentar untuk ${esc(i.rv)}">${esc(i.c)}</textarea>
  </fieldset>`).join('')}
  <div class="rv-acts"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn" type="submit">Kirim Ulasan</button></div>
 </form>`)}
document.getElementById('orders').addEventListener('click',e=>{const b=e.target.closest('[data-review],[data-resched],[data-cancel]');if(!b)return;
 const id=+(b.dataset.review||b.dataset.resched||b.dataset.cancel),o=os.find(x=>x.id===id);
 (b.dataset.review?review:b.dataset.resched?resched:cancel)(o)});
document.querySelector('.tabs').onclick=e=>{const b=e.target.closest('button');if(!b)return;tab=b.dataset.t;document.querySelectorAll('.tabs button').forEach(x=>x.classList.toggle('on',x===b));show()};
show();
})(window.Pawon);
