<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

/**
 * Computes a user's effective permission set per §2.2 of the architecture
 * plan:
 *
 *   effective = base_role_defaults
 *             ∪ (permissions from every currently-active position)
 *             ∪ personal overrides (is_granted = true)
 *             − personal overrides (is_granted = false)
 *
 * The result is cached per user for the session lifetime and invalidated
 * whenever a position or override changes (see forget()).
 */
class PermissionService
{
    private const CACHE_TTL_SECONDS = 3600;

    public function effectivePermissionCodes(User $user): array
    {
        return Cache::remember(
            $this->cacheKey($user->id),
            self::CACHE_TTL_SECONDS,
            fn () => $this->compute($user)
        );
    }

    public function userHasPermission(User $user, string $permissionCode): bool
    {
        return in_array($permissionCode, $this->effectivePermissionCodes($user), true);
    }

    public function forget(int $userId): void
    {
        Cache::forget($this->cacheKey($userId));
    }

    private function cacheKey(int $userId): string
    {
        return "user:{$userId}:effective_permissions";
    }

    private function compute(User $user): array
    {
        $codes = [];

        // 1. Base role defaults
        $user->loadMissing('baseRole.permissions');
        foreach ($user->baseRole?->permissions ?? [] as $permission) {
            $codes[$permission->code] = true;
        }

        // 2. Every currently-active position's permission bundle
        $activePositions = $user->activePositions()
            ->with('position.permissions')
            ->get();

        foreach ($activePositions as $userPosition) {
            foreach ($userPosition->position?->permissions ?? [] as $permission) {
                $codes[$permission->code] = true;
            }
        }

        // 3. Personal overrides (grants add, revokes remove) — applied last
        // so an explicit revoke always wins even over a position grant.
        $overrides = $user->permissionOverrides()
            ->with('permission')
            ->where(fn ($q) => $q->whereNull('effective_from')->orWhere('effective_from', '<=', now()))
            ->where(fn ($q) => $q->whereNull('effective_to')->orWhere('effective_to', '>=', now()))
            ->get();

        foreach ($overrides as $override) {
            $code = $override->permission?->code;
            if (! $code) {
                continue;
            }
            if ($override->is_granted) {
                $codes[$code] = true;
            } else {
                unset($codes[$code]);
            }
        }

        return array_keys($codes);
    }
}
