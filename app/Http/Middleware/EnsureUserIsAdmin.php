<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\ElseIf_;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensure the authenticated user has the isAdmin flag.
 */
class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();


        if (! ($user->isAdmin ?? false)) {
                return redirect()->route('login');
        }

        return $next($request);
    }
}
