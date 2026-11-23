<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request and verify the authenticated user's role.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Please sign in to access this workspace.');
        }

        $user = Auth::user();

        if ($user->role !== $role) {
            $redirectRoute = $user->role === 'owner' ? 'owner.dashboard' : 'student.home';

            return redirect()
                ->route($redirectRoute)
                ->with('error', 'Unauthorized access: You do not have permission to view that portal.');
        }

        return $next($request);
    }
}