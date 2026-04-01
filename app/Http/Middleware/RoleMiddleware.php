<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();
        
        // If user is not authenticated, redirect to login
        if (!$user) {
            return redirect()->route('login');
        }

        // Allow admin to access all routes
        if ($user->role === 'admin') {
            return $next($request);
        }

        // For other users, check if their role matches the required role
        if ($user->role !== $role) {
            // Instead of showing 403, redirect to appropriate dashboard
            switch ($user->role) {
                case 'teacher':
                    return redirect()->route('teacher.dashboard');
                case 'parent':
                    return redirect()->route('parent.dashboard');
                default:
                    return redirect()->route('landing');
            }
        }

        return $next($request);
    }
}
