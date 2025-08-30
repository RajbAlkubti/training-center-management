<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (!$user || !in_array($user->user_type, $roles)) {
            switch ($user?->user_type) {
                case 'admin':
                    return redirect()->route('admin.dashboard')->with('error', 'Access denied. Redirected to your dashboard.');
                case 'instructor':
                    return redirect()->route('instructor.dashboard')->with('error', 'Access denied. Redirected to your dashboard.');
                case 'client':
                    return redirect()->route('client.dashboard')->with('error', 'Access denied. Redirected to your dashboard.');
                default:
                    return redirect('/')->with('error', 'Access denied.');
            }
        }

        return $next($request);
    }
}