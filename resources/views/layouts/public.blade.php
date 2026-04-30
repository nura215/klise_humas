<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'KLISE')</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo_biru.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="{{ asset('css/front/home.css') }}?v={{ filemtime(public_path('css/front/home.css')) }}">
        @stack('styles')
    </head>
    <body class="public-body @yield('body_class')">
        @include('components.nav-front')

        <main class="public-main">
            <div class="public-container">
                @include('layouts.partials.flash')
            </div>
            @yield('content')
        </main>

        <footer class="site-footer">
            <div class="public-container site-footer__inner">
                <div class="site-footer__brand">
                    <a href="{{ route('beranda') }}" class="site-footer__logo" aria-label="KLISE">
                        <img src="{{ asset('images/logo_footer.png') }}" alt="KLISE">
                    </a>
                    <p>Kumpulan Laporan Informasi Media Besemah.</p>
                    <div class="site-footer__social site-footer__social--brand">
                        <a href="https://www.facebook.com/share/18aB8UWMw1/?mibextid=wwXIfr" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="https://www.instagram.com/diskominfo_pagaralam/" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>

                <div class="site-footer__column">
                    <h3>Berita Populer</h3>
                    <ul class="site-footer__links">
                        @forelse ($footerPopularReports as $report)
                            <li>
                                <a href="{{ route('articles.visit', $report) }}" target="_blank" rel="noopener">
                                    {{ $report->display_title }}
                                </a>
                            </li>
                        @empty
                            <li><span class="site-footer__empty">Belum ada berita populer.</span></li>
                        @endforelse
                    </ul>
                </div>

                <div class="site-footer__column site-footer__column--about">
                    <h3>Tentang Kami</h3>
                    <ul class="site-footer__list">
                        <li>
                            <i class="bi bi-geo-alt"></i>
                            <span>Diskominfo Pagar Alam, Sumatera Selatan</span>
                        </li>
                        <li>
                            <i class="bi bi-telephone"></i>
                            <span>-</span>
                        </li>
                        <li>
                            <i class="bi bi-envelope"></i>
                            <span>humaspagaralam@gmail.com</span>
                        </li>
                    </ul>
                </div>

                <div class="site-footer__column site-footer__column--map">
                    <h3>Lokasi</h3>
                    <div class="site-footer__map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.90040264566!2d103.2012339749755!3d-4.040743895933001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e376b758ec109a3%3A0x1a65f7b6fce0ae5f!2sKOMINFO%20PAGAR%20ALAM!5e0!3m2!1sid!2sid!4v1775740881167!5m2!1sid!2sid"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi Kominfo Pagar Alam"></iframe>
                    </div>
                </div>
            </div>
            <div class="site-footer__bottom">&copy; {{ date('Y') }} Diskominfo Pagar Alam. Hak cipta dilindungi.</div>
        </footer>

        <script src="{{ asset('js/front/app.js') }}?v={{ filemtime(public_path('js/front/app.js')) }}" defer></script>
        @stack('scripts')
    </body>
</html>
