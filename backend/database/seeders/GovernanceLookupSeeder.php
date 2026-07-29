<?php

namespace Database\Seeders;

use App\Models\AttendanceStatus;
use App\Models\AuditFindingSeverity;
use App\Models\AuditFindingStatus;
use App\Models\BaseRole;
use App\Models\CandidateStatus;
use App\Models\CroCaseStatus;
use App\Models\CroDisputeType;
use App\Models\ElectionCycleStatus;
use App\Models\HonoraryStatusType;
use App\Models\LegalCaseStatus;
use App\Models\LegalCaseType;
use App\Models\MeetingStatus;
use App\Models\MeetingType;
use App\Models\MembershipCategory;
use App\Models\MembershipStatusType;
use App\Models\Module;
use App\Models\OrganizationalUnit;
use App\Models\OrganizationalUnitType;
use App\Models\Permission;
use App\Models\ResolutionOutcomeStatus;
use App\Models\WorkPlanStatus;
use Illuminate\Database\Seeder;

class GovernanceLookupSeeder extends Seeder
{
    public function run(): void
    {
        // Bundle 0's OrganizationalPositionSeeder covered every organ except
        // the General Assembly itself (it has no distinct "position" beyond
        // membership) — add it here so M04 meetings have a unit to attach to.
        $organType = OrganizationalUnitType::where('code', 'organ')->first();
        if ($organType) {
            OrganizationalUnit::updateOrCreate(
                ['name_en' => 'General Assembly'],
                ['organizational_unit_type_id' => $organType->id, 'constitution_reference' => 'Const. Art. 28-34']
            );
        }

        // --- M02 Membership --------------------------------------------------
        $this->seedRows(MembershipCategory::class, [
            ['code' => 'founder', 'name_en' => 'Founder Member', 'constitution_reference' => 'Const. Art. 11'],
            ['code' => 'adherent', 'name_en' => 'Adherent Member', 'constitution_reference' => 'Const. Art. 12'],
        ]);
        $this->seedRows(MembershipStatusType::class, [
            ['code' => 'pending', 'name_en' => 'Pending'],
            ['code' => 'active', 'name_en' => 'Active'],
            ['code' => 'rejected', 'name_en' => 'Rejected'],
            ['code' => 'resigned', 'name_en' => 'Resigned'],
            ['code' => 'expelled', 'name_en' => 'Expelled'],
            ['code' => 'suspended', 'name_en' => 'Suspended'],
        ]);

        // --- M03 Honorary ------------------------------------------------------
        $this->seedRows(HonoraryStatusType::class, [
            ['code' => 'active', 'name_en' => 'Active'],
            ['code' => 'revoked', 'name_en' => 'Revoked'],
        ]);

        // --- Shared governance meetings (M04/M05/M06/M09) ----------------------
        $this->seedRows(MeetingType::class, [
            ['code' => 'ordinary', 'name_en' => 'Ordinary'],
            ['code' => 'extraordinary', 'name_en' => 'Extraordinary'],
        ]);
        $this->seedRows(MeetingStatus::class, [
            ['code' => 'scheduled', 'name_en' => 'Scheduled'],
            ['code' => 'held', 'name_en' => 'Held'],
            ['code' => 'cancelled', 'name_en' => 'Cancelled'],
            ['code' => 'postponed', 'name_en' => 'Postponed'],
        ]);
        $this->seedRows(AttendanceStatus::class, [
            ['code' => 'present', 'name_en' => 'Present'],
            ['code' => 'absent', 'name_en' => 'Absent'],
            ['code' => 'excused', 'name_en' => 'Excused'],
            ['code' => 'represented', 'name_en' => 'Represented'],
        ]);
        $this->seedRows(ResolutionOutcomeStatus::class, [
            ['code' => 'adopted', 'name_en' => 'Adopted'],
            ['code' => 'rejected', 'name_en' => 'Rejected'],
            ['code' => 'deferred', 'name_en' => 'Deferred'],
        ]);

        // --- M07 Audit -----------------------------------------------------------
        $this->seedRows(AuditFindingSeverity::class, [
            ['code' => 'low', 'name_en' => 'Low'],
            ['code' => 'medium', 'name_en' => 'Medium'],
            ['code' => 'high', 'name_en' => 'High'],
            ['code' => 'critical', 'name_en' => 'Critical'],
        ]);
        $this->seedRows(AuditFindingStatus::class, [
            ['code' => 'open', 'name_en' => 'Open'],
            ['code' => 'in_progress', 'name_en' => 'In Progress'],
            ['code' => 'resolved', 'name_en' => 'Resolved'],
            ['code' => 'closed', 'name_en' => 'Closed'],
        ]);

        // --- M08 CRO -------------------------------------------------------------
        $this->seedRows(CroDisputeType::class, [
            ['code' => 'membership', 'name_en' => 'Membership Dispute'],
            ['code' => 'financial', 'name_en' => 'Financial Dispute'],
            ['code' => 'sporting', 'name_en' => 'Sporting Dispute'],
            ['code' => 'governance', 'name_en' => 'Governance Dispute'],
            ['code' => 'other', 'name_en' => 'Other'],
        ]);
        $this->seedRows(CroCaseStatus::class, [
            ['code' => 'submitted', 'name_en' => 'Submitted'],
            ['code' => 'under_review', 'name_en' => 'Under Review'],
            ['code' => 'hearing_scheduled', 'name_en' => 'Hearing Scheduled'],
            ['code' => 'resolved', 'name_en' => 'Resolved'],
            ['code' => 'appealed', 'name_en' => 'Appealed'],
            ['code' => 'closed', 'name_en' => 'Closed'],
        ]);

        // --- M09 Commission work plans --------------------------------------------
        $this->seedRows(WorkPlanStatus::class, [
            ['code' => 'draft', 'name_en' => 'Draft'],
            ['code' => 'submitted', 'name_en' => 'Submitted'],
            ['code' => 'approved', 'name_en' => 'Approved'],
            ['code' => 'in_progress', 'name_en' => 'In Progress'],
            ['code' => 'completed', 'name_en' => 'Completed'],
        ]);

        // --- M10 Legal -----------------------------------------------------------
        $this->seedRows(LegalCaseType::class, [
            ['code' => 'contract_review', 'name_en' => 'Contract Review'],
            ['code' => 'litigation', 'name_en' => 'Litigation'],
            ['code' => 'regulatory', 'name_en' => 'Regulatory'],
            ['code' => 'ip', 'name_en' => 'Intellectual Property'],
            ['code' => 'employment', 'name_en' => 'Employment'],
            ['code' => 'other', 'name_en' => 'Other'],
        ]);
        $this->seedRows(LegalCaseStatus::class, [
            ['code' => 'open', 'name_en' => 'Open'],
            ['code' => 'in_review', 'name_en' => 'In Review'],
            ['code' => 'awaiting_decision', 'name_en' => 'Awaiting Decision'],
            ['code' => 'closed', 'name_en' => 'Closed'],
        ]);

        // --- M11 Elections ---------------------------------------------------------
        $this->seedRows(ElectionCycleStatus::class, [
            ['code' => 'announced', 'name_en' => 'Announced'],
            ['code' => 'nomination_open', 'name_en' => 'Nomination Open'],
            ['code' => 'voting_open', 'name_en' => 'Voting Open'],
            ['code' => 'closed', 'name_en' => 'Closed'],
            ['code' => 'results_certified', 'name_en' => 'Results Certified'],
        ]);
        $this->seedRows(CandidateStatus::class, [
            ['code' => 'nominated', 'name_en' => 'Nominated'],
            ['code' => 'approved', 'name_en' => 'Approved'],
            ['code' => 'withdrawn', 'name_en' => 'Withdrawn'],
            ['code' => 'elected', 'name_en' => 'Elected'],
            ['code' => 'not_elected', 'name_en' => 'Not Elected'],
        ]);

        // --- Modules M02-M11 + permissions -----------------------------------------
        $modules = [
            ['code' => 'M02', 'name_en' => 'Membership Management', 'icon' => 'IconId', 'route_path' => '/governance/members', 'sort_order' => 2],
            ['code' => 'M03', 'name_en' => 'Honorary Membership', 'icon' => 'IconAward', 'route_path' => '/governance/honorary', 'sort_order' => 3],
            ['code' => 'M04', 'name_en' => 'General Assembly', 'icon' => 'IconUsersGroup', 'route_path' => '/governance/general-assembly', 'sort_order' => 4],
            ['code' => 'M05', 'name_en' => 'Board of Directors', 'icon' => 'IconGavel', 'route_path' => '/governance/board', 'sort_order' => 5],
            ['code' => 'M06', 'name_en' => 'Executive Organ', 'icon' => 'IconBriefcase', 'route_path' => '/governance/executive', 'sort_order' => 6],
            ['code' => 'M07', 'name_en' => 'Audit Organ', 'icon' => 'IconClipboardCheck', 'route_path' => '/governance/audit', 'sort_order' => 7],
            ['code' => 'M08', 'name_en' => 'Conflict Resolution Organ', 'icon' => 'IconScale', 'route_path' => '/governance/conflict-resolution', 'sort_order' => 8],
            ['code' => 'M09', 'name_en' => 'Permanent Commissions', 'icon' => 'IconUsers', 'route_path' => '/governance/commissions', 'sort_order' => 9],
            ['code' => 'M10', 'name_en' => 'Legal Commission', 'icon' => 'IconFileText', 'route_path' => '/governance/legal', 'sort_order' => 10],
            ['code' => 'M11', 'name_en' => 'Electoral Commission', 'icon' => 'IconCheckbox', 'route_path' => '/governance/elections', 'sort_order' => 11],
        ];

        foreach ($modules as $moduleData) {
            $module = Module::updateOrCreate(['code' => $moduleData['code']], $moduleData);
            foreach (['view', 'create', 'edit', 'delete', 'export'] as $action) {
                Permission::updateOrCreate(
                    ['code' => "{$module->code}.{$action}"],
                    ['module_id' => $module->id, 'action' => $action]
                );
            }
        }

        // Super Admin: every permission, always.
        BaseRole::where('code', 'super_admin')->first()?->permissions()->sync(Permission::pluck('id'));

        // Executive base role gets full access to all governance modules
        // (they run these organs day-to-day); Board/Commission base roles
        // get view+export by default — finer per-organ access is granted
        // via specific organizational_positions (§2.2), not here.
        $executiveRole = BaseRole::where('code', 'executive')->first();
        $governanceModuleCodes = array_column($modules, 'code');
        $executivePermissionIds = Permission::whereIn(
            'code',
            collect($governanceModuleCodes)->flatMap(fn ($code) => [
                "{$code}.view", "{$code}.create", "{$code}.edit", "{$code}.export",
            ])->all()
        )->pluck('id');
        $executiveRole?->permissions()->sync(
            $executiveRole->permissions->pluck('id')->merge($executivePermissionIds)->unique()
        );

        foreach (['board', 'commission'] as $roleCode) {
            $role = BaseRole::where('code', $roleCode)->first();
            $viewExportIds = Permission::whereIn(
                'code',
                collect($governanceModuleCodes)->flatMap(fn ($code) => ["{$code}.view", "{$code}.export"])->all()
            )->pluck('id');
            $role?->permissions()->sync($role->permissions->pluck('id')->merge($viewExportIds)->unique());
        }
    }

    private function seedRows(string $modelClass, array $rows): void
    {
        foreach ($rows as $row) {
            $modelClass::updateOrCreate(['code' => $row['code']], $row);
        }
    }
}
