<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class isCitizen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && strtolower(Auth::user()->role) == "citizen") {
            return $next($request);
        } else {
            return redirect()->route('home');
        }
    }
}

\Log::info('Cek middleware citizen', [
    'auth' => Auth::check(),
    'role' => Auth::user()->role ?? null,
]);

