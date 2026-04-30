<div class="confirm-modal-overlay" data-confirm-overlay hidden>
    <div
        class="confirm-modal"
        data-confirm-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirm-modal-title"
        aria-describedby="confirm-modal-message"
    >
        <button type="button" class="confirm-modal__close" data-confirm-close aria-label="Tutup konfirmasi">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>

        <div class="confirm-modal__hero" aria-hidden="true">
            <span class="confirm-modal__glow confirm-modal__glow--left"></span>
            <span class="confirm-modal__glow confirm-modal__glow--right"></span>
            <span class="confirm-modal__badge" data-confirm-badge>
                <i class="bi bi-exclamation-lg" data-confirm-icon aria-hidden="true"></i>
            </span>
        </div>

        <div class="confirm-modal__body">
            <strong id="confirm-modal-title" data-confirm-title>Konfirmasi</strong>
            <p id="confirm-modal-message" data-confirm-message>Apakah Anda yakin ingin melanjutkan aksi ini?</p>
        </div>

        <div class="confirm-modal__actions">
            <button type="button" class="confirm-modal__button confirm-modal__button--ghost" data-confirm-cancel>
                Batal
            </button>
            <button type="button" class="confirm-modal__button confirm-modal__button--danger" data-confirm-submit>
                Ya, lanjutkan
            </button>
        </div>
    </div>
</div>

@once
    <style>
        .confirm-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 2200;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(8, 22, 52, 0.34);
            backdrop-filter: blur(12px);
            animation: confirm-overlay-enter 0.2s ease-out forwards;
        }

        .confirm-modal-overlay[hidden] {
            display: none !important;
        }

        .confirm-modal-overlay:not([hidden]) {
            display: flex;
        }

        .confirm-modal-overlay.is-leaving {
            animation: confirm-overlay-leave 0.18s ease-in forwards;
        }

        .confirm-modal {
            position: relative;
            width: min(420px, calc(100vw - 32px));
            padding: 26px 26px 24px;
            border: 1px solid rgba(47, 93, 228, 0.12);
            border-radius: 28px;
            background:
                radial-gradient(circle at top center, rgba(47, 93, 228, 0.14), transparent 36%),
                linear-gradient(180deg, rgba(255, 255, 255, 0.99), rgba(247, 251, 255, 0.98));
            box-shadow:
                0 32px 70px rgba(11, 34, 80, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.78);
            text-align: center;
            animation: confirm-modal-enter 0.24s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .confirm-modal.is-leaving {
            animation: confirm-modal-leave 0.18s ease-in forwards;
        }

        .confirm-modal__close {
            position: absolute;
            top: 14px;
            right: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 999px;
            background: rgba(240, 245, 255, 0.92);
            color: #8a9cb8;
            cursor: pointer;
            transition: background 0.18s ease, color 0.18s ease, transform 0.18s ease;
        }

        .confirm-modal__close:hover {
            background: rgba(47, 93, 228, 0.08);
            color: #163c83;
            transform: rotate(90deg);
        }

        .confirm-modal__hero {
            position: relative;
            display: grid;
            place-items: center;
            width: 122px;
            height: 106px;
            margin: 0 auto 10px;
        }

        .confirm-modal__glow {
            position: absolute;
            border-radius: 999px;
            filter: blur(3px);
            opacity: 0.7;
        }

        .confirm-modal__glow--left {
            top: 26px;
            left: 14px;
            width: 22px;
            height: 22px;
            background: rgba(47, 93, 228, 0.12);
        }

        .confirm-modal__glow--right {
            top: 12px;
            right: 18px;
            width: 14px;
            height: 14px;
            background: rgba(47, 93, 228, 0.18);
        }

        .confirm-modal__badge {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 76px;
            height: 76px;
            border-radius: 999px;
            color: #ffffff;
            font-size: 1.7rem;
            box-shadow:
                0 18px 38px rgba(47, 93, 228, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.24);
            background: linear-gradient(180deg, #4b74f3 0%, #2f5de4 100%);
        }

        .confirm-modal.is-danger .confirm-modal__badge {
            background: linear-gradient(180deg, #ff6a80 0%, #ef233c 100%);
            box-shadow:
                0 18px 38px rgba(239, 35, 60, 0.22),
                inset 0 1px 0 rgba(255, 255, 255, 0.24);
        }

        .confirm-modal__body strong {
            display: block;
            margin-bottom: 10px;
            color: var(--admin-text-strong, #102347);
            font-size: 1.3rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .confirm-modal__body p {
            margin: 0;
            color: var(--admin-soft, #6b7f9e);
            font-size: 0.95rem;
            line-height: 1.75;
        }

        .confirm-modal__actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 22px;
        }

        .confirm-modal__button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 134px;
            min-height: 46px;
            padding: 0 18px;
            border-radius: 999px;
            font: inherit;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }

        .confirm-modal__button:hover {
            transform: translateY(-1px);
        }

        .confirm-modal__button--ghost {
            border: 1px solid #d8e3f2;
            background: #ffffff;
            color: #163c83;
        }

        .confirm-modal__button--ghost:hover {
            box-shadow: 0 14px 26px rgba(15, 35, 71, 0.08);
        }

        .confirm-modal__button--danger,
        .confirm-modal__button--primary {
            border: 0;
            color: #ffffff;
        }

        .confirm-modal__button--danger {
            background: linear-gradient(180deg, #ff647d 0%, #ef233c 100%);
            box-shadow: 0 16px 28px rgba(239, 35, 60, 0.2);
        }

        .confirm-modal__button--primary {
            background: linear-gradient(180deg, #4b74f3 0%, #2f5de4 100%);
            box-shadow: 0 16px 28px rgba(47, 93, 228, 0.2);
        }

        @keyframes confirm-overlay-enter {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes confirm-overlay-leave {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        @keyframes confirm-modal-enter {
            from {
                opacity: 0;
                transform: translate3d(0, 14px, 0) scale(0.96);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes confirm-modal-leave {
            from {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }

            to {
                opacity: 0;
                transform: translate3d(0, 10px, 0) scale(0.97);
            }
        }

        @media (max-width: 640px) {
            .confirm-modal-overlay {
                padding: 16px;
            }

            .confirm-modal {
                width: calc(100vw - 24px);
                padding: 24px 18px 20px;
            }

            .confirm-modal__actions {
                flex-direction: column-reverse;
            }

            .confirm-modal__button {
                width: 100%;
            }
        }
    </style>

    <script>
        (() => {
            const initConfirmModal = () => {
                const overlay = document.querySelector('[data-confirm-overlay]');
                const modal = document.querySelector('[data-confirm-modal]');

                if (!overlay || !modal || overlay.dataset.confirmBound === '1') {
                    return;
                }

                overlay.dataset.confirmBound = '1';

                const title = overlay.querySelector('[data-confirm-title]');
                const message = overlay.querySelector('[data-confirm-message]');
                const submitButton = overlay.querySelector('[data-confirm-submit]');
                const closeButtons = overlay.querySelectorAll('[data-confirm-close], [data-confirm-cancel]');
                const icon = overlay.querySelector('[data-confirm-icon]');
                let activeForm = null;
                let activeSubmitter = null;

                const closeModal = () => {
                    modal.classList.add('is-leaving');
                    overlay.classList.add('is-leaving');

                    window.setTimeout(() => {
                        overlay.hidden = true;
                        overlay.classList.remove('is-leaving');
                        modal.classList.remove('is-leaving', 'is-danger');
                    }, 180);

                    activeForm = null;
                    activeSubmitter = null;
                };

                const openModal = (form, submitter) => {
                    activeForm = form;
                    activeSubmitter = submitter ?? null;

                    const modalTitle = form.dataset.confirmTitle || 'Konfirmasi';
                    const modalMessage = form.dataset.confirmMessage || 'Apakah Anda yakin ingin melanjutkan aksi ini?';
                    const modalButton = form.dataset.confirmButton || 'Ya, lanjutkan';
                    const modalVariant = form.dataset.confirmVariant || 'danger';

                    title.textContent = modalTitle;
                    message.textContent = modalMessage;
                    submitButton.textContent = modalButton;

                    modal.classList.toggle('is-danger', modalVariant === 'danger');
                    submitButton.classList.toggle('confirm-modal__button--danger', modalVariant === 'danger');
                    submitButton.classList.toggle('confirm-modal__button--primary', modalVariant !== 'danger');
                    icon.className = modalVariant === 'danger' ? 'bi bi-trash3' : 'bi bi-shield-check';

                    overlay.hidden = false;
                    requestAnimationFrame(() => submitButton.focus());
                };

                document.addEventListener('submit', (event) => {
                    const form = event.target;

                    if (!(form instanceof HTMLFormElement) || !form.matches('[data-confirm-form]')) {
                        return;
                    }

                    if (form.dataset.confirmApproved === '1') {
                        delete form.dataset.confirmApproved;
                        return;
                    }

                    event.preventDefault();
                    openModal(form, event.submitter);
                });

                submitButton?.addEventListener('click', () => {
                    if (!activeForm) {
                        return;
                    }

                    activeForm.dataset.confirmApproved = '1';

                    if (typeof activeForm.requestSubmit === 'function') {
                        activeForm.requestSubmit(activeSubmitter || undefined);
                    } else {
                        activeForm.submit();
                    }

                    closeModal();
                });

                closeButtons.forEach((button) => {
                    button.addEventListener('click', closeModal);
                });

                overlay.addEventListener('click', (event) => {
                    if (event.target === overlay) {
                        closeModal();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !overlay.hidden) {
                        closeModal();
                    }
                });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initConfirmModal, { once: true });
            } else {
                initConfirmModal();
            }
        })();
    </script>
@endonce
