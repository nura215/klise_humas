<aside class="panel-sidebar" data-shell-sidebar>
    <a href="{{ route('admin.dashboard') }}" class="panel-brand">
        <img src="{{ asset('images/logo_sidebar.png') }}" alt="KLISE">
    </a>

    <div class="panel-nav-group">
        <span class="panel-nav__section">Overview</span>
        <nav class="panel-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                <span class="panel-nav__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 10.5 12 3l9 7.5"></path>
                        <path d="M5 9.5V21h14V9.5"></path>
                    </svg>
                </span>
                <span>Dashboard</span>
            </a>
        </nav>
    </div>

    <div class="panel-nav-group">
        <span class="panel-nav__section">Management</span>
        <nav class="panel-nav">
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                <span class="panel-nav__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9.5" cy="7" r="3.5"></circle>
                        <path d="M20 8v6"></path>
                        <path d="M17 11h6"></path>
                    </svg>
                </span>
                <span>Management User</span>
            </a>

            <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}">
                <span class="panel-nav__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <path d="M14 2v6h6"></path>
                        <path d="M8 13h8"></path>
                        <path d="M8 17h6"></path>
                    </svg>
                </span>
                <span>Laporan</span>
            </a>
        </nav>
    </div>

    <div class="panel-nav-group">
        <span class="panel-nav__section">Settings</span>
        <nav class="panel-nav">
            <a href="{{ route('beranda') }}" target="_blank" rel="noopener">
                <span class="panel-nav__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M3 12h18"></path>
                        <path d="M12 3a15.3 15.3 0 0 1 4 9 15.3 15.3 0 0 1-4 9 15.3 15.3 0 0 1-4-9 15.3 15.3 0 0 1 4-9Z"></path>
                    </svg>
                </span>
                <span>Portal Publik</span>
            </a>
        </nav>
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
