<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  array<int, string>  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $allowed = collect($roles)
            ->filter()
            ->map(fn (string $role) => strtoupper($role))
            ->contains($user->role instanceof UserRole ? $user->role->value : $user->role);

        if (! $allowed) {
            abort(403, 'Tidak memiliki hak akses.');
        }

        return $next($request);
    }
}

