@php
    $homeUrl = route('beranda');
    $articlesUrl = route('articles.index');
    $statisticsUrl = route('statistics.index');
    $contactUrl = route('contact.index');
    $dashboardUrl = auth()->check() ? route(auth()->user()->dashboardRouteName()) : route('login');
@endphp

<header class="site-header">
    <div class="site-header__inner">
        <a href="{{ route('beranda') }}" class="site-brand">
            <img src="{{ asset('images/logo_biru.png') }}" alt="KLISE">
        </a>

        <button type="button" class="site-header__toggle" data-nav-toggle aria-label="Buka navigasi">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="site-nav" data-nav-menu>
            <div class="site-nav__links">
                <a href="{{ $homeUrl }}" class="site-nav__link {{ request()->routeIs('home', 'beranda') ? 'is-active' : '' }}">Beranda</a>
                <a href="{{ $articlesUrl }}" class="site-nav__link {{ request()->routeIs('articles.*') ? 'is-active' : '' }}">Berita</a>
                <a href="{{ $statisticsUrl }}" class="site-nav__link {{ request()->routeIs('statistics.*') ? 'is-active' : '' }}">Statistik</a>
                <a href="{{ $contactUrl }}" class="site-nav__link {{ request()->routeIs('contact.*') ? 'is-active' : '' }}">Kontak</a>
            </div>

            <form method="GET" action="{{ $articlesUrl }}" class="site-nav__search" role="search">
                <button type="submit" class="site-nav__search-button" aria-label="Cari berita">
                    <i class="bi bi-search"></i>
                </button>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari berita..." aria-label="Cari berita">
            </form>

            <a href="{{ $dashboardUrl }}" class="site-nav__login">{{ auth()->check() ? 'Dashboard' : 'Login' }}</a>
        </nav>
    </div>
</header>
