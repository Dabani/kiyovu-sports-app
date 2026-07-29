<?php

namespace App\Http\Controllers\Governance;

use App\Http\Controllers\Controller;
use App\Models\HonoraryMembership;
use App\Models\HonoraryStatusType;
use App\Services\Notifications\NotificationService;
use App\Support\Reporting\ReportableQuery;
use Illuminate\Http\Request;

/** M03 — Honorary Membership & Honorary College. */
class HonoraryMembershipController extends Controller
{
    private const REPORT_CONFIG = [
        'searchable' => ['citation'],
        'filterable' => ['honorary_status_type_id'],
        'sortable' => ['conferred_at', 'created_at'],
        'default_sort' => ['conferred_at', 'desc'],
    ];

    public function __construct(private readonly NotificationService $notifications)
    {
    }

    public function index(Request $request)
    {
        $query = HonoraryMembership::query()->with(['user', 'status', 'conferredBy']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        return $query->paginate(ReportableQuery::perPage($request));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'citation' => ['required', 'string'],
            'conferred_at' => ['required', 'date'],
        ]);

        $activeStatusId = HonoraryStatusType::where('code', 'active')->value('id');

        $honorary = HonoraryMembership::create([
            ...$validated,
            'conferred_by_user_id' => $request->user()->id,
            'honorary_status_type_id' => $activeStatusId,
        ]);

        $this->notifications->send(
            eventCode: 'honorary_membership_conferred',
            user: $honorary->user,
            placeholders: ['full_name' => $honorary->user->full_name],
        );

        return $honorary->load(['user', 'status']);
    }

    public function show(HonoraryMembership $honoraryMembership)
    {
        return $honoraryMembership->load(['user', 'status', 'conferredBy']);
    }

    public function revoke(Request $request, HonoraryMembership $honoraryMembership)
    {
        $validated = $request->validate(['revocation_reason' => ['required', 'string']]);

        $revokedStatusId = HonoraryStatusType::where('code', 'revoked')->value('id');

        $honoraryMembership->update([
            'honorary_status_type_id' => $revokedStatusId,
            'revoked_at' => now()->toDateString(),
            'revocation_reason' => $validated['revocation_reason'],
        ]);

        return $honoraryMembership->fresh(['user', 'status']);
    }
}
