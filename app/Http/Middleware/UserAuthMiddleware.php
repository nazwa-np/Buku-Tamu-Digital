<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAuthMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Jika user belum login
        if (!Auth::check()) {
            return redirect()->route('user.login')
                             ->with('error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}
