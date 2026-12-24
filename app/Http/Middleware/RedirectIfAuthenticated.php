<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * User yang sudah login tidak perlu membuka halaman login/register lagi.
     * Admin diarahkan ke dashboard, user biasa ke halaman utama katalog.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                return redirect(Auth::guard($guard)->user()->is_admin
                    ? route('admin.dashboard.index')
                    : route('homepage'));
            }
        }

        return $next($request);
    }
}
