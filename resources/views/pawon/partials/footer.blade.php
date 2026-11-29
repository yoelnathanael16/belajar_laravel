<footer class="foot">
    <div class="foot-col">
        <h2>Pawon Ratu Roso</h2>
        <p>Kanigoro, Tirtomoyo, Kec. Pakis, Kabupaten Malang, Jawa Timur 65154</p>
        {{-- pencarian alamat di Google Maps; ganti dengan link pin resmi bila sudah ada --}}
        <a class="foot-link" href="https://www.google.com/maps/search/?api=1&query={{ urlencode('Pawon Ratu Roso Kanigoro Tirtomoyo Pakis Malang') }}" target="_blank" rel="noopener">Lihat di Google Maps</a>
    </div>
    <div class="foot-col">
        <h3>Jam buka</h3>
        <p>Setiap hari<br><b>08.00 - 17.00 WIB</b></p>
        <a class="foot-link" href="{{ route('booking') }}">Booking meja</a>
        <br><a class="foot-link" href="{{ route('terms') }}">Syarat &amp; ketentuan</a>
    </div>
    <div class="foot-col">
        <h3>Kontak</h3>
        {{-- ikon sesuai desain Figma; aria-label memberi konteks pada tautan --}}
        <ul>
            <li><a href="https://instagram.com/pawonraturoso" aria-label="Instagram @@pawonraturoso">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm5 5.5a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9zm0 2a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM17.5 5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5z"/></svg>
                @@pawonraturoso</a></li>
            <li><a href="https://tiktok.com/@@pawonraturoso" aria-label="TikTok pawonraturoso">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="4"/><path fill="#c9a77d" d="M13.5 6h2.1a3.4 3.4 0 0 0 2.9 2.8v2.1a5.4 5.4 0 0 1-2.9-.9v4.6a4.1 4.1 0 1 1-4.1-4.1h.3v2.1h-.3a2 2 0 1 0 2 2z"/></svg>
                pawonraturoso</a></li>
            <li><a href="https://wa.me/6281213865343" aria-label="WhatsApp +62 812 1386 5343">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.3-1.3A10 10 0 1 0 12 2zm4.6 13.6c-.2.6-1.2 1.1-1.7 1.2-.4.1-1 .1-1.6-.1-3-1-4.9-3.9-5.1-4.1-.1-.2-1.2-1.6-1.2-3s.7-2.1 1-2.4c.3-.3.6-.3.8-.3h.6c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.4.6c-.1.2-.3.3-.1.6.1.2.6 1 1.3 1.6.9.8 1.6 1 1.9 1.1.2.1.4.1.5-.1l.7-.9c.2-.2.4-.2.6-.1l1.8.9c.3.1.4.2.5.3 0 .2 0 .8-.2 1.3z"/></svg>
                +62 812 1386 5343</a></li>
            <li><a href="tel:+6281213865343" aria-label="Telepon +62 812 1386 5343">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg>
                +62 812 1386 5343</a></li>
        </ul>
    </div>
    <small class="foot-copy">&copy; 2026 Pawon Ratu Roso</small>
</footer>
