<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();

        // Jika user belum login
        if (!$user) {
            return redirect()->route('login')->with('error', 'Harus login dulu.');
        }

        // roles = array of allowed role_id (string), convert ke int agar matching
        $allowedRoles = array_map('intval', $roles);

        if (!in_array($user->role_id, $allowedRoles)) {
            return abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
