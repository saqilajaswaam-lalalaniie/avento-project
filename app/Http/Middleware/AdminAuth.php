<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Arahkan ke rute bernama 'login'
        if (!session('is_admin')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}