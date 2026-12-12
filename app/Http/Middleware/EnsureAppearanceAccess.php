<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAppearanceAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user() && $request->user()->canManageAppearance(), 403, 'ليس لديك صلاحية إدارة مظهر المتجر.');
        return $next($request);
    }
}
