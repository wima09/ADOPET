<footer class="footer">
    <div class="container footer-grid">

        {{-- IKUTI KAMI --}}
        <div>
            <h3>Ikuti Kami</h3>

            <a href="https://www.instagram.com/adopet/"
                target="_blank"
                rel="noopener noreferrer">
                instagram.com/adopet
            </a>

            <a href="https://www.facebook.com/adopet/"
                target="_blank"
                rel="noopener noreferrer">
                facebook.com/adopet
            </a>

            <a href="https://www.tiktok.com/@adopet"
                target="_blank"
                rel="noopener noreferrer">
                tiktok.com/@adopet
            </a>
        </div>

        {{-- NAVIGASI --}}
        <div>
            <h3>Navigasi</h3>

            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('services') }}">Layanan</a>
            <a href="{{ url('/#tentang') }}">Tentang Kami</a>
        </div>

        {{-- HUBUNGI KAMI --}}
        <div>
            <h3>Hubungi Kami</h3>

            <p>Surabaya, Indonesia</p>
            <p>hello@AdoPet.id</p>
            <p>+62 812 0000 0000</p>
        </div>

    </div>

    {{-- COPYRIGHT DI TENGAH --}}
    <div class="container footer-bottom">
        <p>
            &copy; {{ date('Y') }} AdoPet. All rights reserved.
        </p>
    </div>
</footer>