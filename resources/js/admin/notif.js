/* Pop-up untuk admin: booking baru masuk dan pesanan yang dibatalkan pelanggan. */
import { startNotif } from '../notif.js';

const d = document.body.dataset;
const detail = id => `${d.bookingsUrl}?pesanan=${id}`;

startNotif({
    url: d.notifUrl,
    key: `pawon_admin_notif_${d.notifKey}`,
    silent: Number(d.diubah) || null,
    describe(b, old) {
        if (!old && b.status === 'menunggu') {
            return { title: `Booking baru: ${b.kode}`, text: `${b.nama}, ${b.jadwal}. Menunggu keputusan Anda.`, href: detail(b.id), link: 'Tinjau' };
        }
        if (old && old.status !== b.status && b.status === 'dibatalkan') {
            return { title: `${b.kode} dibatalkan`, text: `${b.nama} membatalkan pesanan untuk ${b.jadwal}.`, href: detail(b.id), link: 'Lihat' };
        }
        return null;
    },
});
