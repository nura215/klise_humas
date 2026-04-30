<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('wartawan password can be updated without current password', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
});

test('admin password can be updated with current password', function () {
    $user = User::factory()->admin()->create();

    $response = $this
        ->actingAs($user)
        ->from('/admin/profile')
        ->put('/password', [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/admin/profile');

    $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
});

test('admin must provide correct current password to update password', function () {
    $user = User::factory()->admin()->create();

    $response = $this
        ->actingAs($user)
        ->from('/admin/profile')
        ->put('/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('updatePassword', 'current_password')
        ->assertRedirect('/admin/profile');
});
