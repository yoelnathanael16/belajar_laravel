(function(P){
/* tamu melihat ajakan daftar/masuk dari Blade (@guest), form booking hanya ada untuk akun yang sudah masuk */
const u=P.me();
if(!document.getElementById('wiz'))return;
const EV=['Ulang Tahun','Acara Kantor / Organisasi','Reuni / Kumpul Keluarga','Lainnya'].map(e=>[P.ICON[e],e]);
const G=['35-50 orang','50-70 orang','70-100 orang','Lebih dari 100 orang'];
const ST=['Acara','Jumlah Tamu','Waktu','Menu','Konfirmasi'];
const S={step:0,ev:'',g:'',date:'',time:'',cat:'',qty:{},pay:'dp',agree:false,done:false};
/* pembayaran awal sama dengan Booking::bayar_awal di server: lunas = total, DP = minimal Rp200.000;
   total yang tidak lebih dari DP minimal selalu lunas */
const DPMIN=+document.getElementById('wiz').dataset.dpMin;
const payOf=t=>t<=DPMIN?'lunas':S.pay,bayar=t=>payOf(t)==='lunas'?t:DPMIN;
const terms=document.getElementById('ketentuan').innerHTML;
const pane=document.getElementById('pane'),next=document.getElementById('next'),back=document.getElementById('back'),sum=document.getElementById('sum'),steps=document.getElementById('steps');
/* kunci jumlah: "teh" = panas/biasa, "teh|d" = dingin (hanya minuman yang punya harga dingin) */
const items=()=>Object.keys(S.qty).filter(k=>S.qty[k]>0).map(k=>{const[id,v]=k.split('|'),m=P.byId(id),d=v==='d';
 return{m,q:S.qty[k],d,price:d?m.cold:m.price,name:m.name+(d?' (dingin)':m.cold?' (panas)':'')}});
const total=()=>items().reduce((a,x)=>a+x.price*x.q,0);
const today=new Date(),iso=d=>d.toISOString().slice(0,10),fd=s=>{const[y,m,d]=s.split('-');return`${d}-${m}-${y}`};
/* menu khusus Sabtu & Minggu tidak bisa dipilih untuk tanggal hari kerja (server juga menolaknya) */
const weekend=()=>{const d=new Date(S.date+'T00:00').getDay();return d===0||d===6};
const offMenu=m=>m.weekend&&!weekend();
/* jumlah bisa diketik langsung (mis. 100 porsi) atau lewat tombol +/-; batas sama dengan validasi server */
const QMAX=500,clampQ=v=>Math.min(QMAX,Math.max(0,parseInt(v,10)||0));
const sumHtml=()=>{const n=items().reduce((a,x)=>a+x.q,0);return n?`<b>${n} porsi</b> dipilih · Total <b>${P.fmt(total())}</b>`:'Belum ada menu dipilih'};
const qtyRow=(m,k,label,price)=>{const off=offMenu(m);return`<div class="row${off?' off':''}"><div><b>${P.esc(label)}</b><small>${P.fmt(price)}/${m.unit}${off?' · hanya untuk acara Sabtu & Minggu':m.weekend?' (Sabtu & Minggu)':''}</small></div><div class="qty"><button data-i="${k}" data-d="-1" aria-label="Kurangi ${P.esc(label)}"${off?' disabled':''}>−</button><input type="number" class="qn" data-k="${k}" value="${S.qty[k]||0}" min="0" max="${QMAX}" inputmode="numeric" aria-label="Jumlah ${P.esc(label)}"${off?' disabled':''}><button data-i="${k}" data-d="1" aria-label="Tambah ${P.esc(label)}"${off?' disabled':''}>+</button></div></div>`};
const menuRows=m=>{const n=m.name.replace('12k','');return m.cold?qtyRow(m,m.id,n+' · Panas',m.price)+qtyRow(m,m.id+'|d',n+' · Dingin',m.cold):qtyRow(m,m.id,n,m.price)};
const canNext=()=>[S.ev,S.g,S.date&&S.time,items().length,S.agree][S.step];
/* pilihan pembayaran awal di langkah Konfirmasi: DP minimal atau lunas, lalu nominal yang ditransfer dan sisanya */
const payBox=t=>{const b=bayar(t),opt=(v,title,note)=>`<label class="pay-opt"><input type="radio" name="pay" value="${v}"${S.pay===v?' checked':''}><span><b>${title}</b><small>${note}</small></span></label>`;
 return`<fieldset class="pay"><legend>Pembayaran awal</legend>${t>DPMIN
  ?`<div class="pay-opts">${opt('dp','Bayar DP',`Minimal ${P.fmt(DPMIN)}, sisanya dibayar di hari acara`)}${opt('lunas','Bayar lunas',`${P.fmt(t)} sekaligus, tidak ada sisa`)}</div>`
  :`<p class="small">Total tidak lebih dari ${P.fmt(DPMIN)}, jadi dibayar lunas.</p>`}
  <div class="sumt"><div class="dp"><span>Transfer setelah diterima admin</span><b>${payOf(t)==='dp'?'min. ':''}${P.fmt(b)}</b></div><div><span>Sisa, dibayar di hari acara</span><b>${P.fmt(t-b)}</b></div></div></fieldset>`};
function draw(){
 steps.innerHTML=ST.map((s,i)=>`<li class="${i<S.step||S.done?'done':i===S.step?'on':''}"><b>${i<S.step||S.done?'\u2713':i+1}</b>${s}</li>`).join('');
 back.hidden=S.done;next.hidden=S.done;sum.textContent='';
 back.disabled=S.step===0;next.textContent=S.step===4?'Kirim ke WhatsApp Admin':'Lanjut';next.className='btn'+(S.step===4?' wa':'');
 next.disabled=!canNext();
 if(S.step===0)pane.innerHTML=`<h2>Acara apa yang akan Anda selenggarakan?</h2><p class="small">Pilih salah satu jenis acara</p><div class="opts ev">${EV.map(e=>`<button class="opt${S.ev===e[1]?' on':''}" data-v="${e[1]}"><span class="ic" aria-hidden="true">${e[0]}</span>${e[1]}</button>`).join('')}</div>`;
 if(S.step===1)pane.innerHTML=`<h2>Berapa jumlah perkiraan tamu?</h2><p class="small">Pilih rentang jumlah tamu yang akan hadir</p><div class="opts">${G.map(g=>`<button class="opt${S.g===g?' on':''}" data-v="${g}">${g}</button>`).join('')}</div>`;
 if(S.step===2)pane.innerHTML=`<h2>Pilih hari dan jam kedatangan</h2><p class="small">Pilihan jam mengikuti jam buka Pawon Ratu Roso.</p><label>Tanggal<input type="date" id="d" min="${iso(today)}" value="${S.date}"></label><label>Jam<select id="t"><option value="">Pilih jam</option>${[8,9,10,11,12,13,14,15,16].map(h=>{const v=String(h).padStart(2,'0')+'.00 WIB';return`<option${S.time===v?' selected':''}>${v}</option>`}).join('')}</select></label><p class="small">Buka setiap hari, 08.00 - 17.00 WIB. Ketersediaan meja akan dikonfirmasi oleh admin lewat WhatsApp.</p>`;
 if(S.step===3){if(!S.cat)pane.innerHTML=`<h2>Pilih menu dan jumlahnya</h2><p class="small">Pilih kategori menu yang ingin Anda tambahkan</p><div class="cat2"><button class="opt" data-c="f"><span class="ic">${P.ICON.makanan}</span>Makanan<small>${P.menu.filter(m=>!m.drink).length} pilihan menu</small></button><button class="opt" data-c="d"><span class="ic">${P.ICON.minuman}</span>Minuman<small>${P.menu.filter(m=>m.drink).length} pilihan menu</small></button></div>`;
  else{const L=P.menu.filter(m=>(S.cat==='d')===m.drink),on=L.filter(m=>!offMenu(m)),off=L.filter(offMenu);
   pane.innerHTML=`<h2>Pilih menu dan jumlahnya</h2><p class="small"><a href="#" id="bc">\u2190 Pilih kategori</a></p><div class="rows">${on.map(menuRows).join('')}</div>${off.length?`<p class="small rows-note">Menu khusus Sabtu &amp; Minggu tidak bisa dipilih karena tanggal acara Anda (${fd(S.date)}) jatuh di hari kerja.</p><div class="rows">${off.map(menuRows).join('')}</div>`:''}`}
  sum.innerHTML=sumHtml()}
 if(S.step===4)pane.innerHTML=`<h2>Konfirmasi dan kirim ke admin</h2><p class="small">Periksa kembali data Anda, lalu kirim ke WhatsApp admin untuk diproses</p><div class="sumt"><div><span>Jenis Acara</span><b>${S.ev}</b></div><div><span>Jumlah Tamu</span><b>${S.g}</b></div><div><span>Tanggal</span><b>${fd(S.date)}</b></div><div><span>Jam</span><b>${S.time}</b></div><div><span>Menu</span><b>${items().map(x=>`${P.esc(x.name)} x${x.q}`).join('<br>')}</b></div><div><span>Total</span><b>${P.fmt(total())}</b></div></div>${payBox(total())}<section class="terms"><h3>Syarat &amp; Ketentuan</h3>${terms}<label class="agree"><input type="checkbox" id="agree"${S.agree?' checked':''}> Saya sudah membaca dan setuju dengan Syarat &amp; Ketentuan, termasuk pembayaran yang tidak bisa dikembalikan.</label></section><p class="small">Admin akan membalas lewat WhatsApp untuk mengonfirmasi atau menolak pesanan meja Anda.</p>`;
 /* layar sukses: kode pesanan, langkah berikutnya (termasuk DP), lalu tombol */
 document.getElementById('wiz').classList.toggle('is-done',S.done);
 if(S.done)pane.innerHTML=`<div class="sent">
  <span class="sent-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
  <h2>Pesanan terkirim</h2>
  <p class="sent-code">Kode pesanan <b>${S.code}</b></p>
  <ol class="sent-steps">
   <li>Kirim pesan booking ke admin lewat WhatsApp. Jika WhatsApp belum terbuka, tekan tombol di bawah.</li>
   <li>Admin mengecek ketersediaan meja lalu membalas lewat WhatsApp.</li>
   <li>Setelah diterima, transfer ${S.paid.pembayaran==='lunas'?'pelunasan':'DP minimal'} <b>${P.fmt(S.paid.bayar)}</b>. Status pesanan bisa dilihat di Profil.</li>
  </ol>
  <div class="sent-acts"><a class="btn wa btn-lg" href="${S.wa}" target="_blank" rel="noopener">Kirim ke WhatsApp Admin</a><a class="btn ghost" href="${P.url('profil.html')}">Lihat Pesanan Saya</a></div>
  <a class="ulink" href="${P.url('index.html')}">Kembali ke Beranda</a>
 </div>`;
}
pane.onclick=e=>{const t=e.target.closest('button,a');if(!t)return;
 if(t.id==='bc'){e.preventDefault();S.cat='';return draw()}
 if(t.dataset.v){S[S.step===0?'ev':'g']=t.dataset.v}
 else if(t.dataset.c){S.cat=t.dataset.c}
 else if(t.dataset.i){const i=t.dataset.i;S.qty[i]=clampQ((S.qty[i]||0)+ +t.dataset.d)}
 else return;draw()};
/* ketik jumlah: total ikut berubah tiap ketikan tanpa menggambar ulang daftar (kursor tidak hilang) */
pane.oninput=e=>{if(!e.target.classList.contains('qn'))return;S.qty[e.target.dataset.k]=clampQ(e.target.value);sum.innerHTML=sumHtml();next.disabled=!canNext()};
/* pilih seluruh angka saat kolom diklik, jadi "0" langsung tertimpa angka baru */
pane.addEventListener('focusin',e=>{if(e.target.classList.contains('qn'))e.target.select()});
pane.onchange=e=>{if(e.target.classList.contains('qn')){e.target.value=S.qty[e.target.dataset.k]||0;return}
 if(e.target.id==='d'){S.date=e.target.value;
  /* tanggal pindah ke hari kerja: menu khusus Sabtu & Minggu yang sudah dipilih dibuang */
  Object.keys(S.qty).forEach(k=>{if(offMenu(P.byId(k.split('|')[0])))delete S.qty[k]})}if(e.target.id==='t')S.time=e.target.value;if(e.target.id==='agree')S.agree=e.target.checked;if(e.target.name==='pay'){S.pay=e.target.value;const y=scrollY;draw();scrollTo(0,y);return}next.disabled=!canNext()};
back.onclick=()=>{if(S.step===3&&S.cat){S.cat='';return draw()}S.step--;draw()};
next.onclick=async()=>{
 if(S.step<4){S.step++;if(S.step===3)S.cat='';return draw()}
 /* tab WhatsApp dibuka saat klik (supaya tidak diblokir browser), alamatnya diisi setelah server menyimpan */
 const w=window.open('','_blank');
 next.disabled=true;sum.textContent='Mengirim pesanan...';
 try{
  const r=await fetch(P.url('booking.html'),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
   body:JSON.stringify({jenis_acara:S.ev,jumlah_tamu:S.g,tanggal:S.date,jam:S.time.slice(0,5).replace('.',':'),items:items().map(x=>({id:x.m.id,qty:x.q,dingin:x.d})),pembayaran:payOf(total()),setuju:S.agree})});
  const d=await r.json().catch(()=>({}));
  if(!r.ok)throw new Error(d.message||'Pesanan gagal dikirim. Coba lagi.');
  /* kode dan total dari server, bukan hitungan browser */
  const lines=items().map(x=>`- ${x.name} x${x.q}`).join('\n');
  const msg=`Halo admin Pawon Ratu Roso, saya ${u.name} ingin booking.\nKode: ${d.kode}\nAcara: ${S.ev}\nTamu: ${S.g}\nTanggal: ${fd(S.date)}\nJam: ${S.time}\nMenu:\n${lines}\nTotal: ${P.fmt(d.total)}\nPembayaran: ${d.pembayaran==='lunas'?'Lunas':'DP'} ${P.fmt(d.bayar)}\nSaya sudah setuju dengan Syarat & Ketentuan booking.`;
  S.wa=`https://wa.me/${P.WA}?text=${encodeURIComponent(msg)}`;S.code=d.kode;S.paid=d;S.done=true;draw();
  if(w){w.opener=null;w.location.href=S.wa}
 }catch(e){if(w)w.close();next.disabled=false;sum.textContent=e.message}
};
draw();
})(window.Pawon);