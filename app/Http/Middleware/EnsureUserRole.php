<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * @param  array<int, string>  $roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        $allowedRoles = array_map(
            static fn (string $role): string => UserRole::tryFrom($role)?->value ?? $role,
            $roles,
        );

        if (! in_array($user->role?->value, $allowedRoles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
