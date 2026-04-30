<?php

use Illuminate\Support\Facades\Hash;

test('users with a temporary password are redirected after login', function () {
    $user = \App\Models\User::factory()->withTemporaryPassword('TempPass123')->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'TempPass123',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('password.temporary.edit', absolute: false));
});

test('users with a temporary password can not access protected pages before changing it', function () {
    $user = \App\Models\User::factory()->withTemporaryPassword()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('wartawan.dashboard'));

    $response->assertRedirect(route('password.temporary.edit'));
});

test('users can replace their temporary password', function () {
    $user = \App\Models\User::factory()->withTemporaryPassword()->create();

    $response = $this
        ->actingAs($user)
        ->put(route('password.temporary.update'), [
            'password' => 'NewStrongPass123!',
            'password_confirmation' => 'NewStrongPass123!',
        ]);

    $response->assertRedirect(route('wartawan.dashboard'));

    $user->refresh();

    expect($user->must_change_password)->toBeFalse();
    expect($user->temporary_password)->toBeNull();
    expect(Hash::check('NewStrongPass123!', $user->password))->toBeTrue();
});
