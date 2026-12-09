<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        $userRole = $request->user()->role === 'sales' ? 'kasir' : $request->user()->role;

        if (! in_array($userRole, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Anda tidak memiliki akses ke halaman ini.'], 403);
            }

            return redirect()->route('dashboard')
                ->with('error', 'Akses ditolak! Role Anda (' . strtoupper($request->user()->role) . ') tidak memiliki izin untuk mengakses menu tersebut.');
        }

        return $next($request);
    }
}
