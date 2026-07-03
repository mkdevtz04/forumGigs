<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     * Usage in routes: ->middleware('role:client')
     *                  ->middleware('role:provider')
     *                  ->middleware('role:admin')
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user() || $request->user()->role !== $role) {
            // Redirect to the correct dashboard if already logged in
            if ($request->user()) {
                return match($request->user()->role) {
                    'client'   => redirect()->route('client.dashboard'),
                    'provider' => redirect()->route('provider.dashboard'),
                    'admin'    => redirect()->route('admin.dashboard'),
                    default    => redirect()->route('home'),
                };
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
