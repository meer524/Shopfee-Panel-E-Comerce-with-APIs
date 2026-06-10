<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // ✅ Step 1 — Check if logged in at all
        if (!auth()->check()) {
            return redirect()->route('admin.login')
                             ->with('error', 'Please login to continue.');
        }

        // ✅ Step 2 — Check if admin role
        if (auth()->user()->role !== 'admin') {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                             ->with('error', 'Access denied. Admins only.');
        }

        return $next($request);
    }
}