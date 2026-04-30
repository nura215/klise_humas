<header class="panel-topbar">
    <div class="panel-topbar__left">
        <button type="button" class="panel-topbar__toggle" data-sidebar-toggle aria-label="Buka menu">
            <span class="panel-topbar__toggle-icon" aria-hidden="true">
                <span class="panel-topbar__toggle-bar"></span>
                <span class="panel-topbar__toggle-bar"></span>
                <span class="panel-topbar__toggle-bar"></span>
            </span>
        </button>
        <div class="panel-topbar__context">
            <span class="panel-topbar__eyebrow">Admin Panel</span>
            <strong>{{ $pageTitle }}</strong>
        </div>
    </div>

    <div class="panel-topbar__right">
        <div class="panel-user-menu" data-user-menu>
            <button
                type="button"
                class="panel-user-menu__toggle"
                data-user-menu-toggle
                aria-expanded="false"
                aria-haspopup="true"
                aria-label="Buka menu pengguna"
            >
                <span class="panel-user-inline">
                    <span class="panel-user-inline__name">{{ $adminUser?->name }}</span>
                    <span class="panel-user-inline__avatar-wrap" aria-hidden="true">
                        <span class="panel-user-inline__avatar">{{ $initials !== '' ? $initials : 'AD' }}</span>
                        <span class="panel-user-inline__status"></span>
                    </span>
                </span>
            </button>

            <div class="panel-user-menu__dropdown" data-user-menu-dropdown hidden>
                <button type="button" class="panel-user-menu__item" data-password-modal-open>
                    <span class="panel-user-menu__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="11" width="16" height="9" rx="2"></rect>
                            <path d="M8 11V8a4 4 0 0 1 8 0v3"></path>
                        </svg>
                    </span>
                    <span>Ganti Password</span>
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="panel-user-menu__item panel-user-menu__item--danger">
                        <span class="panel-user-menu__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <path d="M16 17l5-5-5-5"></path>
                                <path d="M21 12H9"></path>
                            </svg>
                        </span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
