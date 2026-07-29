<?php

namespace App\Http\Controllers\Governance;

use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use App\Services\PdfReportService;
use App\Support\Reporting\PeriodResolver;
use App\Support\Reporting\ReportableQuery;
use Illuminate\Http\Request;
use App\Exports\GenericCollectionExport;
use Maatwebsite\Excel\Facades\Excel;

class MemberController extends Controller
{
    private const REPORT_CONFIG = [
        'searchable' => ['membership_number'],
        'filterable' => ['membership_category_id', 'membership_status_type_id'],
        'sortable' => ['joined_at', 'created_at'],
        'default_sort' => ['joined_at', 'desc'],
    ];

    public function index(Request $request)
    {
        $query = MemberProfile::query()->with(['user', 'category', 'status']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        return $query->paginate(ReportableQuery::perPage($request));
    }

    public function show(MemberProfile $memberProfile)
    {
        return $memberProfile->load(['user', 'category', 'status', 'application']);
    }

    public function update(Request $request, MemberProfile $memberProfile)
    {
        $validated = $request->validate([
            'membership_status_type_id' => ['sometimes', 'exists:membership_status_types,id'],
            'resigned_at' => ['nullable', 'date'],
            'resignation_reason' => ['nullable', 'string'],
            'fee_exempt' => ['sometimes', 'boolean'],
            'fee_exemption_reason' => ['nullable', 'string'],
        ]);

        $memberProfile->update($validated);

        return $memberProfile->fresh(['user', 'category', 'status']);
    }

    public function export(Request $request)
    {
        $query = MemberProfile::query()->with(['user', 'category', 'status']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        $rows = $query->get()->map(fn (MemberProfile $m) => [
            'Membership #' => $m->membership_number,
            'Name' => $m->user?->full_name,
            'Category' => $m->category?->name_en,
            'Status' => $m->status?->name_en,
            'Joined' => $m->joined_at?->toDateString(),
            'Fee Exempt' => $m->fee_exempt ? 'Yes' : 'No',
        ]);

        return Excel::download(
            new GenericCollectionExport($rows, array_keys($rows->first() ?? []), 'Members'),
            'kiyovu-members-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function report(Request $request, PdfReportService $pdfReportService)
    {
        [$from, $to, $periodLabel] = PeriodResolver::resolve($request);

        $rows = MemberProfile::with(['user', 'category', 'status'])
            ->whereBetween('joined_at', [$from, $to])
            ->get()
            ->map(fn (MemberProfile $m) => [
                $m->membership_number, $m->user?->full_name, $m->category?->name_en, $m->joined_at?->toDateString(),
            ]);

        return $pdfReportService->render(
            title: 'Effective Members Register',
            periodLabel: $periodLabel,
            headings: ['Membership #', 'Name', 'Category', 'Joined'],
            rows: $rows,
            generatedBy: $request->user()->full_name,
        )->stream('members-report.pdf');
    }
}
