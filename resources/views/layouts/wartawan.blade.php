<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Wartawan KLISE')</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo_biru.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/admin/app.css') }}?v={{ filemtime(public_path('css/admin/app.css')) }}">
        <link rel="stylesheet" href="{{ asset('css/wartawan/app.css') }}?v={{ filemtime(public_path('css/wartawan/app.css')) }}">
        @stack('styles')
    </head>
    <body class="panel-body @yield('body_class')">
        @php
            $wartawanUser = auth()->user();
            $initials = collect(preg_split('/\s+/', trim((string) $wartawanUser?->name)))
                ->filter()
                ->take(2)
                ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
                ->implode('');
            $hidePageheadOnMobile = trim($__env->yieldContent('pagehead_mobile_inline')) === '1';
            $centerPageheadOnTablet = trim($__env->yieldContent('pagehead_tablet_centered')) === '1';
            $mobileOverlayHero = trim($__env->yieldContent('mobile_overlay_hero')) === '1';
            $mobileHeroPagehead = trim($__env->yieldContent('pagehead_mobile_hero')) === '1';
        @endphp

        <div class="panel-shell">
            @include('components.sidebar-wartawan')
            <button type="button" class="panel-shell__overlay" data-shell-overlay hidden aria-label="Tutup menu samping"></button>

            <div class="panel-main{{ $mobileOverlayHero ? ' panel-main--mobile-overlay' : '' }}">
                @include('components.nav-wartawan')

                <div class="panel-content">
                    <section class="panel-pagehead{{ $hidePageheadOnMobile ? ' panel-pagehead--mobile-inline' : '' }}{{ $centerPageheadOnTablet ? ' panel-pagehead--tablet-centered' : '' }}{{ $mobileHeroPagehead ? ' panel-pagehead--mobile-hero' : '' }}">
                        <div class="panel-pagehead__headline">
                            <h1>@yield('page_title')</h1>
                            @if (trim($__env->yieldContent('page_subtitle')) !== '')
                                <p>@yield('page_subtitle')</p>
                            @endif
                        </div>
                    </section>

                    @include('layouts.partials.flash')
                    @yield('content')
                </div>
            </div>
        </div>

        @include('layouts.partials.password-modal')

        <script src="{{ asset('js/shared/app-shell.js') }}?v={{ filemtime(public_path('js/shared/app-shell.js')) }}" defer></script>
        @stack('scripts')
    </body>
</html>
