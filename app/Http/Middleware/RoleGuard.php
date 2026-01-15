<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleGuard
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();

        // Spatie style (recommended)
        if (method_exists($user, 'hasRole')) {
            abort_unless($user->hasRole($role), 403);
            return $next($request);
        }

        // Fallback: if you use users.is_admin boolean
        if ($role === 'admin') abort_unless((bool)($user->is_admin ?? false), 403);
        if ($role === 'cashier') abort_unless(!(bool)($user->is_admin ?? false), 403);

        return $next($request);
    }
}
