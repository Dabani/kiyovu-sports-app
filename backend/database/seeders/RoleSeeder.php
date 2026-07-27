<?php

namespace Database\Seeders;

use App\Models\AccountStatus;
use App\Models\BaseRole;
use App\Models\Language;
use App\Models\Module;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // --- Languages (requirement #10) ---------------------------------
        $languages = [
            ['code' => 'en', 'name_native' => 'English', 'name_en' => 'English', 'sort_order' => 1],
            ['code' => 'fr', 'name_native' => 'Français', 'name_en' => 'French', 'sort_order' => 2],
            ['code' => 'rw', 'name_native' => 'Ikinyarwanda', 'name_en' => 'Kinyarwanda', 'sort_order' => 3],
        ];
        foreach ($languages as $lang) {
            Language::updateOrCreate(['code' => $lang['code']], $lang);
        }

        // --- Account statuses ----------------------------------------------
        $statuses = [
            ['code' => 'pending', 'name_en' => 'Pending Verification', 'allows_login' => false],
            ['code' => 'active', 'name_en' => 'Active', 'allows_login' => true],
            ['code' => 'suspended', 'name_en' => 'Suspended', 'allows_login' => false],
            ['code' => 'deactivated', 'name_en' => 'Deactivated', 'allows_login' => false],
        ];
        foreach ($statuses as $status) {
            AccountStatus::updateOrCreate(['code' => $status['code']], $status);
        }

        // --- Base roles (§2.1 of architecture plan) -------------------------
        $baseRoles = [
            ['code' => 'super_admin', 'name_en' => 'Super Admin', 'sort_order' => 1],
            ['code' => 'executive', 'name_en' => 'Executive', 'sort_order' => 2],
            ['code' => 'board', 'name_en' => 'Board', 'sort_order' => 3],
            ['code' => 'commission', 'name_en' => 'Commission', 'sort_order' => 4],
            ['code' => 'personnel', 'name_en' => 'Personnel', 'sort_order' => 5],
            ['code' => 'technical_staff', 'name_en' => 'Technical Staff', 'sort_order' => 6],
            ['code' => 'member', 'name_en' => 'Member', 'sort_order' => 7],
            ['code' => 'external', 'name_en' => 'External', 'sort_order' => 8],
        ];
        foreach ($baseRoles as $role) {
            BaseRole::updateOrCreate(['code' => $role['code']], $role);
        }

        // --- Modules (§3 of architecture plan — M01 shown; M02+ seeded by
        // their own bundle's seeder as each module ships) -------------------
        $module = Module::updateOrCreate(
            ['code' => 'M01'],
            ['name_en' => 'Identity & Access', 'icon' => 'IconUsers', 'route_path' => '/admin/users', 'sort_order' => 1]
        );

        // --- Permissions for M01 --------------------------------------------
        foreach (['view', 'create', 'edit', 'delete', 'export'] as $action) {
            Permission::updateOrCreate(
                ['code' => "{$module->code}.{$action}"],
                ['module_id' => $module->id, 'action' => $action]
            );
        }

        // Super Admin gets every permission that exists, always (computed at
        // runtime in PermissionService is possible too, but seeding the
        // explicit grant keeps the model uniform and auditable).
        $superAdmin = BaseRole::where('code', 'super_admin')->first();
        $superAdmin->permissions()->sync(Permission::pluck('id'));
    }
}
