<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware as SpatieRoleOrPermissionMiddleware;

class RoleOrPermissionMiddleware extends SpatieRoleOrPermissionMiddleware
{
    /**
     * Les rôles « super-admin » et « admin » ont tous les privilèges :
     * ils passent toute vérification de rôle/permission. Sinon on délègue à Spatie.
     */
    public function handle($request, Closure $next, $roleOrPermission, $guard = null)
    {
        $user = Auth::guard($guard)->user();

        if ($user && method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['super-admin', 'admin'])) {
            return $next($request);
        }

        return parent::handle($request, $next, $roleOrPermission, $guard);
    }
}
