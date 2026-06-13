<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            if ($user?->role === 'owner') {
                return redirect()->route('owner.dashboard');
            }

            if ($user?->role === 'admin') {
                return redirect()->route('dashboard');
            }

            abort(403);
        }

        return $next($request);
    }
}
