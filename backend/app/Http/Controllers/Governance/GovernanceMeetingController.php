<?php

namespace App\Http\Controllers\Governance;

use App\Http\Controllers\Controller;
use App\Models\GovernanceMeeting;
use App\Models\GovernanceMeetingAttendee;
use App\Models\GovernanceResolution;
use App\Models\MeetingStatus;
use App\Services\PdfReportService;
use App\Support\Reporting\PeriodResolver;
use App\Support\Reporting\ReportableQuery;
use Illuminate\Http\Request;
use App\Exports\GenericCollectionExport;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Shared meeting engine behind M04 (General Assembly), M05 (Board of
 * Directors), M06 (Executive Organ), and the commission meetings under M09.
 * Every organ's frontend page hits the same endpoints filtered by
 * `organizational_unit_id` (see architecture note in the migration) — one
 * controller instead of four near-identical ones.
 */
class GovernanceMeetingController extends Controller
{
    private const REPORT_CONFIG = [
        'searchable' => ['title', 'location'],
        'filterable' => ['organizational_unit_id', 'meeting_type_id', 'status_id'],
        'sortable' => ['scheduled_at', 'created_at'],
        'default_sort' => ['scheduled_at', 'desc'],
    ];

    public function index(Request $request)
    {
        $query = GovernanceMeeting::query()->with(['unit', 'type', 'status', 'convenedBy']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        return $query->paginate(ReportableQuery::perPage($request));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organizational_unit_id' => ['required', 'exists:organizational_units,id'],
            'meeting_type_id' => ['required', 'exists:meeting_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'scheduled_at' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'agenda' => ['nullable', 'string'],
            'quorum_required_percent' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $scheduledStatusId = MeetingStatus::where('code', 'scheduled')->value('id');

        $meeting = GovernanceMeeting::create([
            ...$validated,
            'status_id' => $scheduledStatusId,
            'convened_by_user_id' => $request->user()->id,
        ]);

        return $meeting->load(['unit', 'type', 'status']);
    }

    public function show(GovernanceMeeting $governanceMeeting)
    {
        return $governanceMeeting->load([
            'unit', 'type', 'status', 'convenedBy',
            'attendees.user', 'attendees.status', 'resolutions.outcome',
        ]);
    }

    public function update(Request $request, GovernanceMeeting $governanceMeeting)
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'scheduled_at' => ['sometimes', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'agenda' => ['nullable', 'string'],
            'minutes' => ['nullable', 'string'],
            'quorum_required_percent' => ['nullable', 'integer', 'min:1', 'max:100'],
            'quorum_met' => ['nullable', 'boolean'],
            'status_id' => ['sometimes', 'exists:meeting_statuses,id'],
        ]);

        $governanceMeeting->update($validated);

        return $governanceMeeting->fresh(['unit', 'type', 'status']);
    }

    public function destroy(GovernanceMeeting $governanceMeeting)
    {
        $governanceMeeting->delete();

        return response()->json(['message' => 'Meeting removed.']);
    }

    /** Record/update attendance for a meeting (bulk upsert). */
    public function setAttendance(Request $request, GovernanceMeeting $governanceMeeting)
    {
        $validated = $request->validate([
            'attendees' => ['required', 'array'],
            'attendees.*.user_id' => ['required', 'exists:users,id'],
            'attendees.*.attendance_status_id' => ['required', 'exists:attendance_statuses,id'],
            'attendees.*.represented_by_user_id' => ['nullable', 'exists:users,id'],
        ]);

        foreach ($validated['attendees'] as $attendee) {
            GovernanceMeetingAttendee::updateOrCreate(
                ['governance_meeting_id' => $governanceMeeting->id, 'user_id' => $attendee['user_id']],
                [
                    'attendance_status_id' => $attendee['attendance_status_id'],
                    'represented_by_user_id' => $attendee['represented_by_user_id'] ?? null,
                ]
            );
        }

        return $governanceMeeting->fresh(['attendees.user', 'attendees.status']);
    }

    /** Add a resolution to a meeting. */
    public function addResolution(Request $request, GovernanceMeeting $governanceMeeting)
    {
        $validated = $request->validate([
            'resolution_text' => ['required', 'string'],
            'votes_for' => ['required', 'integer', 'min:0'],
            'votes_against' => ['required', 'integer', 'min:0'],
            'votes_abstain' => ['required', 'integer', 'min:0'],
            'outcome_status_id' => ['required', 'exists:resolution_outcome_statuses,id'],
        ]);

        $resolution = GovernanceResolution::create([
            ...$validated,
            'governance_meeting_id' => $governanceMeeting->id,
        ]);

        return $resolution->load('outcome');
    }

    public function export(Request $request)
    {
        $query = GovernanceMeeting::query()->with(['unit', 'type', 'status']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        $rows = $query->get()->map(fn (GovernanceMeeting $m) => [
            'Organ/Unit' => $m->unit?->name_en,
            'Title' => $m->title,
            'Type' => $m->type?->name_en,
            'Scheduled' => $m->scheduled_at?->format('Y-m-d H:i'),
            'Status' => $m->status?->name_en,
            'Quorum Met' => $m->quorum_met === null ? '—' : ($m->quorum_met ? 'Yes' : 'No'),
        ]);

        return Excel::download(
            new GenericCollectionExport($rows, array_keys($rows->first() ?? []), 'Governance Meetings'),
            'governance-meetings-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function report(Request $request, PdfReportService $pdfReportService)
    {
        [$from, $to, $periodLabel] = PeriodResolver::resolve($request);

        $query = GovernanceMeeting::with(['unit', 'type', 'status'])
            ->whereBetween('scheduled_at', [$from, $to]);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        $rows = $query->get()->map(fn (GovernanceMeeting $m) => [
            $m->unit?->name_en, $m->title, $m->type?->name_en, $m->scheduled_at?->format('Y-m-d H:i'), $m->status?->name_en,
        ]);

        return $pdfReportService->render(
            title: 'Governance Meetings',
            periodLabel: $periodLabel,
            headings: ['Organ/Unit', 'Title', 'Type', 'Scheduled', 'Status'],
            rows: $rows,
            generatedBy: $request->user()->full_name,
        )->stream('governance-meetings-report.pdf');
    }
}
