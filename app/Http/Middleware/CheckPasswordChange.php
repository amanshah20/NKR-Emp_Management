<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow access to change password route
        if ($request->routeIs('change-password') || $request->routeIs('change-password.post') || $request->routeIs('logout')) {
            return $next($request);
        }

        // Check if user needs to change password
        if (auth()->check() && auth()->user()->force_password_change) {
            return redirect()->route('change-password')
                ->with('warning', 'You must change your password before continuing.');
        }

        return $next($request);
    }
}
