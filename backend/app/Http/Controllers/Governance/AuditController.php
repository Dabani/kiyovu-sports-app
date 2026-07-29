<?php

namespace App\Http\Controllers\Governance;

use App\Http\Controllers\Controller;
use App\Models\AuditCycle;
use App\Models\AuditFinding;
use App\Support\Reporting\ReportableQuery;
use Illuminate\Http\Request;

/** M07 — Audit Organ. */
class AuditController extends Controller
{
    private const CYCLE_CONFIG = [
        'searchable' => ['title', 'scope'],
        'filterable' => [],
        'sortable' => ['period_start', 'created_at'],
        'default_sort' => ['period_start', 'desc'],
    ];

    public function index(Request $request)
    {
        $query = AuditCycle::query()->with('leadAuditor')->withCount('findings');
        $query = ReportableQuery::apply($query, $request, self::CYCLE_CONFIG);

        return $query->paginate(ReportableQuery::perPage($request));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after:period_start'],
            'scope' => ['nullable', 'string'],
            'lead_auditor_user_id' => ['nullable', 'exists:users,id'],
        ]);

        return AuditCycle::create($validated)->load('leadAuditor');
    }

    public function show(AuditCycle $auditCycle)
    {
        return $auditCycle->load(['leadAuditor', 'findings.severity', 'findings.status', 'findings.responsible']);
    }

    public function update(Request $request, AuditCycle $auditCycle)
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'scope' => ['nullable', 'string'],
            'report_issued_at' => ['nullable', 'date'],
        ]);

        $auditCycle->update($validated);

        return $auditCycle->fresh(['leadAuditor']);
    }

    public function addFinding(Request $request, AuditCycle $auditCycle)
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:30'],
            'finding' => ['required', 'string'],
            'severity_id' => ['required', 'exists:audit_finding_severities,id'],
            'recommendation' => ['nullable', 'string'],
            'responsible_user_id' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'status_id' => ['required', 'exists:audit_finding_statuses,id'],
        ]);

        $finding = AuditFinding::create([...$validated, 'audit_cycle_id' => $auditCycle->id]);

        return $finding->load(['severity', 'status', 'responsible']);
    }

    public function updateFinding(Request $request, AuditCycle $auditCycle, AuditFinding $finding)
    {
        abort_unless($finding->audit_cycle_id === $auditCycle->id, 404);

        $validated = $request->validate([
            'status_id' => ['sometimes', 'exists:audit_finding_statuses,id'],
            'resolution_notes' => ['nullable', 'string'],
        ]);

        $finding->update($validated);

        return $finding->fresh(['severity', 'status', 'responsible']);
    }
}
