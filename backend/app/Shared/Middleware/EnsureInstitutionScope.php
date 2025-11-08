<?php

namespace App\Shared\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInstitutionScope
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return response()->json([
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $user = auth()->user();

        if (!$user->institution_id) {
            return response()->json([
                'message' => 'User is not associated with any institution.'
            ], 403);
        }

        // Store institution_id in request for easy access
        $request->merge(['institution_id' => $user->institution_id]);

        return $next($request);
    }
}

