/*
 * Pop-up notifikasi pesanan untuk situs pelanggan dan panel admin.
 * Tiap 5 detik (dan saat tab kembali dibuka) browser mengambil ringkasan pesanan dari server,
 * membandingkannya dengan ringkasan terakhir di localStorage, lalu menampilkan pop-up untuk yang berubah.
 * shortcut: polling, bukan WebSocket; cukup untuk demo lokal dan restoran kecil,
 * ganti dengan Laravel Reverb/broadcasting bila admin banyak atau butuh instan.
 */
export function startNotif({ url, key, silent, describe }) {
    if (!url) return;
    let snap = null;
    try { snap = JSON.parse(localStorage.getItem(key)); } catch (e) { snap = null; }
    const box = document.createElement('div');
    box.className = 'toasts';
    box.setAttribute('aria-live', 'polite');
    document.body.appendChild(box);

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    function toast({ title, text, href, link }) {
        const t = document.createElement('div');
        t.className = 'toast';
        t.setAttribute('role', 'status');
        t.innerHTML = `<div><b>${esc(title)}</b><p>${esc(text)}</p>${href ? `<a href="${esc(href)}">${esc(link || 'Lihat')}</a>` : ''}</div>`
            + '<button type="button" aria-label="Tutup notifikasi">✕</button>';
        t.querySelector('button').onclick = () => t.remove();
        box.appendChild(t);
        setTimeout(() => t.remove(), 15000);
    }

    let busy = false;
    async function check() {
        if (document.hidden || busy) return;
        busy = true;
        try {
            const r = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!r.ok) return;
            const { pesanan } = await r.json();
            const first = snap === null;
            snap = snap || {};
            for (const b of pesanan) {
                const now = { status: b.status, jadwal: b.jadwal };
                const old = snap[b.id];
                // perubahan yang baru saja dibuat sendiri (id dari session "diubah") tidak perlu diberitahukan
                if (!first && b.id !== silent && (!old || old.status !== now.status || old.jadwal !== now.jadwal)) {
                    const msg = describe(b, old);
                    if (msg) toast(msg);
                }
                snap[b.id] = now;
            }
            silent = null;
            localStorage.setItem(key, JSON.stringify(snap));
        } catch (e) {
            // server mati sebentar: coba lagi di putaran berikutnya
        } finally {
            busy = false;
        }
    }
    check();
    setInterval(check, 5000);
    document.addEventListener('visibilitychange', check);
}
