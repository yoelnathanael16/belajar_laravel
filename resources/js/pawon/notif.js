/* Pop-up untuk pelanggan yang sudah masuk: pesanan diterima, ditolak, selesai, dibatalkan admin, atau jadwalnya diganti. */
import { startNotif } from '../notif.js';

const d = document.body.dataset;
const TEKS = {
    dikonfirmasi: 'Diterima admin. Silakan transfer pembayaran awal sesuai arahan admin di WhatsApp.',
    ditolak: 'Ditolak admin. Lihat alasannya di Pesanan Saya.',
    selesai: 'Acara selesai. Terima kasih! Anda sekarang bisa memberi ulasan.',
    dibatalkan: 'Pesanan ini dibatalkan.',
};

startNotif({
    url: d.notifUrl,
    key: `pawon_notif_${d.notifKey}`,
    silent: Number(d.diubah) || null,
    describe(b, old) {
        // pesanan baru dibuat sendiri: tidak perlu pop-up
        if (!old) return null;
        const href = d.profileUrl;
        if (old.status !== b.status) return { title: `Pesanan ${b.kode}: ${b.label}`, text: TEKS[b.status] || '', href, link: 'Lihat Pesanan Saya' };
        return { title: `Jadwal ${b.kode} diganti`, text: `Jadwal baru: ${b.jadwal}.`, href, link: 'Lihat Pesanan Saya' };
    },
});
