<?php

namespace App\Http\Middleware;

use App\Services\PermissionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Route usage: ->middleware('permission:M01.view')
 * Checks the requesting user's *effective* permission set (base role ∪
 * active positions ∪ overrides — see PermissionService) rather than a
 * static role check, so a Super Admin toggling someone's position on/off
 * takes effect immediately without reissuing a token.
 */
class CheckPermission
{
    public function __construct(private readonly PermissionService $permissionService)
    {
    }

    public function handle(Request $request, Closure $next, string $permissionCode): Response
    {
        $user = $request->user();

        abort_if(! $user, 401, 'Unauthenticated.');
        abort_unless(
            $this->permissionService->userHasPermission($user, $permissionCode),
            403,
            "You do not have the required permission ({$permissionCode})."
        );

        return $next($request);
    }
}
