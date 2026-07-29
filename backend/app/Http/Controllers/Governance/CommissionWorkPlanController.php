<?php

namespace App\Http\Controllers\Governance;

use App\Http\Controllers\Controller;
use App\Models\CommissionWorkPlan;
use App\Support\Reporting\ReportableQuery;
use Illuminate\Http\Request;

/** M09 — Permanent Commissions & Work Plans (meetings are handled by GovernanceMeetingController). */
class CommissionWorkPlanController extends Controller
{
    private const REPORT_CONFIG = [
        'searchable' => ['objectives'],
        'filterable' => ['organizational_unit_id', 'status_id', 'year'],
        'sortable' => ['year', 'created_at'],
        'default_sort' => ['year', 'desc'],
    ];

    public function index(Request $request)
    {
        $query = CommissionWorkPlan::query()->with(['unit', 'status', 'submittedBy', 'approvedBy']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        return $query->paginate(ReportableQuery::perPage($request));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organizational_unit_id' => ['required', 'exists:organizational_units,id'],
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'objectives' => ['required', 'string'],
            'key_activities' => ['nullable', 'string'],
            'budget_estimate' => ['nullable', 'numeric', 'min:0'],
            'status_id' => ['required', 'exists:work_plan_statuses,id'],
        ]);

        $plan = CommissionWorkPlan::create([
            ...$validated,
            'submitted_by_user_id' => $request->user()->id,
        ]);

        return $plan->load(['unit', 'status']);
    }

    public function show(CommissionWorkPlan $commissionWorkPlan)
    {
        return $commissionWorkPlan->load(['unit', 'status', 'submittedBy', 'approvedBy']);
    }

    public function update(Request $request, CommissionWorkPlan $commissionWorkPlan)
    {
        $validated = $request->validate([
            'objectives' => ['sometimes', 'string'],
            'key_activities' => ['nullable', 'string'],
            'budget_estimate' => ['nullable', 'numeric', 'min:0'],
            'progress_notes' => ['nullable', 'string'],
            'status_id' => ['sometimes', 'exists:work_plan_statuses,id'],
        ]);

        $commissionWorkPlan->update($validated);

        return $commissionWorkPlan->fresh(['unit', 'status']);
    }

    public function approve(Request $request, CommissionWorkPlan $commissionWorkPlan)
    {
        $approvedStatusId = \App\Models\WorkPlanStatus::where('code', 'approved')->value('id');

        $commissionWorkPlan->update([
            'status_id' => $approvedStatusId,
            'approved_by_user_id' => $request->user()->id,
            'approved_at' => now()->toDateString(),
        ]);

        return $commissionWorkPlan->fresh(['unit', 'status', 'approvedBy']);
    }
}
