<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class TemporaryPasswordController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        if (! $request->user()?->requiresPasswordChange()) {
            return redirect()->route($request->user()->dashboardRouteName());
        }

        return view('auth.temporary-password');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->forceFill([
            'password' => Hash::make($validated['password']),
            'temporary_password' => null,
            'must_change_password' => false,
        ])->save();

        return redirect()
            ->route($request->user()->dashboardRouteName())
            ->with('success', 'Password berhasil diperbarui. Silakan lanjutkan ke dashboard.');
    }
}
