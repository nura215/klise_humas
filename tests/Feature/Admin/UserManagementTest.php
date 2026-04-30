<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

test('admin can create a wartawan with a generated temporary password', function () {
    $admin = User::factory()->admin()->create();

    $response = $this
        ->actingAs($admin)
        ->post(route('admin.users.store'), [
            'name' => 'Wartawan Baru',
            'media_name' => 'Media Uji',
            'email' => 'wartawan-baru@example.com',
        ]);

    $response->assertRedirect(route('admin.users.index'));

    $user = User::where('email', 'wartawan-baru@example.com')->first();

    expect($user)->not->toBeNull();
    expect($user->role)->toBe(UserRole::Wartawan);
    expect($user->must_change_password)->toBeTrue();
    expect($user->temporary_password)->not->toBeNull();
    expect(Hash::check($user->temporary_password, $user->password))->toBeTrue();
});

test('admin can regenerate a temporary password from management user', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create([
        'temporary_password' => null,
        'must_change_password' => false,
    ]);

    $oldPasswordHash = $user->password;

    $response = $this
        ->actingAs($admin)
        ->patch(route('admin.users.update-password', $user));

    $response->assertRedirect();

    $user->refresh();

    expect($user->must_change_password)->toBeTrue();
    expect($user->temporary_password)->not->toBeNull();
    expect($user->password)->not->toBe($oldPasswordHash);
    expect(Hash::check($user->temporary_password, $user->password))->toBeTrue();
});

test('admin can import users from csv with generated temporary passwords', function () {
    $admin = User::factory()->admin()->create();

    $file = UploadedFile::fake()->createWithContent(
        'users.csv',
        "name,media_name,email\nWartawan Import,Media Import,wartawan-import@example.com\n"
    );

    $response = $this
        ->actingAs($admin)
        ->post(route('admin.users.import-excel'), [
            'excel_file' => $file,
        ]);

    $response->assertRedirect(route('admin.users.index'));

    $user = User::where('email', 'wartawan-import@example.com')->first();

    expect($user)->not->toBeNull();
    expect($user->role)->toBe(UserRole::Wartawan);
    expect($user->must_change_password)->toBeTrue();
    expect($user->temporary_password)->not->toBeNull();
    expect(Hash::check($user->temporary_password, $user->password))->toBeTrue();
});
