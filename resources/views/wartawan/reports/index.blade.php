@extends('layouts.wartawan')

@section('title', 'Dashboard Wartawan - KLISE')
@section('body_class', 'reports-mobile-page')
@section('page_title', 'Buat Laporan')
@section('page_subtitle', 'Laporkan publikasi berita yang sudah tayang')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wartawan/reports.css') }}?v={{ filemtime(public_path('css/wartawan/reports.css')) }}">
@endpush

@section('content')
    @php($selectedMediaType = old('media_type'))
    @php($printableTypes = ['CETAK HARIAN', 'CETAK MINGGUAN', 'CETAK BULANAN'])
    @php($isOnlineMedia = $selectedMediaType === 'SIBER / ONLINE')
    @php($isPrintMedia = in_array($selectedMediaType, $printableTypes, true))
    <section class="report-form-card">
        <form method="POST" action="{{ route('wartawan.reports.store') }}" enctype="multipart/form-data" class="report-form @if (! $isPrintMedia) report-form--single-column @endif" data-report-form>
            @csrf

            <section class="report-form-section-card report-form-section-card--details">
                <div class="report-form-section-card__header">
                    <h2 class="report-form-section-card__title">Detail Berita</h2>
                    <p class="report-form-section-card__copy">Isi informasi utama artikel yang sudah tayang.</p>
                </div>

                <div class="report-form__grid">
                    <div class="report-form__group report-form__group--full report-form__group--headline">
                        <label for="headline">Judul Berita <span class="report-form__required">*</span></label>
                        <input id="headline" name="headline" type="text" value="{{ old('headline') }}" placeholder="Masukkan judul berita" required>
                    </div>

                    <div class="report-form__group report-form__group--date">
                        <label for="publish_date">Tanggal Tayang <span class="report-form__required">*</span></label>
                        <input
                            id="publish_date"
                            name="publish_date"
                            type="date"
                            value="{{ old('publish_date') }}"
                            placeholder="hh/bb/tttt"
                            data-publish-date-input
                            data-mobile-placeholder="hh/bb/tttt"
                            autocomplete="off"
                            required
                        >
                    </div>

                    <div class="report-form__group report-form__group--select">
                        <label for="media_type">Jenis Media <span class="report-form__required">*</span></label>
                        <select id="media_type" name="media_type" data-media-type-select required>
                            <option value="">Pilih jenis media</option>
                            @foreach ($mediaTypes as $mediaType)
                                <option value="{{ $mediaType }}" @selected(old('media_type') === $mediaType)>{{ $mediaType }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="report-form__group report-form__group--link" data-article-url-group @if (! $selectedMediaType) hidden @endif>
                        <label for="article_url">
                            Link Berita
                            <span class="report-form__required" data-article-url-required @if (! $isOnlineMedia) hidden @endif>*</span>
                        </label>
                        <input
                            id="article_url"
                            name="article_url"
                            type="url"
                            value="{{ old('article_url') }}"
                            placeholder="https://contohmedia.com/berita"
                            data-article-url-input
                            data-placeholder-default="https://contohmedia.com/berita"
                            data-placeholder-disabled="Tidak perlu diisi"
                            @if (! $isOnlineMedia) disabled @endif
                            @if ($isOnlineMedia) required @endif
                        >
                    </div>
                </div>
            </section>

            <div class="report-form__actions">
                <button type="submit" class="button-primary report-form__submit">Kirim Laporan</button>
            </div>

            <section class="report-form-section-card report-form-section-card--proof" data-proof-section @if (! $isPrintMedia) hidden @endif>
                <div class="report-form-section-card__header">
                    <h2 class="report-form-section-card__title">Lampiran Media Pendukung <span class="report-form__required" data-proof-required @if (! $isPrintMedia) hidden @endif>*</span></h2>
                    <p class="report-form-section-card__copy" data-proof-copy>
                        @if ($isPrintMedia)
                            Wajib untuk media cetak. Unggah scan, foto koran, atau bukti terbit lainnya.
                        @elseif ($isOnlineMedia)
                            Untuk media siber / online, lampiran file tidak diperlukan.
                        @else
                            Pilih jenis media terlebih dahulu untuk mengatur lampiran pendukung.
                        @endif
                    </p>
                </div>

                <div class="report-form__grid report-form__grid--single report-form__grid--support" data-proof-upload-group @if (! $isPrintMedia) hidden @endif>
                    <div class="report-form__group report-form__group--full report-form__group--proof">
                        <div class="report-upload" data-upload-dropzone>
                            <input
                                id="proof_file"
                                name="proof_file[]"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,.pdf"
                                class="report-upload__input"
                                data-upload-input
                                data-upload-max-files="3"
                                data-upload-max-size="10485760"
                                multiple
                                @if ($isPrintMedia) required @else disabled @endif
                            >

                            <label for="proof_file" class="report-upload__dropzone" data-upload-trigger>
                                <span class="report-upload__icon" aria-hidden="true">
                                    <svg viewBox="0 0 64 64" fill="none">
                                        <path d="M20.5 47h23a11.5 11.5 0 0 0 2.4-22.75 14.5 14.5 0 0 0-28.47 2.66A10.5 10.5 0 0 0 20.5 47Z" fill="currentColor" opacity=".16"/>
                                        <path d="M32 18v18m0-18-7 7m7-7 7 7M24 44h16" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="report-upload__title">Drag & drop file di sini</span>
                                <span class="report-upload__hint">Atau</span>
                                <span class="report-upload__button">Pilih File</span>
                                <span class="report-upload__filename" data-upload-filename>Belum ada file dipilih</span>
                            </label>
                            <p class="report-upload__meta">Format: JPG, JPEG, PNG, WEBP, PDF. Maksimal 3 file, 10 MB per file.</p>
                            <p class="report-upload__status" data-upload-status aria-live="polite"></p>
                        </div>
                    </div>
                </div>
            </section>
        </form>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const initReportUpload = () => {
                document.querySelectorAll('[data-upload-dropzone]').forEach((dropzone) => {
                    if (dropzone.dataset.uploadBound === '1') {
                        return;
                    }

                    dropzone.dataset.uploadBound = '1';

                    const input = dropzone.querySelector('[data-upload-input]');
                    const trigger = dropzone.querySelector('[data-upload-trigger]');
                    const filename = dropzone.querySelector('[data-upload-filename]');
                    const status = dropzone.querySelector('[data-upload-status]');

                    if (!input || !trigger || !filename) {
                        return;
                    }

                    const maxFiles = Number(input.dataset.uploadMaxFiles || 3);
                    const maxSize = Number(input.dataset.uploadMaxSize || 10485760);
                    const acceptedExtensions = input.accept
                        .split(',')
                        .map((value) => value.trim().replace('.', '').toLowerCase())
                        .filter(Boolean);
                    let hasInteracted = false;

                    const formatFilename = (name) => {
                        if (!name || name.length <= 30) {
                            return name;
                        }

                        const dotIndex = name.lastIndexOf('.');
                        const hasExtension = dotIndex > 0 && dotIndex < name.length - 1;
                        const extension = hasExtension ? name.slice(dotIndex) : '';
                        const baseName = hasExtension ? name.slice(0, dotIndex) : name;

                        if (baseName.length <= 18) {
                            return `${baseName}${extension}`;
                        }

                        const prefix = baseName.slice(0, 8);
                        const suffix = baseName.slice(-7);

                        return `${prefix}...${suffix}${extension}`;
                    };

                    const getValidationMessage = (files) => {
                        if (files.length === 0) {
                            return hasInteracted && input.required
                                ? 'Lampiran bukti terbit wajib diunggah sebelum laporan dikirim.'
                                : '';
                        }

                        if (files.length > maxFiles) {
                            return `Maksimal ${maxFiles} file dapat diunggah untuk satu laporan.`;
                        }

                        const invalidType = files.find((file) => {
                            const extension = file.name.split('.').pop()?.toLowerCase() ?? '';
                            return acceptedExtensions.length > 0 && !acceptedExtensions.includes(extension);
                        });

                        if (invalidType) {
                            return 'Format lampiran yang diterima hanya JPG, JPEG, PNG, WEBP, atau PDF.';
                        }

                        const oversized = files.find((file) => file.size > maxSize);

                        if (oversized) {
                            return 'Ukuran setiap file maksimal 10 MB.';
                        }

                        return '';
                    };

                    const summarizeFiles = (files) => {
                        if (files.length === 0) {
                            return 'Belum ada file dipilih';
                        }

                        const firstFile = formatFilename(files[0].name);

                        if (files.length === 1) {
                            return firstFile;
                        }

                        return `${firstFile} +${files.length - 1} file lagi`;
                    };

                    const syncState = () => {
                        const files = Array.from(input.files || []);
                        const validationMessage = getValidationMessage(files);

                        filename.textContent = summarizeFiles(files);
                        filename.title = files.length > 0 ? files.map((file) => file.name).join('\n') : '';
                        input.setCustomValidity(validationMessage);
                        trigger.classList.toggle('has-file', files.length > 0);
                        trigger.classList.toggle('is-invalid', Boolean(validationMessage));

                        if (status) {
                            status.textContent = validationMessage;
                            status.classList.toggle('is-visible', Boolean(validationMessage));
                        }
                    };

                    dropzone.__resetUploadState = () => {
                        hasInteracted = false;
                        input.value = '';
                        input.setCustomValidity('');
                        trigger.classList.remove('is-dragover');
                        syncState();
                    };

                    dropzone.__syncUploadState = syncState;

                    const stopEvent = (event) => {
                        event.preventDefault();
                        event.stopPropagation();
                    };

                    ['dragenter', 'dragover'].forEach((eventName) => {
                        trigger.addEventListener(eventName, (event) => {
                            stopEvent(event);
                            hasInteracted = true;
                            trigger.classList.add('is-dragover');
                        });
                    });

                    ['dragleave', 'dragend'].forEach((eventName) => {
                        trigger.addEventListener(eventName, (event) => {
                            stopEvent(event);
                            trigger.classList.remove('is-dragover');
                        });
                    });

                    trigger.addEventListener('drop', (event) => {
                        stopEvent(event);
                        hasInteracted = true;
                        trigger.classList.remove('is-dragover');

                        const files = event.dataTransfer?.files;

                        if (!files || files.length === 0) {
                            return;
                        }

                        try {
                            input.files = files;
                            input.dispatchEvent(new Event('change', { bubbles: true }));
                        } catch (_) {
                            filename.textContent = formatFilename(files[0].name);
                            filename.title = files[0].name;
                            trigger.classList.add('has-file');
                        }
                    });

                    input.addEventListener('change', () => {
                        hasInteracted = true;
                        syncState();
                    });
                    input.addEventListener('invalid', () => {
                        hasInteracted = true;
                        syncState();
                    });
                    syncState();
                });
            };

            const initMediaTypeBehavior = () => {
                const reportForm = document.querySelector('[data-report-form]');
                const mediaTypeSelect = document.querySelector('[data-media-type-select]');
                const articleUrlGroup = document.querySelector('[data-article-url-group]');
                const articleUrlInput = document.querySelector('[data-article-url-input]');
                const articleUrlRequired = document.querySelector('[data-article-url-required]');
                const proofSection = document.querySelector('[data-proof-section]');
                const proofRequired = document.querySelector('[data-proof-required]');
                const proofCopy = document.querySelector('[data-proof-copy]');
                const proofUploadGroup = document.querySelector('[data-proof-upload-group]');
                const proofUpload = proofSection?.querySelector('[data-upload-dropzone]');
                const proofInput = proofSection?.querySelector('[data-upload-input]');

                if (!mediaTypeSelect || !articleUrlInput || !articleUrlGroup) {
                    return;
                }

                const printableTypes = new Set([
                    'CETAK HARIAN',
                    'CETAK MINGGUAN',
                    'CETAK BULANAN',
                ]);
                const defaultPlaceholder = articleUrlInput.dataset.placeholderDefault || '';
                const disabledPlaceholder = articleUrlInput.dataset.placeholderDisabled || 'Tidak perlu diisi';

                const syncArticleUrlState = () => {
                    const hasSelectedMediaType = mediaTypeSelect.value !== '';
                    const isOnlineMedia = mediaTypeSelect.value === 'SIBER / ONLINE';
                    const isPrintMedia = printableTypes.has(mediaTypeSelect.value);

                    reportForm?.classList.toggle('report-form--single-column', !isPrintMedia);
                    articleUrlGroup.hidden = !hasSelectedMediaType;

                    articleUrlInput.disabled = !isOnlineMedia;
                    articleUrlInput.required = isOnlineMedia;
                    articleUrlInput.placeholder = isOnlineMedia ? defaultPlaceholder : disabledPlaceholder;
                    articleUrlInput.setCustomValidity('');

                    if (articleUrlRequired) {
                        articleUrlRequired.hidden = !isOnlineMedia;
                    }

                    if (!isOnlineMedia) {
                        articleUrlInput.value = '';
                    }

                    if (proofSection && proofInput) {
                        proofSection.hidden = !isPrintMedia;
                        proofUploadGroup.hidden = !isPrintMedia;
                        proofInput.disabled = !isPrintMedia;
                        proofInput.required = isPrintMedia;

                        if (!isPrintMedia) {
                            proofUpload?.__resetUploadState?.();
                        } else {
                            proofUpload?.__syncUploadState?.();
                        }
                    }

                    if (proofRequired) {
                        proofRequired.hidden = !isPrintMedia;
                    }

                    if (proofCopy) {
                        proofCopy.textContent = isPrintMedia
                            ? 'Wajib untuk media cetak. Unggah scan, foto koran, atau bukti terbit lainnya.'
                            : isOnlineMedia
                                ? 'Untuk media siber / online, lampiran file tidak diperlukan.'
                                : 'Pilih jenis media terlebih dahulu untuk mengatur lampiran pendukung.';
                    }
                };

                mediaTypeSelect.addEventListener('change', syncArticleUrlState);
                syncArticleUrlState();
            };

            const initMobileDateField = () => {
                const input = document.querySelector('[data-publish-date-input]');

                if (!input) {
                    return;
                }

                const form = input.form;
                const mobileQuery = window.matchMedia('(max-width: 720px)');
                const mobilePlaceholder = input.dataset.mobilePlaceholder || 'hh/bb/tttt';

                const isValidDateParts = (day, month, year) => {
                    const parsedDate = new Date(year, month - 1, day);

                    return parsedDate.getFullYear() === year
                        && parsedDate.getMonth() === month - 1
                        && parsedDate.getDate() === day;
                };

                const toIsoDate = (value) => {
                    if (!value) {
                        return '';
                    }

                    if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
                        return value;
                    }

                    const match = value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);

                    if (!match) {
                        return '';
                    }

                    const [, dayString, monthString, yearString] = match;
                    const day = Number(dayString);
                    const month = Number(monthString);
                    const year = Number(yearString);

                    if (!isValidDateParts(day, month, year)) {
                        return '';
                    }

                    return `${yearString}-${monthString}-${dayString}`;
                };

                const toDisplayDate = (value) => {
                    if (!value) {
                        return '';
                    }

                    if (/^\d{2}\/\d{2}\/\d{4}$/.test(value)) {
                        return value;
                    }

                    const match = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);

                    if (!match) {
                        return '';
                    }

                    const [, year, month, day] = match;

                    return `${day}/${month}/${year}`;
                };

                const formatTypingValue = (value) => {
                    const digits = value.replace(/\D/g, '').slice(0, 8);

                    if (digits.length <= 2) {
                        return digits;
                    }

                    if (digits.length <= 4) {
                        return `${digits.slice(0, 2)}/${digits.slice(2)}`;
                    }

                    return `${digits.slice(0, 2)}/${digits.slice(2, 4)}/${digits.slice(4)}`;
                };

                const syncMode = () => {
                    if (mobileQuery.matches) {
                        if (input.dataset.mobileMode === '1') {
                            return;
                        }

                        input.type = 'text';
                        input.inputMode = 'numeric';
                        input.maxLength = 10;
                        input.placeholder = mobilePlaceholder;
                        input.value = toDisplayDate(input.value);
                        input.dataset.mobileMode = '1';

                        return;
                    }

                    if (input.dataset.mobileMode !== '1') {
                        return;
                    }

                    const isoValue = toIsoDate(input.value);

                    input.type = 'date';
                    input.removeAttribute('inputmode');
                    input.removeAttribute('maxlength');
                    input.placeholder = '';
                    input.value = isoValue;
                    input.dataset.mobileMode = '0';
                    input.setCustomValidity('');
                };

                input.addEventListener('input', () => {
                    if (input.dataset.mobileMode !== '1') {
                        return;
                    }

                    input.value = formatTypingValue(input.value);
                    input.setCustomValidity('');
                });

                input.addEventListener('blur', () => {
                    if (input.dataset.mobileMode !== '1') {
                        return;
                    }

                    if (input.value === '') {
                        input.setCustomValidity('');
                        return;
                    }

                    if (!toIsoDate(input.value)) {
                        input.setCustomValidity('Format tanggal harus hh/bb/tttt.');
                        input.reportValidity();
                        return;
                    }

                    input.setCustomValidity('');
                });

                form?.addEventListener('submit', (event) => {
                    if (input.dataset.mobileMode !== '1') {
                        return;
                    }

                    const isoValue = toIsoDate(input.value);

                    if (!isoValue) {
                        input.setCustomValidity('Format tanggal harus hh/bb/tttt.');
                        input.reportValidity();
                        event.preventDefault();

                        return;
                    }

                    input.setCustomValidity('');
                    input.value = isoValue;
                });

                const bindMediaQuery = () => {
                    syncMode();
                };

                if (typeof mobileQuery.addEventListener === 'function') {
                    mobileQuery.addEventListener('change', bindMediaQuery);
                } else if (typeof mobileQuery.addListener === 'function') {
                    mobileQuery.addListener(bindMediaQuery);
                }

                syncMode();
            };

            const initReportContentValidation = () => {
                const form = document.querySelector('[data-report-form]');
                const headlineInput = document.getElementById('headline');
                const articleUrlInput = document.querySelector('[data-article-url-input]');

                if (!form || !headlineInput || !articleUrlInput) {
                    return;
                }

                const urlFragmentPattern = /(?:https?:\/\/\S+|www\.\S+)/i;

                const normalizeHeadline = (value) => value.replace(/\s+/g, ' ').trim();

                const getHeadlineMessage = (value) => {
                    if (!value.trim()) {
                        return '';
                    }

                    return urlFragmentPattern.test(value)
                        ? 'Judul berita hanya boleh berisi judul artikel, tanpa link atau URL.'
                        : '';
                };

                const getArticleUrlMessage = (value) => {
                    if (articleUrlInput.disabled) {
                        return '';
                    }

                    const trimmedValue = value.trim();

                    if (trimmedValue === '') {
                        return '';
                    }

                    const urlWithTextMatch = trimmedValue.match(/^(.*?)(https?:\/\/\S+|www\.\S+)(.*)$/i);

                    if (urlWithTextMatch) {
                        const [, beforeText, , afterText] = urlWithTextMatch;

                        if (beforeText.trim() !== '' || afterText.trim() !== '') {
                            return 'Kolom link berita hanya boleh berisi URL tanpa judul, keterangan, atau teks lain.';
                        }
                    }

                    if (/^www\./i.test(trimmedValue)) {
                        return 'Link berita harus diawali http:// atau https://.';
                    }

                    let parsedUrl;

                    try {
                        parsedUrl = new URL(trimmedValue);
                    } catch (error) {
                        return 'Link berita harus berupa URL lengkap yang valid, misalnya https://contohmedia.com/berita.';
                    }

                    if (!['http:', 'https:'].includes(parsedUrl.protocol)) {
                        return 'Link berita harus diawali http:// atau https://.';
                    }

                    return '';
                };

                const validateHeadline = () => {
                    const validationMessage = getHeadlineMessage(headlineInput.value);
                    headlineInput.setCustomValidity(validationMessage);

                    return validationMessage;
                };

                const validateArticleUrl = () => {
                    const validationMessage = getArticleUrlMessage(articleUrlInput.value);
                    articleUrlInput.setCustomValidity(validationMessage);

                    return validationMessage;
                };

                headlineInput.addEventListener('input', () => {
                    headlineInput.setCustomValidity('');
                });

                headlineInput.addEventListener('blur', () => {
                    headlineInput.value = normalizeHeadline(headlineInput.value);

                    if (validateHeadline()) {
                        headlineInput.reportValidity();
                    }
                });

                articleUrlInput.addEventListener('input', () => {
                    articleUrlInput.setCustomValidity('');
                });

                articleUrlInput.addEventListener('blur', () => {
                    articleUrlInput.value = articleUrlInput.value.trim();

                    if (validateArticleUrl()) {
                        articleUrlInput.reportValidity();
                    }
                });

                form.addEventListener('submit', (event) => {
                    headlineInput.value = normalizeHeadline(headlineInput.value);
                    articleUrlInput.value = articleUrlInput.value.trim();

                    const headlineMessage = validateHeadline();

                    if (headlineMessage) {
                        headlineInput.reportValidity();
                        event.preventDefault();

                        return;
                    }

                    const articleUrlMessage = validateArticleUrl();

                    if (articleUrlMessage) {
                        articleUrlInput.reportValidity();
                        event.preventDefault();
                    }
                });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => {
                    initReportUpload();
                    initMediaTypeBehavior();
                    initMobileDateField();
                    initReportContentValidation();
                }, { once: true });
            } else {
                initReportUpload();
                initMediaTypeBehavior();
                initMobileDateField();
                initReportContentValidation();
            }
        })();
    </script>
@endpush
