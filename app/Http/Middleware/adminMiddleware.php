<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class adminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Jika user tidak terautentikasi
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // Jika role bukan admin atau karyawan
        if (!in_array($user->role, ['admin', 'karyawan'])) {
            return response()->json(['message' => 'Forbidden: Admin or Karyawan role required'], 403);
        }

        return $next($request);
    }
}
