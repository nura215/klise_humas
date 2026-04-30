<aside class="panel-sidebar" data-shell-sidebar>
    <a href="{{ route('wartawan.dashboard') }}" class="panel-brand">
        <img src="{{ asset('images/logo_sidebar.png') }}" alt="KLISE">
    </a>

    @php
        $wartawanUser = auth()->user();
        $sidebarInitials = collect(preg_split('/\s+/', trim((string) $wartawanUser?->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div class="wartawan-sidebar-profile">
        <div class="wartawan-sidebar-profile__avatar" aria-hidden="true">
            {{ $sidebarInitials !== '' ? $sidebarInitials : 'WR' }}
        </div>
        <div class="wartawan-sidebar-profile__text">
            <strong>{{ $wartawanUser?->name }}</strong>
            <span>{{ $wartawanUser?->media_name ?: 'Media Wartawan' }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="panel-logout">
        @csrf
        <button type="submit" class="panel-logout__button">
            <span class="panel-nav__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <path d="M16 17l5-5-5-5"></path>
                    <path d="M21 12H9"></path>
                </svg>
            </span>
            <span>Logout</span>
        </button>
    </form>
</aside>
