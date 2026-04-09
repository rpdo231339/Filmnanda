<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('acceso');
        }

        if (!Auth::user()->is_admin) {
            return redirect()->route('reservaciones.index');
        }

        return $next($request);
    }
}