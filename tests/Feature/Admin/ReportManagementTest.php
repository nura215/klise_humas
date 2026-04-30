<?php

use App\Models\MediaReport;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

test('admin can see reports in a table layout', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $reporter = User::factory()->create([
        'name' => 'Wartawan Demo',
        'media_name' => 'Media Besemah',
    ]);

    Storage::disk('public')->put('reports/proof/bukti-demo.jpg', 'proof');

    $report = createMediaReport($reporter, [
        'headline' => 'Judul Berita Sangat Panjang Untuk Tabel Admin',
        'article_url' => 'https://example.com/berita/judul-berita-sangat-panjang-sekali-untuk-diuji-di-tabel-admin',
        'proof_path' => 'reports/proof/bukti-demo.jpg',
    ]);

    $response = $this
        ->actingAs($admin)
        ->get(route('admin.reports.index'));

    $response
        ->assertOk()
        ->assertSee('No')
        ->assertSee('Nama')
        ->assertSee('Media')
        ->assertSee('Judul Berita')
        ->assertSee('Tanggal Tayang')
        ->assertSee('Jenis Media')
        ->assertSee('Link Berita')
        ->assertSee('Aksi')
        ->assertSee('Wartawan Demo')
        ->assertSee('Media Besemah')
        ->assertSee('Judul Berita Sangat Panjang Untuk Tabel Admin')
        ->assertSee('Lihat')
        ->assertDontSee('Buka Link Berita')
        ->assertDontSee('Lihat Bukti Terbit');
});

test('admin can view report details and proof', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create([
        'name' => 'Admin KLISE',
    ]);
    $reporter = User::factory()->create([
        'name' => 'Wartawan Demo',
        'media_name' => 'Media Besemah',
    ]);

    Storage::disk('public')->put('reports/proof/bukti-detail.jpg', 'proof');

    $report = createMediaReport($reporter, [
        'headline' => 'Laporan Detail Admin',
        'article_url' => 'https://example.com/berita/laporan-detail-admin',
        'proof_path' => 'reports/proof/bukti-detail.jpg',
        'status' => 'approved',
        'approved_by' => $admin->id,
        'approved_at' => now(),
    ]);

    $response = $this
        ->actingAs($admin)
        ->get(route('admin.reports.show', $report));

    $response
        ->assertOk()
        ->assertSee('Data Laporan')
        ->assertSee('Bukti')
        ->assertSee('Laporan Detail Admin')
        ->assertSee('Wartawan Demo')
        ->assertSee('Media Besemah')
        ->assertSee('https://example.com/berita/laporan-detail-admin')
        ->assertSee('Admin KLISE')
        ->assertSee('Lihat Bukti');
});

test('admin can update report status from the table', function () {
    $admin = User::factory()->admin()->create();
    $reporter = User::factory()->create();
    $report = createMediaReport($reporter, [
        'status' => 'pending',
        'approved_at' => null,
        'approved_by' => null,
    ]);

    $response = $this
        ->actingAs($admin)
        ->from(route('admin.reports.index'))
        ->put(route('admin.reports.update', $report), [
            'status' => 'approved',
        ]);

    $response->assertRedirect(route('admin.reports.index'));

    $report->refresh();

    expect($report->status)->toBe('approved');
    expect($report->approved_by)->toBe($admin->id);
    expect($report->approved_at)->not->toBeNull();
});

test('admin can delete a report from the table', function () {
    $admin = User::factory()->admin()->create();
    $reporter = User::factory()->create();
    $report = createMediaReport($reporter);

    $response = $this
        ->actingAs($admin)
        ->from(route('admin.reports.index'))
        ->delete(route('admin.reports.destroy', $report));

    $response->assertRedirect(route('admin.reports.index'));

    expect(MediaReport::find($report->id))->toBeNull();
});

function createMediaReport(User $user, array $overrides = []): MediaReport
{
    return MediaReport::create(array_merge([
        'user_id' => $user->id,
        'reporter_name' => $user->name,
        'media_name' => $user->media_name ?: 'Media Demo',
        'headline' => 'Laporan Media Demo',
        'publish_date' => '2026-04-07',
        'report_date' => '2026-04-07',
        'media_type' => MediaReport::MEDIA_TYPES[0],
        'article_url' => 'https://example.com/berita/laporan-media-demo',
        'proof_path' => null,
        'status' => 'pending',
    ], $overrides));
}
