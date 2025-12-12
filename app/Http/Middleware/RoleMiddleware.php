<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/auth'); // kalau tak login, pergi ke login
        }

        if (Auth::user()->role !== $role) {
            return redirect('/'); // kalau role salah, redirect ke homepage
        }

        return $next($request);
    }
}
