<?php

namespace App\Http\Controllers\Admin;

use App\Events\UserRegistered;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\AccountStatus;
use App\Models\User;
use App\Services\PdfReportService;
use App\Support\Reporting\PeriodResolver;
use App\Support\Reporting\ReportableQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GenericCollectionExport;

class UserController extends Controller
{
    private const REPORT_CONFIG = [
        'searchable' => ['first_name', 'last_name', 'phone', 'email'],
        'filterable' => ['base_role_id', 'account_status_id', 'district_id'],
        'sortable' => ['first_name', 'last_name', 'created_at'],
        'default_sort' => ['created_at', 'desc'],
    ];

    public function index(Request $request)
    {
        $query = User::query()->with(['baseRole', 'accountStatus', 'district']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        return UserResource::collection(
            $query->paginate(ReportableQuery::perPage($request))
        );
    }

    public function store(StoreUserRequest $request)
    {
        $pendingStatusId = AccountStatus::where('code', 'pending')->value('id');

        $user = User::create([
            ...$request->validated(),
            'password' => Hash::make($request->validated('password')),
            'account_status_id' => $pendingStatusId,
        ]);

        event(new UserRegistered($user));

        return new UserResource($user->load(['baseRole', 'accountStatus']));
    }

    public function show(User $user)
    {
        return new UserResource(
            $user->load(['baseRole', 'accountStatus', 'district', 'activePositions.position.unit'])
        );
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return new UserResource($user->fresh(['baseRole', 'accountStatus']));
    }

    public function destroy(User $user)
    {
        $user->delete(); // soft delete

        return response()->json(['message' => 'User deactivated.']);
    }

    /** Requirement #7: export the current filtered list to Excel. */
    public function export(Request $request)
    {
        $query = User::query()->with(['baseRole', 'accountStatus']);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        $rows = $query->get()->map(fn (User $u) => [
            'Full Name' => $u->full_name,
            'Phone' => $u->phone,
            'Email' => $u->email ?? '—',
            'Base Role' => $u->baseRole?->name_en,
            'Account Status' => $u->accountStatus?->name_en,
            'Registered' => $u->created_at->format('Y-m-d'),
        ]);

        return Excel::download(
            new GenericCollectionExport($rows, array_keys($rows->first() ?? []), 'Users'),
            'kiyovu-users-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    /**
     * Requirement #7: print-to-PDF, supporting daily/weekly/monthly/
     * quarterly/annual/custom period reports (registrations in period).
     */
    public function report(Request $request, PdfReportService $pdfReportService)
    {
        [$from, $to, $periodLabel] = PeriodResolver::resolve($request);

        $query = User::query()->with(['baseRole', 'accountStatus'])
            ->whereBetween('created_at', [$from, $to]);
        $query = ReportableQuery::apply($query, $request, self::REPORT_CONFIG);

        $rows = $query->get()->map(fn (User $u) => [
            $u->full_name,
            $u->phone,
            $u->email ?? '—',
            $u->baseRole?->name_en,
            $u->created_at->format('Y-m-d'),
        ]);

        return $pdfReportService->render(
            title: 'User Registrations',
            periodLabel: $periodLabel,
            headings: ['Full Name', 'Phone', 'Email', 'Base Role', 'Registered'],
            rows: $rows,
            generatedBy: $request->user()->full_name,
        )->stream('user-registrations-report.pdf');
    }
}
