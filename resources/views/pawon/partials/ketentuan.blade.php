{{-- Syarat & Ketentuan booking. Satu sumber: dipakai di halaman /syarat-ketentuan dan langkah Konfirmasi booking. --}}
@php($hari = \App\Models\Booking::BATAS_GANTI_TANGGAL_HARI)
@php($dpMin = 'Rp' . number_format(\App\Models\Booking::DP_MINIMAL, 0, ',', '.'))
<ol class="terms-list">
    <li>
        <b>DP minimal {{ $dpMin }} atau langsung lunas.</b>
        Booking berlaku setelah admin menerima pesanan lewat WhatsApp dan pembayaran awal ditransfer:
        DP minimal {{ $dpMin }}, atau seluruh total sekaligus. Sisa pembayaran DP dilunasi di hari acara.
    </li>
    <li>
        <b>Pembayaran tidak bisa dikembalikan.</b>
        DP maupun pelunasan yang sudah ditransfer tidak dapat di-refund dengan alasan apa pun.
    </li>
    <li>
        <b>Ganti tanggal satu kali.</b>
        Hubungi admin paling lambat H-{{ $hari }} sebelum acara. Pembayaran dipindahkan ke tanggal baru selama meja masih tersedia.
    </li>
    <li>
        <b>Batal mendadak atau tidak datang.</b>
        Pembatalan H-{{ $hari - 1 }} atau kurang, atau tidak datang tanpa kabar, membuat pembayaran hangus dan meja dilepas.
    </li>
    <li>
        <b>Konfirmasi H-1.</b>
        Sehari sebelum acara admin menghubungi Anda lewat WhatsApp untuk memastikan kehadiran dan jumlah tamu.
        Mohon dibalas supaya meja dan masakan disiapkan sesuai jumlah tamu.
    </li>
</ol>
