<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaReport;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $mediaType = trim((string) $request->string('media_type'));
        $sort = (string) $request->string('sort', 'publish_date');
        $direction = strtolower((string) $request->string('direction', 'desc')) === 'asc' ? 'asc' : 'desc';
        $sortableColumns = [
            'reporter_name' => 'reporter_name',
            'media_name' => 'media_name',
            'headline' => 'headline',
            'publish_date' => 'publish_date',
            'media_type' => 'media_type',
        ];

        if (! array_key_exists($sort, $sortableColumns)) {
            $sort = 'publish_date';
            $direction = 'desc';
        }

        $reports = MediaReport::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($reportQuery) use ($search): void {
                    $reportQuery
                        ->where('headline', 'like', "%{$search}%")
                        ->orWhere('reporter_name', 'like', "%{$search}%")
                        ->orWhere('media_name', 'like', "%{$search}%")
                        ->orWhere('article_url', 'like', "%{$search}%");
                });
            })
            ->when($mediaType !== '', fn ($query) => $query->where('media_type', $mediaType))
            ->orderBy($sortableColumns[$sort], $direction)
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports.index', [
            'reports' => $reports,
            'search' => $search,
            'selectedMediaType' => $mediaType,
            'sort' => $sort,
            'direction' => $direction,
            'mediaTypes' => MediaReport::MEDIA_TYPES,
        ]);
    }

    public function updateStatus(Request $request, MediaReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'is_published' => ['required', 'boolean'],
        ]);

        $report->update([
            'is_published' => (bool) $validated['is_published'],
        ]);

        return back()->with(
            'success',
            'Status laporan berhasil diubah menjadi '.($report->is_published ? 'Published' : 'Draft').'.'
        );
    }

    public function downloadMonthly(Request $request): BinaryFileResponse|RedirectResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
        ]);

        $selectedMonth = Carbon::createFromFormat('Y-m', $validated['month'])->startOfMonth();
        $reports = MediaReport::query()
            ->whereYear('publish_date', $selectedMonth->year)
            ->whereMonth('publish_date', $selectedMonth->month)
            ->orderBy('publish_date')
            ->orderBy('reporter_name')
            ->get();

        if ($reports->isEmpty()) {
            return back()->with('error', 'Tidak ada laporan dengan tanggal tayang pada bulan yang dipilih.');
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan '.strtoupper($selectedMonth->format('M Y')));

        $headers = [
            'No',
            'Nama Wartawan',
            'Media',
            'Judul Berita',
            'Tanggal Tayang',
            'Jenis Media',
            'Link Berita',
            'Link Bukti 1',
            'Gambar Bukti 1',
            'Link Bukti 2',
            'Gambar Bukti 2',
            'Link Bukti 3',
            'Gambar Bukti 3',
        ];

        $sheet->fromArray([$headers], null, 'A1');
        $sheet->freezePane('A2');
        $sheet->setAutoFilter('A1:M1');

        $sheet->getStyle('A1:M1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2F5DE4'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $columnWidths = [
            'A' => 8,
            'B' => 22,
            'C' => 24,
            'D' => 34,
            'E' => 18,
            'F' => 18,
            'G' => 36,
            'H' => 18,
            'I' => 24,
            'J' => 18,
            'K' => 24,
            'L' => 18,
            'M' => 24,
        ];

        foreach ($columnWidths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        $temporaryImages = [];
        $row = 2;

        foreach ($reports as $index => $report) {
            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValue("B{$row}", $report->reporter_name);
            $sheet->setCellValue("C{$row}", $report->media_name);
            $sheet->setCellValue("D{$row}", $report->headline);
            $sheet->setCellValue("E{$row}", $report->publish_date?->format('d-m-Y') ?: '-');
            $sheet->setCellValue("F{$row}", $report->media_type);
            $sheet->setCellValue("G{$row}", $report->article_url ?: '-');

            if ($report->article_url) {
                $sheet->getCell("G{$row}")->getHyperlink()->setUrl($report->article_url);
            }

            $proofFiles = $this->resolveProofFiles($report);

            foreach ([0, 1, 2] as $proofIndex) {
                $linkColumn = chr(ord('H') + ($proofIndex * 2));
                $imageColumn = chr(ord($linkColumn) + 1);
                $proofFile = $proofFiles[$proofIndex] ?? null;

                if (! $proofFile) {
                    $sheet->setCellValue("{$linkColumn}{$row}", '-');
                    $sheet->setCellValue("{$imageColumn}{$row}", '-');
                    continue;
                }

                $sheet->setCellValue("{$linkColumn}{$row}", "Lihat Bukti ".($proofIndex + 1));
                $sheet->getCell("{$linkColumn}{$row}")->getHyperlink()->setUrl($proofFile['view_url']);

                if (! $proofFile['is_image']) {
                    $sheet->setCellValue("{$imageColumn}{$row}", 'File bukan gambar');
                    continue;
                }

                $preparedImage = $this->prepareSpreadsheetImage($proofFile['path']);

                if (! $preparedImage) {
                    $sheet->setCellValue("{$imageColumn}{$row}", 'Gambar tidak tersedia');
                    continue;
                }

                if ($preparedImage['temporary']) {
                    $temporaryImages[] = $preparedImage['path'];
                }

                $drawing = new Drawing();
                $drawing->setName("Bukti {$proofIndex}");
                $drawing->setDescription($proofFile['name']);
                $drawing->setPath($preparedImage['path']);
                $drawing->setCoordinates("{$imageColumn}{$row}");
                $drawing->setOffsetX(6);
                $drawing->setOffsetY(6);
                $drawing->setHeight(86);
                $drawing->setWorksheet($sheet);
            }

            $sheet->getRowDimension($row)->setRowHeight(72);
            $row++;
        }

        $sheet->getStyle('A1:M'.($row - 1))->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getStyle('A1:M'.($row - 1))->getAlignment()->setWrapText(true);

        $tempFile = tempnam(sys_get_temp_dir(), 'klise-reports-');
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);

        foreach ($temporaryImages as $temporaryImage) {
            @unlink($temporaryImage);
        }

        return response()->download(
            $tempFile,
            'laporan-media-'.$selectedMonth->format('Y-m').'.xlsx',
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        )->deleteFileAfterSend(true);
    }

    public function show(MediaReport $report): View
    {
        $proofFiles = $this->resolveProofFiles($report);

        return view('admin.reports.show', [
            'report' => $report,
            'proofFiles' => $proofFiles,
        ]);
    }

    public function destroy(MediaReport $report): RedirectResponse
    {
        $report->delete();

        return back()->with('success', 'Laporan berhasil dihapus.');
    }

    private function resolveProofFiles(MediaReport $report): array
    {
        return collect($report->proof_paths_list)
            ->filter(fn (string $path) => Storage::disk('public')->exists($path))
            ->values()
            ->map(function (string $path, int $index) use ($report): array {
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

                return [
                    'name' => basename($path),
                    'path' => Storage::disk('public')->path($path),
                    'extension' => $extension,
                    'is_image' => in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true),
                    'view_url' => route('articles.proof-file', ['report' => $report, 'file' => $index]),
                    'download_url' => route('articles.proof-download', ['report' => $report, 'file' => $index]),
                ];
            })
            ->all();
    }

    private function prepareSpreadsheetImage(string $path): ?array
    {
        if (! is_file($path)) {
            return null;
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'], true)) {
            return [
                'path' => $path,
                'temporary' => false,
            ];
        }

        if (! function_exists('imagecreatefromstring') || ! function_exists('imagepng')) {
            return null;
        }

        $binary = @file_get_contents($path);

        if ($binary === false) {
            return null;
        }

        $image = @imagecreatefromstring($binary);

        if (! $image) {
            return null;
        }

        $temporaryBase = tempnam(sys_get_temp_dir(), 'klise-proof-');

        if ($temporaryBase === false) {
            imagedestroy($image);

            return null;
        }

        $temporaryImage = $temporaryBase.'.png';
        @unlink($temporaryBase);

        if (! @imagepng($image, $temporaryImage)) {
            imagedestroy($image);
            @unlink($temporaryImage);

            return null;
        }

        imagedestroy($image);

        return [
            'path' => $temporaryImage,
            'temporary' => true,
        ];
    }
}
