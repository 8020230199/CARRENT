<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session; // Tambahkan ini
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            // 1. Cek apakah Admin sudah login (Database Auth)
            if (Auth::guard($guard)->check()) {
                return redirect()->route('admin.dashboard');
            }

            // 2. Cek apakah Client sudah login (Session Nama)
            if (Session::has('user_login')) {
                return redirect('/');
            }
        }

        return $next($request);
    }
}
