<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            // Not logged in
            return redirect('/login')->with('error', 'You must log in first');
        }

        if (auth()->user()->role !== 'admin') {
            // Logged in but not admin
            return redirect('/')->with('error', 'Access denied');
        }

        // ✅ Allow request to proceed
        return $next($request);
    }
}
