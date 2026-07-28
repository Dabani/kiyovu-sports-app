<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationalPosition;
use App\Models\PositionAssignmentStatus;
use App\Models\User;
use App\Models\UserPosition;
use App\Services\PermissionService;
use Illuminate\Http\Request;

/**
 * §2.2 of the architecture plan: this is the Super Admin's control surface
 * for "activate any specific role or task dynamically". Assigning a
 * position immediately grants its permission bundle; ending/revoking it
 * immediately removes those permissions (cache is invalidated on every
 * change so the effect is immediate on the user's next request).
 */
class PositionAssignmentController extends Controller
{
    public function __construct(private readonly PermissionService $permissionService)
    {
    }

    /** List a user's position history (active + past). */
    public function index(User $user)
    {
        return $user->positions()
            ->with(['position.unit', 'status', 'assignedBy'])
            ->orderByDesc('start_date')
            ->get();
    }

    /** Assign (activate) a position for a user. */
    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
            'organizational_position_id' => ['required', 'exists:organizational_positions,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $position = OrganizationalPosition::findOrFail($validated['organizational_position_id']);

        // Auto-compute end_date from the position's default term if the
        // caller didn't supply one and the position has a fixed term.
        if (empty($validated['end_date']) && $position->default_term_years) {
            $validated['end_date'] = now()
                ->parse($validated['start_date'])
                ->addYears($position->default_term_years)
                ->toDateString();
        }

        $activeStatusId = PositionAssignmentStatus::where('code', 'active')->value('id');

        $userPosition = UserPosition::create([
            'user_id' => $user->id,
            'organizational_position_id' => $position->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
            'status_id' => $activeStatusId,
            'assigned_by_user_id' => $request->user()->id,
            'notes' => $validated['notes'] ?? null,
        ]);

        $this->permissionService->forget($user->id);

        return $userPosition->load(['position.unit', 'status']);
    }

    /** Revoke (deactivate) an active position assignment. */
    public function destroy(Request $request, User $user, UserPosition $userPosition)
    {
        abort_unless($userPosition->user_id === $user->id, 404);

        $revokedStatusId = PositionAssignmentStatus::where('code', 'revoked')->value('id');

        $userPosition->update([
            'status_id' => $revokedStatusId,
            'end_date' => now()->toDateString(),
        ]);

        $this->permissionService->forget($user->id);

        return response()->json(['message' => 'Position revoked.']);
    }

    /** Renew an expiring position (extends end_date, increments renewal_count). */
    public function renew(Request $request, User $user, UserPosition $userPosition)
    {
        abort_unless($userPosition->user_id === $user->id, 404);

        $position = $userPosition->position;
        abort_if(! $position->is_renewable, 422, 'This position is not renewable.');
        abort_if(
            $position->max_renewals !== null && $userPosition->renewal_count >= $position->max_renewals,
            422,
            'Maximum renewals reached for this position.'
        );

        $newEndDate = $position->default_term_years
            ? now()->parse($userPosition->end_date)->addYears($position->default_term_years)
            : null;

        $userPosition->update([
            'end_date' => $newEndDate,
            'renewal_count' => $userPosition->renewal_count + 1,
        ]);

        $this->permissionService->forget($user->id);

        return $userPosition->fresh(['position.unit', 'status']);
    }
}
