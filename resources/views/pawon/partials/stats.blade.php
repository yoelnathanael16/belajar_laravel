{{-- Baris angka dari AboutStats::angka(); rating hanya tampil bila sudah ada ulasan --}}
<div class="stats">
    @if ($angka['rating'] !== null)
        <div><b>{{ number_format($angka['rating'], 1) }}</b>dari {{ $angka['ulasan'] }} ulasan</div>
    @endif
    <div><b>{{ $angka['menu'] }}</b>Menu rumahan</div>
    @if ($denganTamu ?? false)
        <div><b>{{ $angka['tamu'] }}</b>Tamu per acara</div>
    @endif
</div>
