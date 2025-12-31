<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminSessionMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('admin_logged')) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
