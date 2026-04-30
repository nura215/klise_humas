<?php

namespace App\Http\Requests\Wartawan;

use App\Models\MediaReport;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $headline = preg_replace('/\s+/u', ' ', trim((string) $this->input('headline')));
        $articleUrl = trim((string) $this->input('article_url'));
        $publishDate = trim((string) $this->input('publish_date'));

        $this->merge([
            'headline' => $headline,
            'article_url' => $articleUrl,
        ]);

        if ($publishDate === '' || preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $publishDate) !== 1) {
            return;
        }

        try {
            $normalizedDate = Carbon::createFromFormat('d/m/Y', $publishDate)->format('Y-m-d');
        } catch (\Throwable) {
            return;
        }

        $this->merge([
            'publish_date' => $normalizedDate,
        ]);
    }

    public function rules(): array
    {
        $mediaType = $this->input('media_type');
        $isOnlineMedia = $mediaType === 'SIBER / ONLINE';
        $isPrintMedia = in_array($mediaType, array_slice(MediaReport::MEDIA_TYPES, 1), true);

        return [
            'headline' => [
                'bail',
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value) || ! $this->containsUrlFragment($value)) {
                        return;
                    }

                    $fail('Judul berita hanya boleh berisi judul artikel, tanpa link atau URL.');
                },
            ],
            'publish_date' => ['required', 'date'],
            'media_type' => ['required', Rule::in(MediaReport::MEDIA_TYPES)],
            'article_url' => [
                'bail',
                Rule::excludeIf(! $isOnlineMedia),
                Rule::requiredIf($isOnlineMedia),
                'string',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value) || $value === '') {
                        return;
                    }

                    if ($this->hasTextAroundUrl($value)) {
                        $fail('Kolom link berita hanya boleh berisi URL tanpa judul, keterangan, atau teks lain.');

                        return;
                    }

                    if (preg_match('/^www\./iu', $value) === 1) {
                        $fail('Link berita harus diawali http:// atau https://.');

                        return;
                    }

                    if (filter_var($value, FILTER_VALIDATE_URL) === false) {
                        $fail('Link berita harus berupa URL lengkap yang valid, misalnya https://contohmedia.com/berita.');

                        return;
                    }

                    $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));

                    if (! in_array($scheme, ['http', 'https'], true)) {
                        $fail('Link berita harus diawali http:// atau https://.');
                    }
                },
            ],
            'proof_file' => [Rule::excludeIf(! $isPrintMedia), Rule::requiredIf($isPrintMedia), 'array', 'max:3'],
            'proof_file.*' => [Rule::excludeIf(! $isPrintMedia), 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'headline.required' => 'Judul berita wajib diisi.',
            'article_url.required' => 'Link berita wajib diisi untuk media siber / online.',
            'proof_file.required' => 'Lampiran media pendukung wajib diunggah untuk media cetak sebelum laporan dikirim.',
            'proof_file.array' => 'Lampiran media pendukung tidak valid.',
            'proof_file.max' => 'Maksimal 3 file dapat diunggah untuk satu laporan.',
            'proof_file.*.mimes' => 'Format lampiran yang diterima hanya JPG, JPEG, PNG, WEBP, atau PDF.',
            'proof_file.*.max' => 'Ukuran setiap file maksimal 10 MB.',
        ];
    }

    private function containsUrlFragment(string $value): bool
    {
        return preg_match('/(?:https?:\/\/|www\.)\S+/iu', $value) === 1;
    }

    private function hasTextAroundUrl(string $value): bool
    {
        $trimmedValue = trim($value);

        if ($trimmedValue === '') {
            return false;
        }

        if (preg_match('/^(?<before>.*?)(?<url>(?:https?:\/\/|www\.)\S+)(?<after>.*)$/iu', $trimmedValue, $matches) !== 1) {
            return false;
        }

        return trim((string) ($matches['before'] ?? '')) !== ''
            || trim((string) ($matches['after'] ?? '')) !== '';
    }
}
