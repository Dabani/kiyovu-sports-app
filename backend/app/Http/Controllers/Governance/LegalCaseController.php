<?php

namespace App\Http\Controllers\Governance;

use App\Http\Controllers\Controller;
use App\Models\LegalCase;
use App\Support\Reporting\ReportableQuery;
use Illuminate\Http\Request;

/** M10 — Legal Commission Case Management. */
class LegalCaseController extends Controller
{
    private const REPORT_CONFIG = [
        'searchable' => ['case_reference', 'title', 'description'],
        'filterable' => ['case_type_id', 'status_id'],
        'sortable' => ['opened_at', 'created_at'],
        'default_sort' => ['opened_at', 'desc'],
    ];

    public function index(Request $request)
    {
        $query = LegalCase::query()->with(['type', 'status', 'assignedTo']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        return $query->paginate(ReportableQuery::perPage($request));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_type_id' => ['required', 'exists:legal_case_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'assigned_to_user_id' => ['nullable', 'exists:users,id'],
            'external_counsel' => ['nullable', 'string', 'max:255'],
            'status_id' => ['required', 'exists:legal_case_statuses,id'],
        ]);

        $caseReference = 'LEG-'.now()->format('Y').'-'.str_pad((string) (LegalCase::count() + 1), 3, '0', STR_PAD_LEFT);

        $case = LegalCase::create([
            ...$validated,
            'case_reference' => $caseReference,
            'opened_at' => now()->toDateString(),
        ]);

        return $case->load(['type', 'status', 'assignedTo']);
    }

    public function show(LegalCase $legalCase)
    {
        return $legalCase->load(['type', 'status', 'assignedTo']);
    }

    public function update(Request $request, LegalCase $legalCase)
    {
        $validated = $request->validate([
            'description' => ['sometimes', 'string'],
            'assigned_to_user_id' => ['nullable', 'exists:users,id'],
            'outcome' => ['nullable', 'string'],
            'closed_at' => ['nullable', 'date'],
            'status_id' => ['sometimes', 'exists:legal_case_statuses,id'],
        ]);

        $legalCase->update($validated);

        return $legalCase->fresh(['type', 'status', 'assignedTo']);
    }
}
