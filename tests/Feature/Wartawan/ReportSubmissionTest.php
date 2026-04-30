<?php

use App\Models\MediaReport;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

test('wartawan dashboard displays the report form', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('wartawan.dashboard'));

    $response
        ->assertOk()
        ->assertSee('Judul Berita')
        ->assertSee('Tanggal Tayang')
        ->assertSee('Jenis Media')
        ->assertSee('data-article-url-group hidden', false)
        ->assertDontSee('Total Laporan');
});

test('wartawan can submit a report without manually entering name and media', function () {
    Storage::fake('public');

    $user = User::factory()->create([
        'name' => 'Wartawan Uji',
        'media_name' => 'Media Uji',
    ]);

    $response = $this
        ->actingAs($user)
        ->post(route('wartawan.reports.store'), [
            'headline' => 'Judul Laporan Uji',
            'publish_date' => '2026-04-07',
            'media_type' => MediaReport::MEDIA_TYPES[1],
            'article_url' => null,
            'proof_file' => [UploadedFile::fake()->image('bukti.jpg')],
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('wartawan.dashboard'));

    $report = MediaReport::query()->firstOrFail();

    expect($report->reporter_name)->toBe('Wartawan Uji');
    expect($report->media_name)->toBe('Media Uji');
    expect($report->headline)->toBe('Judul Laporan Uji');
    expect($report->publish_date?->toDateString())->toBe('2026-04-07');

    Storage::disk('public')->assertExists($report->proof_path);
});

test('wartawan must upload supporting attachments for print media', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('wartawan.reports.store'), [
            'headline' => 'Judul Laporan Cetak',
            'publish_date' => '2026-04-07',
            'media_type' => MediaReport::MEDIA_TYPES[1],
            'article_url' => null,
        ]);

    $response->assertSessionHasErrors(['proof_file']);
    $response->assertSessionDoesntHaveErrors(['article_url']);
});

test('wartawan can submit an online report without supporting attachments', function () {
    Storage::fake('public');

    Http::fake([
        'https://example.com/*' => Http::response(<<<'HTML'
            <html>
                <head>
                    <title>Judul Preview</title>
                    <meta name="description" content="Deskripsi preview berita online.">
                </head>
            </html>
        HTML, 200),
    ]);

    $user = User::factory()->create([
        'name' => 'Wartawan Uji',
        'media_name' => 'Media Uji',
    ]);
    $uploadedProof = UploadedFile::fake()->image('bukti-online.jpg');
    $expectedProofPath = $uploadedProof->hashName('reports/proof/'.now()->format('Y/m'));

    $response = $this
        ->actingAs($user)
        ->post(route('wartawan.reports.store'), [
            'headline' => 'Judul Laporan Siber',
            'publish_date' => '2026-04-07',
            'media_type' => MediaReport::MEDIA_TYPES[0],
            'article_url' => 'https://example.com/berita/judul-laporan-siber',
            'proof_file' => [$uploadedProof],
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('wartawan.dashboard'));

    $report = MediaReport::query()->firstOrFail();

    expect($report->article_url)->toBe('https://example.com/berita/judul-laporan-siber');
    expect($report->proof_path)->toBeNull();
    expect($report->proof_paths_list)->toBe([]);
    expect($report->preview_title)->toBe('Judul Preview');
    Storage::disk('public')->assertMissing($expectedProofPath);
});

test('wartawan must provide an article link for online media', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('wartawan.reports.store'), [
            'headline' => 'Judul Laporan Siber',
            'publish_date' => '2026-04-07',
            'media_type' => MediaReport::MEDIA_TYPES[0],
        ]);

    $response->assertSessionHasErrors(['article_url']);
    $response->assertSessionDoesntHaveErrors(['proof_file']);
});
