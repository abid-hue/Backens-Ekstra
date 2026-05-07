<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleBasedAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        if ($user->role === 'admin') {
            return $next($request);
        }

        if ($user->role === 'siswa') {
            if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS', 'POST'], true)) {
                return $next($request);
            }

            return response()->json([
                'success' => false,
                'message' => 'Akses hanya untuk melihat dan mendaftar',
            ], 403);
        }

        return response()->json([
            'success' => false,
            'message' => 'Role tidak valid',
        ], 403);
    }
}
