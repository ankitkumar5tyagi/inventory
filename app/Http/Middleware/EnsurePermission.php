<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    public function handle(Request $request, Closure $next, string $module, ?string $action = null): Response
    {
        $action ??= match ($request->route()->getActionMethod()) {
            'index', 'show' => 'view',
            'create', 'store' => 'create',
            'edit', 'update' => 'edit',
            'destroy' => 'delete',
            'export' => 'export',
            default => null,
        };

        abort_unless($action && $request->user()?->canAccess("{$module}.{$action}"), 403);

        return $next($request);
    }
}
