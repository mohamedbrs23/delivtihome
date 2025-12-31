<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (
            !session()->has('admin_logged') ||
            session('admin_ip') !== $request->ip() ||
            session('admin_agent') !== $request->userAgent()
        ) {
            session()->flush(); // détruit la session si info non valide
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
