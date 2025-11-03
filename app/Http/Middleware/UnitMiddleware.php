<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UnitMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$units): Response
    {
        $user = $request->user();

        if (in_array($user->unit, $units)) {
            return $next($request);
        }

        return response()->json([
            'message' => 'Anda tidak memiliki akses ke modul ini'
        ], 403);
    }
}
