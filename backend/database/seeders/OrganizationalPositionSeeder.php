<?php

namespace Database\Seeders;

use App\Models\OrganizationalPosition;
use App\Models\OrganizationalUnit;
use App\Models\OrganizationalUnitType;
use App\Models\PositionAssignmentStatus;
use Illuminate\Database\Seeder;

/**
 * Encodes the organs, commissions, HQ departments, and named positions
 * exactly as described in the Constitution and Internal Rules, so the
 * `organizational_positions` table is populated with real seats — not
 * placeholders — from day one. Term lengths (5 years, 3 years, etc.) come
 * directly from the articles cited in each row.
 */
class OrganizationalPositionSeeder extends Seeder
{
    public function run(): void
    {
        // --- Position assignment statuses -----------------------------------
        foreach ([
            ['code' => 'pending_approval', 'name_en' => 'Pending Approval'],
            ['code' => 'active', 'name_en' => 'Active'],
            ['code' => 'expired', 'name_en' => 'Expired'],
            ['code' => 'revoked', 'name_en' => 'Revoked'],
        ] as $status) {
            PositionAssignmentStatus::updateOrCreate(['code' => $status['code']], $status);
        }

        // --- Organizational unit types ---------------------------------------
        $types = [
            'organ' => 'Organ',
            'board' => 'Board',
            'commission' => 'Commission',
            'committee' => 'Committee',
            'hq_department' => 'HQ Department',
            'honorary_college' => 'Honorary College',
        ];
        $typeIds = [];
        foreach ($types as $code => $name) {
            $typeIds[$code] = OrganizationalUnitType::updateOrCreate(
                ['code' => $code],
                ['name_en' => $name]
            )->id;
        }

        // --- Organizational units + positions --------------------------------
        // Each entry: unit name, unit type, constitution reference, positions[]
        $structure = [
            [
                'name' => 'Executive Organ',
                'type' => 'organ',
                'ref' => 'Const. Art. 38-43',
                'positions' => [
                    ['title' => 'President', 'ref' => 'Const. Art. 38(1)', 'term' => 5, 'renewable' => true, 'max_renewals' => 1],
                    ['title' => 'Vice-President', 'ref' => 'Const. Art. 38(2)', 'term' => 5, 'renewable' => true, 'max_renewals' => 1],
                    ['title' => 'Secretary General', 'ref' => 'Const. Art. 38(3)', 'term' => 5, 'renewable' => true, 'max_renewals' => 1],
                    ['title' => 'Treasurer', 'ref' => 'Const. Art. 38(4)', 'term' => 5, 'renewable' => true, 'max_renewals' => 1],
                    ['title' => 'Director of Technical Affairs', 'ref' => 'Const. Art. 38(5)', 'term' => 5, 'renewable' => true, 'max_renewals' => 1],
                ],
            ],
            [
                'name' => 'Board of Directors',
                'type' => 'board',
                'ref' => 'Const. Art. 35-37',
                'positions' => [
                    ['title' => 'Board Member', 'ref' => 'Const. Art. 35', 'term' => 5, 'renewable' => true, 'max_renewals' => null],
                ],
            ],
            [
                'name' => 'Audit Organ',
                'type' => 'organ',
                'ref' => 'Const. Art. 45-48',
                'positions' => [
                    ['title' => 'Audit Organ Member', 'ref' => 'Const. Art. 45', 'term' => 3, 'renewable' => true, 'max_renewals' => null],
                ],
            ],
            [
                'name' => 'Conflict Resolution Organ',
                'type' => 'organ',
                'ref' => 'Const. Art. 21; IR Art. 91-95',
                'positions' => [
                    ['title' => 'Conflict Resolution Organ Member', 'ref' => 'IR Art. 91', 'term' => 3, 'renewable' => true, 'max_renewals' => null],
                ],
            ],
            [
                'name' => 'Electoral Commission',
                'type' => 'commission',
                'ref' => 'IR Art. 64-75',
                'positions' => [
                    ['title' => 'Electoral Commission Member', 'ref' => 'IR Art. 64', 'term' => null, 'renewable' => false, 'max_renewals' => null],
                ],
            ],
            [
                'name' => 'Legal Commission',
                'type' => 'commission',
                'ref' => 'IR Art. 102-113',
                'positions' => [
                    ['title' => 'Legal Commission President', 'ref' => 'IR Art. 102', 'term' => 3, 'renewable' => true, 'max_renewals' => null],
                    ['title' => 'Legal Commission Member', 'ref' => 'IR Art. 102', 'term' => 3, 'renewable' => true, 'max_renewals' => null],
                ],
            ],
            [
                'name' => 'HR Committee',
                'type' => 'committee',
                'ref' => 'IR Art. 135-141',
                'positions' => [
                    ['title' => 'HR Committee Member', 'ref' => 'IR Art. 135', 'term' => 3, 'renewable' => true, 'max_renewals' => null],
                ],
            ],
            [
                'name' => 'Honorary College',
                'type' => 'honorary_college',
                'ref' => 'Const. Art. 55-56; IR Art. 35-43',
                'positions' => [
                    ['title' => 'Honorary College President', 'ref' => 'Const. Art. 55', 'term' => 3, 'renewable' => true, 'max_renewals' => null],
                    ['title' => 'Honorary College Vice-President', 'ref' => 'Const. Art. 55', 'term' => 3, 'renewable' => true, 'max_renewals' => null],
                    ['title' => 'Honorary College Secretary', 'ref' => 'Const. Art. 55', 'term' => 3, 'renewable' => true, 'max_renewals' => null],
                ],
            ],
        ];

        // Six core Permanent Commissions (Const. Art. 54) — each gets a
        // President + Member position, mirroring the 6 Strategic Pillars.
        $corePillars = [
            'Financial Sustainability', 'Sporting Performance', 'Infrastructure & Facilities',
            'Youth & Academy Development', 'Fan & Community Engagement', 'Governance & Compliance',
        ];
        foreach ($corePillars as $pillar) {
            $structure[] = [
                'name' => "{$pillar} Commission",
                'type' => 'commission',
                'ref' => 'Const. Art. 54',
                'positions' => [
                    ['title' => "Commission President — {$pillar}", 'ref' => 'Const. Art. 54', 'term' => 3, 'renewable' => true, 'max_renewals' => null],
                    ['title' => "Commission Member — {$pillar}", 'ref' => 'Const. Art. 54', 'term' => 3, 'renewable' => true, 'max_renewals' => null],
                ],
            ];
        }

        // 13 HQ Personnel positions (Const. Art. 63-77; IR Art. 119-134) —
        // paid staff, no fixed elective term (contract-based).
        $hqTitles = [
            'CEO / Managing Director', 'Club Secretary', 'Sporting Director', 'Financial Director',
            'Marketing & Commercial Director', 'Operations Director', 'Strategy & Development Director',
            'Kiyovu Store Manager', 'Supporter Liaison Officer', 'Safety & Security Officer',
            'Medical Doctor', 'Physiotherapist', 'Media & Digital Officer', 'Child Safeguarding Officer',
            'Head Coach',
        ];
        foreach ($hqTitles as $title) {
            $structure[] = [
                'name' => "HQ — {$title}",
                'type' => 'hq_department',
                'ref' => 'Const. Art. 63-77',
                'positions' => [
                    ['title' => $title, 'ref' => 'Const. Art. 63-77', 'term' => null, 'renewable' => false, 'max_renewals' => null],
                ],
            ];
        }

        foreach ($structure as $unitData) {
            $unit = OrganizationalUnit::updateOrCreate(
                ['name_en' => $unitData['name']],
                [
                    'organizational_unit_type_id' => $typeIds[$unitData['type']],
                    'constitution_reference' => $unitData['ref'],
                ]
            );

            foreach ($unitData['positions'] as $positionData) {
                OrganizationalPosition::updateOrCreate(
                    ['organizational_unit_id' => $unit->id, 'title_en' => $positionData['title']],
                    [
                        'constitution_reference' => $positionData['ref'],
                        'default_term_years' => $positionData['term'],
                        'is_renewable' => $positionData['renewable'],
                        'max_renewals' => $positionData['max_renewals'],
                    ]
                );
            }
        }
    }
}
