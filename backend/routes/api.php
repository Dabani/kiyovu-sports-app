<?php

use App\Http\Controllers\Admin\LookupTableController;
use App\Http\Controllers\Admin\PositionAssignmentController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Governance\AuditController;
use App\Http\Controllers\Governance\CommissionWorkPlanController;
use App\Http\Controllers\Governance\CroCaseController;
use App\Http\Controllers\Governance\ElectionController;
use App\Http\Controllers\Governance\GovernanceMeetingController;
use App\Http\Controllers\Governance\HonoraryMembershipController;
use App\Http\Controllers\Governance\LegalCaseController;
use App\Http\Controllers\Governance\MemberController;
use App\Http\Controllers\Governance\MembershipApplicationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Bundle 0: health check + auth
| Bundle 1 (this file): + M01 user CRUD, position assignment (§2.2 dynamic
| toggle), M39 lookup tables + translations, shared reporting engine
| endpoints (export/report) reused by every future module.
|--------------------------------------------------------------------------
*/

Route::get('/health', fn () => response()->json(['status' => 'ok']));

// Public — feeds i18next in the frontend, no auth required (just UI copy)
Route::get('/translations/{languageCode}', [TranslationController::class, 'publicByLanguage']);

Route::post('/auth/login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [LoginController::class, 'logout']);
    Route::get('/auth/me', [LoginController::class, 'me']);

    Route::prefix('admin')->group(function () {

        // --- M01: Identity & Access ---------------------------------------
        Route::get('users', [UserController::class, 'index'])->middleware('permission:M01.view');
        Route::post('users', [UserController::class, 'store'])->middleware('permission:M01.create');
        Route::get('users/export', [UserController::class, 'export'])->middleware('permission:M01.export');
        Route::get('users/report', [UserController::class, 'report'])->middleware('permission:M01.export');
        Route::get('users/{user}', [UserController::class, 'show'])->middleware('permission:M01.view');
        Route::put('users/{user}', [UserController::class, 'update'])->middleware('permission:M01.edit');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->middleware('permission:M01.delete');

        // Dynamic position/task assignment (§2.2) — the Super Admin's
        // role-simplification control surface.
        Route::get('users/{user}/positions', [PositionAssignmentController::class, 'index'])->middleware('permission:M01.edit');
        Route::post('users/{user}/positions', [PositionAssignmentController::class, 'store'])->middleware('permission:M01.edit');
        Route::delete('users/{user}/positions/{userPosition}', [PositionAssignmentController::class, 'destroy'])->middleware('permission:M01.edit');
        Route::post('users/{user}/positions/{userPosition}/renew', [PositionAssignmentController::class, 'renew'])->middleware('permission:M01.edit');

        // --- M39: System Settings ------------------------------------------
        // Reading a lookup table (for dropdowns) is available to any
        // authenticated user — nearly every module's forms need it.
        // Only creating/editing/deactivating lookup rows requires M39.
        Route::get('lookups/{table}', [LookupTableController::class, 'index']);
        Route::post('lookups/{table}', [LookupTableController::class, 'store'])->middleware('permission:M39.create');
        Route::put('lookups/{table}/{id}', [LookupTableController::class, 'update'])->middleware('permission:M39.edit');
        Route::delete('lookups/{table}/{id}', [LookupTableController::class, 'destroy'])->middleware('permission:M39.delete');

        Route::get('translations', [TranslationController::class, 'index'])->middleware('permission:M39.view');
        Route::post('translations', [TranslationController::class, 'store'])->middleware('permission:M39.create');
        Route::put('translations/{translation}', [TranslationController::class, 'update'])->middleware('permission:M39.edit');
        Route::delete('translations/{translation}', [TranslationController::class, 'destroy'])->middleware('permission:M39.delete');
    });

    Route::prefix('governance')->group(function () {

        // --- M02: Membership Management -----------------------------------
        Route::get('membership-applications', [MembershipApplicationController::class, 'index'])->middleware('permission:M02.view');
        Route::post('membership-applications', [MembershipApplicationController::class, 'store'])->middleware('permission:M02.create');
        Route::get('membership-applications/export', [MembershipApplicationController::class, 'export'])->middleware('permission:M02.export');
        Route::get('membership-applications/report', [MembershipApplicationController::class, 'report'])->middleware('permission:M02.export');
        Route::get('membership-applications/{membershipApplication}', [MembershipApplicationController::class, 'show'])->middleware('permission:M02.view');
        Route::post('membership-applications/{membershipApplication}/approve', [MembershipApplicationController::class, 'approve'])->middleware('permission:M02.edit');
        Route::post('membership-applications/{membershipApplication}/reject', [MembershipApplicationController::class, 'reject'])->middleware('permission:M02.edit');

        Route::get('members', [MemberController::class, 'index'])->middleware('permission:M02.view');
        Route::get('members/export', [MemberController::class, 'export'])->middleware('permission:M02.export');
        Route::get('members/report', [MemberController::class, 'report'])->middleware('permission:M02.export');
        Route::get('members/{memberProfile}', [MemberController::class, 'show'])->middleware('permission:M02.view');
        Route::put('members/{memberProfile}', [MemberController::class, 'update'])->middleware('permission:M02.edit');

        // --- M03: Honorary Membership ---------------------------------------
        Route::get('honorary-memberships', [HonoraryMembershipController::class, 'index'])->middleware('permission:M03.view');
        Route::post('honorary-memberships', [HonoraryMembershipController::class, 'store'])->middleware('permission:M03.create');
        Route::get('honorary-memberships/{honoraryMembership}', [HonoraryMembershipController::class, 'show'])->middleware('permission:M03.view');
        Route::post('honorary-memberships/{honoraryMembership}/revoke', [HonoraryMembershipController::class, 'revoke'])->middleware('permission:M03.edit');

        // --- M04/M05/M06/M09 meetings: shared engine ------------------------
        // Frontend filters by organizational_unit_id to show GA vs Board vs
        // Executive vs Commission meetings; permission checked per module
        // the frontend page represents (see module README for the mapping).
        Route::get('meetings', [GovernanceMeetingController::class, 'index'])->middleware('permission:M04.view');
        Route::post('meetings', [GovernanceMeetingController::class, 'store'])->middleware('permission:M04.create');
        Route::get('meetings/export', [GovernanceMeetingController::class, 'export'])->middleware('permission:M04.export');
        Route::get('meetings/report', [GovernanceMeetingController::class, 'report'])->middleware('permission:M04.export');
        Route::get('meetings/{governanceMeeting}', [GovernanceMeetingController::class, 'show'])->middleware('permission:M04.view');
        Route::put('meetings/{governanceMeeting}', [GovernanceMeetingController::class, 'update'])->middleware('permission:M04.edit');
        Route::delete('meetings/{governanceMeeting}', [GovernanceMeetingController::class, 'destroy'])->middleware('permission:M04.delete');
        Route::post('meetings/{governanceMeeting}/attendance', [GovernanceMeetingController::class, 'setAttendance'])->middleware('permission:M04.edit');
        Route::post('meetings/{governanceMeeting}/resolutions', [GovernanceMeetingController::class, 'addResolution'])->middleware('permission:M04.edit');

        // --- M07: Audit Organ -----------------------------------------------
        Route::get('audit-cycles', [AuditController::class, 'index'])->middleware('permission:M07.view');
        Route::post('audit-cycles', [AuditController::class, 'store'])->middleware('permission:M07.create');
        Route::get('audit-cycles/{auditCycle}', [AuditController::class, 'show'])->middleware('permission:M07.view');
        Route::put('audit-cycles/{auditCycle}', [AuditController::class, 'update'])->middleware('permission:M07.edit');
        Route::post('audit-cycles/{auditCycle}/findings', [AuditController::class, 'addFinding'])->middleware('permission:M07.create');
        Route::put('audit-cycles/{auditCycle}/findings/{finding}', [AuditController::class, 'updateFinding'])->middleware('permission:M07.edit');

        // --- M08: Conflict Resolution Organ ----------------------------------
        Route::get('cro-cases', [CroCaseController::class, 'index'])->middleware('permission:M08.view');
        Route::post('cro-cases', [CroCaseController::class, 'store'])->middleware('permission:M08.create');
        Route::get('cro-cases/{croCase}', [CroCaseController::class, 'show'])->middleware('permission:M08.view');
        Route::put('cro-cases/{croCase}', [CroCaseController::class, 'update'])->middleware('permission:M08.edit');

        // --- M09: Permanent Commissions — work plans -------------------------
        Route::get('work-plans', [CommissionWorkPlanController::class, 'index'])->middleware('permission:M09.view');
        Route::post('work-plans', [CommissionWorkPlanController::class, 'store'])->middleware('permission:M09.create');
        Route::get('work-plans/{commissionWorkPlan}', [CommissionWorkPlanController::class, 'show'])->middleware('permission:M09.view');
        Route::put('work-plans/{commissionWorkPlan}', [CommissionWorkPlanController::class, 'update'])->middleware('permission:M09.edit');
        Route::post('work-plans/{commissionWorkPlan}/approve', [CommissionWorkPlanController::class, 'approve'])->middleware('permission:M09.edit');

        // --- M10: Legal Commission ---------------------------------------------
        Route::get('legal-cases', [LegalCaseController::class, 'index'])->middleware('permission:M10.view');
        Route::post('legal-cases', [LegalCaseController::class, 'store'])->middleware('permission:M10.create');
        Route::get('legal-cases/{legalCase}', [LegalCaseController::class, 'show'])->middleware('permission:M10.view');
        Route::put('legal-cases/{legalCase}', [LegalCaseController::class, 'update'])->middleware('permission:M10.edit');

        // --- M11: Electoral Commission -------------------------------------------
        Route::get('election-cycles', [ElectionController::class, 'index'])->middleware('permission:M11.view');
        Route::post('election-cycles', [ElectionController::class, 'store'])->middleware('permission:M11.create');
        Route::get('election-cycles/{electionCycle}', [ElectionController::class, 'show'])->middleware('permission:M11.view');
        Route::put('election-cycles/{electionCycle}', [ElectionController::class, 'update'])->middleware('permission:M11.edit');
        Route::post('election-cycles/{electionCycle}/nominate', [ElectionController::class, 'nominate'])->middleware('permission:M11.edit');
        Route::post('election-cycles/{electionCycle}/certify-results', [ElectionController::class, 'certifyResults'])->middleware('permission:M11.edit');
    });
});
