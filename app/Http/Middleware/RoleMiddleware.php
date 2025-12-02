<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ?string $role = null)
    {
        // Si no està autenticat
        if (!Auth::check()) {
            abort(403, 'Unauthorized.');
        }

        $user = Auth::user();

        // Convertim "editor|admin" → ['editor', 'admin']
        $allowedRoles = $role ? explode('|', $role) : [];


        // Comprovem si el rol de l'usuari està en la llista
        if (!in_array($user->role, $allowedRoles)) {
            abort(403, 'Forbidden.');
        }

        return $next($request);
    }
}
