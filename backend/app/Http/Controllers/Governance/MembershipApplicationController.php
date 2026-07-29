<?php

namespace App\Http\Controllers\Governance;

use App\Events\UserRegistered;
use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use App\Models\MembershipApplication;
use App\Models\MembershipStatusType;
use App\Services\Notifications\NotificationService;
use App\Services\PdfReportService;
use App\Support\Reporting\PeriodResolver;
use App\Support\Reporting\ReportableQuery;
use Illuminate\Http\Request;
use App\Exports\GenericCollectionExport;
use Maatwebsite\Excel\Facades\Excel;

/**
 * M02 — Membership Management. Form MEM-001 (Membership Application) is
 * submitted here; on approval a `member_profiles` record (the actual
 * membership register entry, MEM-002/003) is created and the applicant is
 * notified per requirement #11.
 */
class MembershipApplicationController extends Controller
{
    private const REPORT_CONFIG = [
        'searchable' => [],
        'filterable' => ['membership_category_id', 'membership_status_type_id'],
        'sortable' => ['submitted_at', 'created_at'],
        'default_sort' => ['submitted_at', 'desc'],
    ];

    public function __construct(private readonly NotificationService $notifications)
    {
    }

    public function index(Request $request)
    {
        $query = MembershipApplication::query()->with(['user', 'category', 'status']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        return $query->paginate(ReportableQuery::perPage($request));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'membership_category_id' => ['required', 'exists:membership_categories,id'],
            'motivation_statement' => ['nullable', 'string'],
            'sponsor_user_id' => ['nullable', 'exists:users,id'],
        ]);

        $pendingStatusId = MembershipStatusType::where('code', 'pending')->value('id');

        $application = MembershipApplication::create([
            ...$validated,
            'membership_status_type_id' => $pendingStatusId,
            'submitted_at' => now()->toDateString(),
        ]);

        return $application->load(['user', 'category', 'status']);
    }

    public function show(MembershipApplication $membershipApplication)
    {
        return $membershipApplication->load(['user', 'category', 'status', 'sponsor', 'decidedBy']);
    }

    /** Approve the application: create the member_profiles register entry. */
    public function approve(Request $request, MembershipApplication $membershipApplication)
    {
        $validated = $request->validate(['decision_notes' => ['nullable', 'string']]);

        $activeStatusId = MembershipStatusType::where('code', 'active')->value('id');

        $membershipApplication->update([
            'membership_status_type_id' => $activeStatusId,
            'decided_at' => now()->toDateString(),
            'decided_by_user_id' => $request->user()->id,
            'decision_notes' => $validated['decision_notes'] ?? null,
        ]);

        $membershipNumber = 'KS-'.now()->format('Y').'-'.str_pad((string) (MemberProfile::count() + 1), 4, '0', STR_PAD_LEFT);

        $memberProfile = MemberProfile::create([
            'user_id' => $membershipApplication->user_id,
            'membership_number' => $membershipNumber,
            'membership_category_id' => $membershipApplication->membership_category_id,
            'membership_status_type_id' => $activeStatusId,
            'membership_application_id' => $membershipApplication->id,
            'joined_at' => now()->toDateString(),
        ]);

        $this->notifications->send(
            eventCode: 'membership_application_approved',
            user: $membershipApplication->user,
            placeholders: [
                'full_name' => $membershipApplication->user->full_name,
                'membership_number' => $membershipNumber,
            ],
        );

        return $memberProfile->load(['user', 'category', 'status']);
    }

    public function reject(Request $request, MembershipApplication $membershipApplication)
    {
        $validated = $request->validate(['decision_notes' => ['required', 'string']]);

        $rejectedStatusId = MembershipStatusType::where('code', 'rejected')->value('id');

        $membershipApplication->update([
            'membership_status_type_id' => $rejectedStatusId,
            'decided_at' => now()->toDateString(),
            'decided_by_user_id' => $request->user()->id,
            'decision_notes' => $validated['decision_notes'],
        ]);

        $this->notifications->send(
            eventCode: 'membership_application_rejected',
            user: $membershipApplication->user,
            placeholders: ['full_name' => $membershipApplication->user->full_name],
        );

        return $membershipApplication->fresh(['user', 'category', 'status']);
    }

    public function export(Request $request)
    {
        $query = MembershipApplication::query()->with(['user', 'category', 'status']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        $rows = $query->get()->map(fn (MembershipApplication $a) => [
            'Applicant' => $a->user?->full_name,
            'Category' => $a->category?->name_en,
            'Status' => $a->status?->name_en,
            'Submitted' => $a->submitted_at?->toDateString(),
            'Decided' => $a->decided_at?->toDateString() ?? '—',
        ]);

        return Excel::download(
            new GenericCollectionExport($rows, array_keys($rows->first() ?? []), 'Membership Applications'),
            'membership-applications-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function report(Request $request, PdfReportService $pdfReportService)
    {
        [$from, $to, $periodLabel] = PeriodResolver::resolve($request);

        $rows = MembershipApplication::with(['user', 'category', 'status'])
            ->whereBetween('submitted_at', [$from, $to])
            ->get()
            ->map(fn (MembershipApplication $a) => [
                $a->user?->full_name, $a->category?->name_en, $a->status?->name_en, $a->submitted_at?->toDateString(),
            ]);

        return $pdfReportService->render(
            title: 'Membership Applications',
            periodLabel: $periodLabel,
            headings: ['Applicant', 'Category', 'Status', 'Submitted'],
            rows: $rows,
            generatedBy: $request->user()->full_name,
        )->stream('membership-applications-report.pdf');
    }
}
