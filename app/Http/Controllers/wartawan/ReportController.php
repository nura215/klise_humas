<?php

namespace App\Http\Controllers\Wartawan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wartawan\StoreMediaReportRequest;
use App\Models\MediaReport;
use App\Services\LinkPreviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly LinkPreviewService $linkPreviewService,
    ) {
    }

    public function index(): View
    {
        return view('wartawan.reports.index', [
            'mediaTypes' => MediaReport::MEDIA_TYPES,
        ]);
    }

    public function store(StoreMediaReportRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $isOnlineMedia = $validated['media_type'] === MediaReport::MEDIA_TYPES[0];
        $articleUrl = $isOnlineMedia ? ($validated['article_url'] ?? null) : null;
        $preview = $this->linkPreviewService->fetch($articleUrl);

        $proofPaths = [];

        if (! $isOnlineMedia) {
            $proofDirectory = 'reports/proof/'.now()->format('Y/m');
            $proofPaths = collect($request->file('proof_file', []))
                ->filter()
                ->map(fn ($file) => $file->store($proofDirectory, 'public'))
                ->values()
                ->all();
        }

        $request->user()->reports()->create([
            'reporter_name' => $request->user()->name,
            'media_name' => $request->user()->media_name,
            'headline' => $validated['headline'],
            'publish_date' => $validated['publish_date'],
            'media_type' => $validated['media_type'],
            'article_url' => $articleUrl,
            'preview_title' => $preview['title'] ?: $validated['headline'],
            'preview_description' => $preview['description'],
            'preview_image_url' => $preview['image'],
            'proof_path' => $proofPaths[0] ?? null,
            'proof_paths' => $proofPaths,
        ]);

        return redirect()
            ->route('wartawan.dashboard')
            ->with('success', 'Laporan media berhasil dikirim dan langsung tampil di portal.');
    }
}
