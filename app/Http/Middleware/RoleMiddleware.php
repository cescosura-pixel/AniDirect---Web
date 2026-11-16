<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Dynamic role middleware (Option A).
 *
 * Usage:  ->middleware('role:admin')
 *         ->middleware('role:coop,buyer')
 *
 * The role is read from the authenticated user's DATABASE record (server-side),
 * never from the request, so a browser cannot choose or fake its own role.
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Not logged in -> normal web login flow.
        if (! $user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Please sign in first.']);
        }

        // Logged in, but the role is not in the allowed list -> 403 Forbidden.
        if (empty($roles) || ! $user->hasRole(...$roles)) {
            abort(403, 'Your account role (' . ($user->role ?? 'none') . ') is not allowed to access this page or action.');
        }

        return $next($request);
    }
}
