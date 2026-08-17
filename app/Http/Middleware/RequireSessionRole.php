<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireSessionRole
{
    /**
     * Protect code-based logins without requiring Laravel's password auth guard.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->session()->get('role') !== $role) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'code' => 'Please login as a ' . $role . '.',
                ]);
        }

        return $next($request);
    }
}
