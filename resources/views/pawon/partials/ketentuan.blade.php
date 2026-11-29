{{-- Syarat & Ketentuan booking. Satu sumber: dipakai di halaman /syarat-ketentuan dan langkah Konfirmasi booking. --}}
@php($hari = \App\Models\Booking::BATAS_GANTI_TANGGAL_HARI)
<ol class="terms-list">
    <li>
        <b>Uang muka (DP) {{ \App\Models\Booking::DP_PERSEN }}%.</b>
        Booking berlaku setelah admin menerima pesanan lewat WhatsApp dan DP {{ \App\Models\Booking::DP_PERSEN }}% dari total ditransfer.
        Sisa pembayaran dilunasi di hari acara.
    </li>
    <li>
        <b>DP tidak bisa dikembalikan.</b>
        Uang muka tidak dapat di-refund dengan alasan apa pun.
    </li>
    <li>
        <b>Ganti tanggal satu kali.</b>
        Hubungi admin paling lambat H-{{ $hari }} sebelum acara. DP dipindahkan ke tanggal baru selama meja masih tersedia.
    </li>
    <li>
        <b>Batal mendadak atau tidak datang.</b>
        Pembatalan H-{{ $hari - 1 }} atau kurang, atau tidak datang tanpa kabar, membuat DP hangus dan meja dilepas.
    </li>
    <li>
        <b>Konfirmasi H-1.</b>
        Sehari sebelum acara admin menghubungi Anda lewat WhatsApp untuk memastikan kehadiran dan jumlah tamu.
        Mohon dibalas supaya meja dan masakan disiapkan sesuai jumlah tamu.
    </li>
</ol>
