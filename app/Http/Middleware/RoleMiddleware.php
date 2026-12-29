<?php

// app/Http/Middleware/RoleMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->status !== 'Y') {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['username' => 'Akun tidak aktif.']);
        }

        if (! in_array($user->level, $roles)) {
            abort(403, 'Tidak punya akses.');
        }

        return $next($request);
    }
}
