window.Pawon=window.Pawon||{};
(function(P){
/* konfigurasi dari Blade: halaman aktif (kunci lama, mis. 'menu.html') dan daftar URL rute */
P.page=document.body.dataset.page||'';
try{P.routes=JSON.parse(document.body.dataset.routes||'{}')}catch(e){P.routes={}}
P.url=f=>{const m=/^([^?#]*)(.*)$/.exec(f);return (P.routes[m[1]]||m[1])+m[2]};
const get=(k,d)=>{try{return JSON.parse(localStorage.getItem(k))??d}catch(e){return d}};
const set=(k,v)=>localStorage.setItem(k,JSON.stringify(v));
P.get=get;P.set=set;
/* pengguna yang sedang masuk ({name,email}) dikirim Blade lewat data-user di <body>; null = tamu */
P.me=()=>{try{return JSON.parse(document.body.dataset.user||'null')}catch(e){return null}};
P.WA='6281213865343';
/* navbar: tombol Profil/Masuk/Daftar di #authSlot sekarang dirender Blade (partials/header) */
const b=document.querySelector('.burger');if(b)b.onclick=()=>{const o=document.getElementById('mainnav').classList.toggle('open');b.setAttribute('aria-expanded',o)};
})(window.Pawon);