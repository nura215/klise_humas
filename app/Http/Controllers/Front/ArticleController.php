<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ArticleClick;
use App\Models\MediaReport;
use Carbon\Carbon;
use Illuminate\Http\ResponseHeaderBag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $mediaType = trim($request->string('media_type')->toString());
        $dateFrom = $this->normalizeDateFilter($request->string('date_from')->toString());
        $dateTo = $this->normalizeDateFilter($request->string('date_to')->toString());

        $reports = MediaReport::query()
            ->published()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($builder) use ($search): void {
                    $builder
                        ->where('headline', 'like', '%'.$search.'%')
                        ->orWhere('media_name', 'like', '%'.$search.'%')
                        ->orWhere('reporter_name', 'like', '%'.$search.'%');
                });
            })
            ->when($mediaType !== '', fn ($query) => $query->where('media_type', $mediaType))
            ->when($dateFrom, fn ($query) => $query->whereDate('publish_date', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('publish_date', '<=', $dateTo))
            ->latest('publish_date')
            ->latest('id')
            ->simplePaginate(8)
            ->withQueryString();

        $oldestPublishedAt = MediaReport::query()->published()->oldest('publish_date')->value('publish_date');
        $latestPublishedAt = MediaReport::query()->published()->latest('publish_date')->value('publish_date');
        $defaultDateFrom = $oldestPublishedAt ? Carbon::parse($oldestPublishedAt)->format('Y-m-d') : '';
        $defaultDateTo = $latestPublishedAt ? Carbon::parse($latestPublishedAt)->format('Y-m-d') : '';
        $dateRangeLabel = $this->buildDateRangeLabel(
            $dateFrom ?: $defaultDateFrom,
            $dateTo ?: $defaultDateTo,
        );

        return view('front.berita', [
            'reports' => $reports,
            'mediaTypes' => [
                'SIBER / ONLINE',
                'CETAK HARIAN',
                'CETAK MINGGUAN',
                'CETAK BULANAN',
            ],
            'defaultDateFrom' => $defaultDateFrom,
            'defaultDateTo' => $defaultDateTo,
            'dateRangeLabel' => $dateRangeLabel,
        ]);
    }

    public function show(MediaReport $report): View
    {
        $this->ensurePublished($report);

        $relatedReports = MediaReport::query()
            ->published()
            ->whereKeyNot($report->getKey())
            ->where('media_type', $report->media_type)
            ->latest('publish_date')
            ->take(4)
            ->get();

        if ($relatedReports->count() < 4) {
            $relatedReports = $relatedReports
                ->concat(
                    MediaReport::query()
                        ->published()
                        ->whereKeyNot($report->getKey())
                        ->whereNotIn('id', $relatedReports->modelKeys())
                        ->latest('publish_date')
                        ->take(4 - $relatedReports->count())
                        ->get()
                )
                ->values();
        }

        $latestSidebarReports = MediaReport::query()
            ->published()
            ->whereKeyNot($report->getKey())
            ->latest('publish_date')
            ->take(4)
            ->get();

        $trendingReports = MediaReport::query()
            ->published()
            ->whereKeyNot($report->getKey())
            ->orderByDesc('views_count')
            ->orderByDesc('publish_date')
            ->take(4)
            ->get();

        return view('front.detail-berita', [
            'report' => $report,
            'relatedReports' => $relatedReports,
            'latestSidebarReports' => $latestSidebarReports,
            'trendingReports' => $trendingReports,
        ]);
    }

    public function visit(Request $request, MediaReport $report): RedirectResponse
    {
        $this->ensurePublished($report);

        $targetUrl = $report->article_url ?: $report->proof_url;

        if (blank($targetUrl)) {
            return redirect()
                ->route('articles.show', $report)
                ->with('status', 'Tautan artikel belum tersedia.');
        }

        $request->session()->put('article_last_visited', $report->id);

        ArticleClick::create([
            'media_report_id' => $report->id,
            'session_id' => $request->session()->getId(),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 65535),
        ]);

        $report->increment('views_count');

        return redirect()->away($targetUrl);
    }

    public function proof(Request $request, MediaReport $report): View
    {
        $this->ensurePublished($report);

        $proofFiles = $this->resolveProofFiles($report);
        abort_unless($proofFiles !== [], 404);
        $selectedProof = $proofFiles[$this->resolveProofIndex($request->integer('file', 0), count($proofFiles))];

        return view('front.bukti-berita', [
            'report' => $report,
            'proofFiles' => $proofFiles,
            'selectedProof' => $selectedProof,
            'proofUrl' => $selectedProof['view_url'],
            'downloadUrl' => $selectedProof['download_url'],
            'isImage' => $selectedProof['is_image'],
            'isPdf' => $selectedProof['is_pdf'],
        ]);
    }

    private function normalizeDateFilter(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function buildDateRangeLabel(string $from, string $to): string
    {
        if ($from === '' && $to === '') {
            return 'Semua tanggal';
        }

        $fromLabel = $from !== '' ? Carbon::parse($from)->format('d M Y') : 'Awal';
        $toLabel = $to !== '' ? Carbon::parse($to)->format('d M Y') : 'Sekarang';

        return "Tanggal: {$fromLabel} - {$toLabel}";
    }

    public function proofFile(Request $request, MediaReport $report): BinaryFileResponse
    {
        $this->ensurePublished($report);

        $proofFiles = $this->resolveProofFiles($report);
        $selectedProof = $proofFiles[$this->resolveProofIndex($request->integer('file', 0), count($proofFiles))];

        return response()->file(
            Storage::disk('public')->path($selectedProof['path']),
            [
                'Content-Disposition' => 'inline; filename="'.$selectedProof['name'].'"',
            ]
        );
    }

    public function proofDownload(Request $request, MediaReport $report): BinaryFileResponse
    {
        $this->ensurePublished($report);

        $proofFiles = $this->resolveProofFiles($report);
        $selectedProof = $proofFiles[$this->resolveProofIndex($request->integer('file', 0), count($proofFiles))];

        return response()->download(
            Storage::disk('public')->path($selectedProof['path']),
            $selectedProof['name'],
            disposition: ResponseHeaderBag::DISPOSITION_ATTACHMENT
        );
    }

    private function resolveProofFiles(MediaReport $report): array
    {
        return collect($report->proof_paths_list)
            ->filter(fn (string $path) => Storage::disk('public')->exists($path))
            ->values()
            ->map(function (string $path, int $index) use ($report): array {
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

                return [
                    'path' => $path,
                    'name' => basename($path),
                    'extension' => $extension,
                    'is_image' => in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true),
                    'is_pdf' => $extension === 'pdf',
                    'view_url' => route('articles.proof-file', ['report' => $report, 'file' => $index]),
                    'download_url' => route('articles.proof-download', ['report' => $report, 'file' => $index]),
                    'select_url' => route('articles.proof', ['report' => $report, 'file' => $index]),
                ];
            })
            ->all();
    }

    private function ensurePublished(MediaReport $report): void
    {
        abort_unless($report->is_published, 404);
    }

    private function resolveProofIndex(int $requestedIndex, int $count): int
    {
        abort_unless($count > 0, 404);

        return max(0, min($requestedIndex, $count - 1));
    }
}
