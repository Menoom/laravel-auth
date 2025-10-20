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
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check if user has selected a role
        if (!$user->role_selected) {
            return redirect()->route('role.select');
        }

        // Check if user has any of the required roles
        if (empty($roles) || in_array($user->current_role, $roles)) {
            return $next($request);
        }

        // User doesn't have required role
        abort(403, 'Unauthorized access.');
    }
}
