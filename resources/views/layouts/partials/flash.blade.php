@php
    $statusMessage = match (session('status')) {
        'profile-updated' => 'Perubahan profil berhasil disimpan.',
        'password-updated' => 'Password berhasil diperbarui.',
        'verification-link-sent' => 'Tautan verifikasi baru sudah dikirim ke email Anda.',
        default => session('status'),
    };

    $flashItems = [];

    if (session('success')) {
        $flashItems[] = [
            'type' => 'success',
            'title' => 'Berhasil',
            'message' => (string) session('success'),
        ];
    }

    if (session('error')) {
        $flashItems[] = [
            'type' => 'error',
            'title' => 'Terjadi Kesalahan',
            'message' => (string) session('error'),
        ];
    }

    if (session('status')) {
        $flashItems[] = [
            'type' => 'info',
            'title' => 'Informasi',
            'message' => (string) $statusMessage,
        ];
    }

    if ($errors->any() && $errors->updatePassword->isEmpty()) {
        $flashItems[] = [
            'type' => 'error',
            'title' => 'Validasi Gagal',
            'message' => (string) $errors->first(),
        ];
    }
@endphp

@if ($flashItems !== [])
    <div class="flash-popup-overlay" data-flash-overlay>
        <div class="flash-popup-stack" aria-live="polite" aria-atomic="true">
            @foreach ($flashItems as $flashItem)
                <div class="flash-popup flash-popup--{{ $flashItem['type'] }}" data-flash-popup role="alert">
                    <button type="button" class="flash-popup__close" data-flash-close aria-label="Tutup notifikasi">
                        <span aria-hidden="true">&times;</span>
                    </button>

                    <div class="flash-popup__hero" aria-hidden="true">
                        <span class="flash-popup__hero-orb flash-popup__hero-orb--left"></span>
                        <span class="flash-popup__hero-orb flash-popup__hero-orb--right"></span>
                        <span class="flash-popup__hero-dot flash-popup__hero-dot--top"></span>
                        <span class="flash-popup__hero-dot flash-popup__hero-dot--left"></span>
                        <span class="flash-popup__hero-dot flash-popup__hero-dot--right"></span>
                        <span class="flash-popup__badge">
                            @if ($flashItem['type'] === 'success')
                                &#10003;
                            @elseif ($flashItem['type'] === 'error')
                                !
                            @else
                                i
                            @endif
                        </span>
                    </div>

                    <div class="flash-popup__body">
                        <strong>{{ $flashItem['title'] }}</strong>
                        <p>{{ $flashItem['message'] }}</p>
                    </div>

                    <button type="button" class="flash-popup__action" data-flash-close>
                        Tutup
                    </button>
                </div>
            @endforeach
        </div>
    </div>
@endif

@once
    <style>
        .flash-popup-overlay {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(9, 22, 52, 0.16);
            backdrop-filter: blur(10px);
            animation: flash-overlay-enter 0.22s ease-out forwards;
        }

        .flash-popup-overlay.is-leaving {
            animation: flash-overlay-leave 0.18s ease-in forwards;
        }

        .flash-popup-stack {
            display: grid;
            gap: 16px;
            width: min(360px, calc(100vw - 32px));
        }

        .flash-popup {
            position: relative;
            display: grid;
            justify-items: center;
            overflow: hidden;
            padding: 22px 24px 24px;
            border: 1px solid rgba(47, 93, 228, 0.1);
            border-radius: 24px;
            background:
                radial-gradient(circle at top center, rgba(47, 93, 228, 0.12), transparent 38%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.99), rgba(247, 251, 255, 0.98));
            box-shadow:
                0 30px 70px rgba(11, 34, 80, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(18px);
            animation: flash-popup-enter 0.26s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            text-align: center;
        }

        .flash-popup.is-leaving {
            animation: flash-popup-leave 0.18s ease-in forwards;
        }

        .flash-popup__close {
            position: absolute;
            top: 12px;
            right: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: 0;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.9);
            color: #9aabc4;
            font: inherit;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease, transform 0.18s ease;
        }

        .flash-popup__close:hover {
            background: rgba(47, 93, 228, 0.08);
            color: #163c83;
            transform: rotate(90deg);
        }

        .flash-popup__hero {
            position: relative;
            display: grid;
            place-items: center;
            width: 112px;
            height: 96px;
            margin-bottom: 8px;
        }

        .flash-popup__hero-orb,
        .flash-popup__hero-dot {
            position: absolute;
            border-radius: 999px;
        }

        .flash-popup__hero-orb {
            filter: blur(2px);
            opacity: 0.6;
        }

        .flash-popup__hero-orb--left {
            top: 20px;
            left: 12px;
            width: 18px;
            height: 18px;
            background: rgba(47, 93, 228, 0.12);
        }

        .flash-popup__hero-orb--right {
            top: 10px;
            right: 14px;
            width: 12px;
            height: 12px;
            background: rgba(47, 93, 228, 0.18);
        }

        .flash-popup__hero-dot {
            width: 6px;
            height: 6px;
            background: rgba(47, 93, 228, 0.2);
        }

        .flash-popup__hero-dot--top {
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
        }

        .flash-popup__hero-dot--left {
            left: 24px;
            bottom: 18px;
        }

        .flash-popup__hero-dot--right {
            right: 24px;
            bottom: 22px;
        }

        .flash-popup__badge {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            border-radius: 999px;
            color: #ffffff;
            font-size: 1.32rem;
            font-weight: 800;
            line-height: 1;
            box-shadow:
                0 18px 36px rgba(47, 93, 228, 0.22),
                inset 0 1px 0 rgba(255, 255, 255, 0.24);
            background: linear-gradient(180deg, #4b74f3 0%, #2f5de4 100%);
        }

        .flash-popup--success {
            border-color: rgba(27, 167, 110, 0.14);
        }

        .flash-popup--success .flash-popup__badge {
            background: linear-gradient(180deg, #8ed966 0%, #49b96f 100%);
            box-shadow:
                0 18px 36px rgba(73, 185, 111, 0.24),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .flash-popup--success .flash-popup__hero-orb--left,
        .flash-popup--success .flash-popup__hero-orb--right,
        .flash-popup--success .flash-popup__hero-dot {
            background: rgba(111, 199, 97, 0.22);
        }

        .flash-popup--error {
            border-color: rgba(239, 35, 60, 0.16);
        }

        .flash-popup--error .flash-popup__badge {
            background: linear-gradient(180deg, #ff647d 0%, #ef233c 100%);
            box-shadow:
                0 18px 36px rgba(239, 35, 60, 0.22),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .flash-popup--error .flash-popup__hero-orb--left,
        .flash-popup--error .flash-popup__hero-orb--right,
        .flash-popup--error .flash-popup__hero-dot {
            background: rgba(239, 35, 60, 0.18);
        }

        .flash-popup__body {
            min-width: 0;
            margin-bottom: 16px;
        }

        .flash-popup__body strong {
            display: block;
            margin-bottom: 8px;
            color: var(--admin-text-strong, var(--klise-text, #102347));
            font-size: 1.18rem;
            font-weight: 800;
            line-height: 1.25;
        }

        .flash-popup__body p {
            margin: 0;
            color: var(--admin-soft, var(--klise-soft, #6b7f9e));
            font-size: 0.88rem;
            line-height: 1.75;
            word-break: break-word;
        }

        .flash-popup__action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 170px;
            min-height: 42px;
            padding: 0 18px;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(180deg, #4b74f3 0%, #2f5de4 100%);
            color: #ffffff;
            font: inherit;
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 16px 28px rgba(47, 93, 228, 0.2);
            transition: transform 0.18s ease, box-shadow 0.2s ease;
        }

        .flash-popup--success .flash-popup__action {
            background: linear-gradient(180deg, #8ed966 0%, #49b96f 100%);
            box-shadow: 0 16px 28px rgba(73, 185, 111, 0.22);
        }

        .flash-popup--error .flash-popup__action {
            background: linear-gradient(180deg, #ff647d 0%, #ef233c 100%);
            box-shadow: 0 16px 28px rgba(239, 35, 60, 0.2);
        }

        .flash-popup__action:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 32px rgba(15, 35, 71, 0.18);
        }

        @keyframes flash-overlay-enter {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes flash-overlay-leave {
            from {
                opacity: 1;
            }

            to {
                opacity: 0;
            }
        }

        @keyframes flash-popup-enter {
            from {
                opacity: 0;
                transform: translate3d(0, 12px, 0) scale(0.96);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes flash-popup-leave {
            from {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }

            to {
                opacity: 0;
                transform: translate3d(0, 8px, 0) scale(0.97);
            }
        }

        @media (max-width: 640px) {
            .flash-popup-overlay {
                padding: 16px;
            }

            .flash-popup-stack {
                width: calc(100vw - 24px);
            }

            .flash-popup {
                padding: 20px 18px 22px;
            }
        }
    </style>

    <script>
        (() => {
            const initFlashPopups = () => {
                document.querySelectorAll('[data-flash-popup]').forEach((popup) => {
                    if (popup.dataset.flashBound === '1') {
                        return;
                    }

                    popup.dataset.flashBound = '1';
                    const overlay = popup.closest('[data-flash-overlay]');

                    const removeOverlayIfEmpty = () => {
                        if (!overlay) {
                            return;
                        }

                        const hasVisiblePopup = overlay.querySelector('[data-flash-popup]');

                        if (hasVisiblePopup) {
                            return;
                        }

                        overlay.classList.add('is-leaving');
                        window.setTimeout(() => overlay.remove(), 180);
                    };

                    const closePopup = () => {
                        popup.classList.add('is-leaving');
                        window.setTimeout(() => {
                            popup.remove();
                            removeOverlayIfEmpty();
                        }, 220);
                    };

                    const closeButton = popup.querySelector('[data-flash-close]');
                    const autoCloseTimer = window.setTimeout(closePopup, 4800);

                    closeButton?.addEventListener('click', () => {
                        window.clearTimeout(autoCloseTimer);
                        closePopup();
                    });
                });

                document.querySelectorAll('[data-flash-overlay]').forEach((overlay) => {
                    if (overlay.dataset.flashOverlayBound === '1') {
                        return;
                    }

                    overlay.dataset.flashOverlayBound = '1';

                    overlay.addEventListener('click', (event) => {
                        if (event.target !== overlay) {
                            return;
                        }

                        overlay.querySelectorAll('[data-flash-popup]').forEach((popup) => {
                            popup.classList.add('is-leaving');
                            window.setTimeout(() => popup.remove(), 180);
                        });

                        overlay.classList.add('is-leaving');
                        window.setTimeout(() => overlay.remove(), 180);
                    });
                });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initFlashPopups, { once: true });
            } else {
                initFlashPopups();
            }
        })();
    </script>
@endonce
