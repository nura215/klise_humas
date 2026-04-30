<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Admin KLISE')</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo_biru.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="{{ asset('css/admin/app.css') }}?v={{ filemtime(public_path('css/admin/app.css')) }}">
        @stack('styles')
    </head>
    <body class="panel-body">
        @php
            $adminUser = auth()->user();
            $initials = collect(preg_split('/\s+/', trim((string) $adminUser?->name)))
                ->filter()
                ->take(2)
                ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
                ->implode('');
            $pageTitle = trim($__env->yieldContent('page_title')) ?: 'Dashboard';
            $hidePagehead = trim($__env->yieldContent('hide_pagehead')) === '1';
            $hideBreadcrumbs = trim($__env->yieldContent('hide_breadcrumbs')) === '1';
        @endphp

        <div class="panel-shell">
            @include('components.sidebar-admin')

            <div class="panel-main">
                @include('components.nav-admin')

                <div class="panel-content">
                    @unless ($hidePagehead)
                        <section class="panel-pagehead">
                            @unless ($hideBreadcrumbs)
                                <div class="panel-breadcrumbs">
                                    <span>Dashboard</span>
                                    <i>></i>
                                    <span>{{ $pageTitle }}</span>
                                </div>
                            @endunless

                            <div class="panel-pagehead__headline">
                                <h1>@yield('page_title')</h1>
                                <p>@yield('page_subtitle')</p>
                            </div>
                        </section>
                    @endunless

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
