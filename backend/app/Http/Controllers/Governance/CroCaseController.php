<?php

namespace App\Http\Controllers\Governance;

use App\Http\Controllers\Controller;
use App\Models\CroCase;
use App\Models\CroCaseStatus;
use App\Services\Notifications\NotificationService;
use App\Support\Reporting\ReportableQuery;
use Illuminate\Http\Request;

/** M08 — Conflict Resolution Organ. */
class CroCaseController extends Controller
{
    private const REPORT_CONFIG = [
        'searchable' => ['case_number', 'summary'],
        'filterable' => ['dispute_type_id', 'status_id'],
        'sortable' => ['filed_at', 'created_at'],
        'default_sort' => ['filed_at', 'desc'],
    ];

    public function __construct(private readonly NotificationService $notifications)
    {
    }

    public function index(Request $request)
    {
        $query = CroCase::query()->with(['disputeType', 'status', 'complainant', 'respondent']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        return $query->paginate(ReportableQuery::perPage($request));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dispute_type_id' => ['required', 'exists:cro_dispute_types,id'],
            'complainant_user_id' => ['required', 'exists:users,id'],
            'respondent_user_id' => ['nullable', 'exists:users,id'],
            'summary' => ['required', 'string'],
        ]);

        $submittedStatusId = CroCaseStatus::where('code', 'submitted')->value('id');
        $caseNumber = 'CRO-'.now()->format('Y').'-'.str_pad((string) (CroCase::count() + 1), 3, '0', STR_PAD_LEFT);

        $case = CroCase::create([
            ...$validated,
            'case_number' => $caseNumber,
            'status_id' => $submittedStatusId,
            'filed_at' => now()->toDateString(),
        ]);

        return $case->load(['disputeType', 'status', 'complainant', 'respondent']);
    }

    public function show(CroCase $croCase)
    {
        return $croCase->load(['disputeType', 'status', 'complainant', 'respondent']);
    }

    public function update(Request $request, CroCase $croCase)
    {
        $validated = $request->validate([
            'hearing_scheduled_at' => ['nullable', 'date'],
            'decision' => ['nullable', 'string'],
            'decided_at' => ['nullable', 'date'],
            'status_id' => ['sometimes', 'exists:cro_case_statuses,id'],
        ]);

        $croCase->update($validated);

        if (! empty($validated['decision'])) {
            $this->notifications->send(
                eventCode: 'cro_case_decided',
                user: $croCase->complainant,
                placeholders: ['full_name' => $croCase->complainant->full_name, 'case_number' => $croCase->case_number],
            );
        }

        return $croCase->fresh(['disputeType', 'status']);
    }
}
