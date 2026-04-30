@php
    $passwordModalHasErrors = $errors->updatePassword->isNotEmpty();
@endphp

<div
    class="password-modal{{ $passwordModalHasErrors ? ' is-open' : '' }}"
    data-password-modal
    aria-hidden="{{ $passwordModalHasErrors ? 'false' : 'true' }}"
    @unless ($passwordModalHasErrors) hidden @endunless
>
    <div class="password-modal__dialog" data-password-modal-dialog role="dialog" aria-modal="true" aria-labelledby="password-modal-title">
        <div class="password-modal__header">
            <div>
                <h2 id="password-modal-title">Ganti Password</h2>
            </div>

            <button type="button" class="password-modal__close" data-password-modal-close aria-label="Tutup popup ganti password">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="password-modal__form">
            @csrf
            @method('put')

            <div class="password-modal__grid">
                <label class="password-modal__field">
                    <span>Password Baru</span>
                    <input
                        id="password_modal_password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        required
                    >
                    @if ($errors->updatePassword->has('password'))
                        <small class="password-modal__error">{{ $errors->updatePassword->first('password') }}</small>
                    @endif
                </label>

                <label class="password-modal__field">
                    <span>Konfirmasi Password Baru</span>
                    <input
                        id="password_modal_password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        required
                    >
                    @if ($errors->updatePassword->has('password_confirmation'))
                        <small class="password-modal__error">{{ $errors->updatePassword->first('password_confirmation') }}</small>
                    @endif
                </label>
            </div>

            <div class="password-modal__actions">
                <button type="submit" class="password-modal__submit">Perbarui Password</button>
            </div>
        </form>
    </div>
</div>

@once
    @push('scripts')
        <script>
            (() => {
                const initPasswordModal = () => {
                    const modal = document.querySelector('[data-password-modal]');

                    if (!modal || modal.dataset.passwordModalBound === '1') {
                        return;
                    }

                    modal.dataset.passwordModalBound = '1';

                    const dialog = modal.querySelector('[data-password-modal-dialog]');
                    const firstField = modal.querySelector('input');
                    const openButtons = document.querySelectorAll('[data-password-modal-open]');
                    const closeButtons = modal.querySelectorAll('[data-password-modal-close]');

                    const syncOpenState = (isOpen) => {
                        modal.classList.toggle('is-open', isOpen);
                        modal.hidden = !isOpen;
                        modal.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
                        document.body.classList.toggle('password-modal-open', isOpen);
                    };

                    const closeUserDropdown = (trigger) => {
                        const userMenu = trigger.closest('[data-user-menu]');
                        const toggle = userMenu?.querySelector('[data-user-menu-toggle]');
                        const dropdown = userMenu?.querySelector('[data-user-menu-dropdown]');

                        if (toggle) {
                            toggle.setAttribute('aria-expanded', 'false');
                        }

                        if (dropdown) {
                            dropdown.hidden = true;
                        }
                    };

                    const openModal = () => {
                        syncOpenState(true);

                        window.setTimeout(() => {
                            firstField?.focus({ preventScroll: true });
                        }, 120);
                    };

                    const closeModal = () => {
                        modal.classList.remove('is-open');
                        modal.setAttribute('aria-hidden', 'true');
                        document.body.classList.remove('password-modal-open');

                        window.setTimeout(() => {
                            if (!modal.classList.contains('is-open')) {
                                modal.hidden = true;
                            }
                        }, 180);
                    };

                    openButtons.forEach((button) => {
                        button.addEventListener('click', () => {
                            closeUserDropdown(button);
                            openModal();
                        });
                    });

                    closeButtons.forEach((button) => {
                        button.addEventListener('click', closeModal);
                    });

                    modal.addEventListener('click', (event) => {
                        if (event.target === modal) {
                            closeModal();
                        }
                    });

                    dialog?.addEventListener('click', (event) => {
                        event.stopPropagation();
                    });

                    document.addEventListener('keydown', (event) => {
                        if (event.key === 'Escape' && !modal.hidden) {
                            closeModal();
                        }
                    });

                    if (!modal.hidden) {
                        syncOpenState(true);
                    }
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initPasswordModal, { once: true });
                } else {
                    initPasswordModal();
                }
            })();
        </script>
    @endpush
@endonce
