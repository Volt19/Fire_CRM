<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 1. Check if user is authenticated
        if (!Auth::check()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Check if the user's role is in the allowed list
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 3. Unauthorized access
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Unauthorized.',
                'required_roles' => $roles,
                'current_role' => $user->role
            ], 403);
        }

        // Redirect with error message
        return redirect()->route('dashboard')
            ->with('error', 'Access denied. You do not have the required permissions.');
    }
}