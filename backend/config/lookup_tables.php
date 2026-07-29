<?php

/**
 * Registry of DB-driven lookup tables reachable via
 * /api/admin/lookups/{table}. The frontend System Settings screen (M39)
 * reads this same list (mirrored in
 * frontend/src/features/admin/settings/lookupTablesRegistry.ts) to render
 * one generic management UI for every one of them.
 *
 * As each module bundle ships its own lookup tables (e.g.
 * membership_categories in Bundle 2, season_ticket_tiers in Bundle 5), add
 * an entry here — no controller code changes needed.
 */
return [
    'base-roles' => ['table' => 'base_roles', 'label' => 'Base Roles', 'sort_column' => 'sort_order'],
    'genders' => ['table' => 'genders', 'label' => 'Genders'],
    'account-statuses' => ['table' => 'account_statuses', 'label' => 'Account Statuses'],
    'languages' => ['table' => 'languages', 'label' => 'Languages', 'sort_column' => 'sort_order'],
    'districts' => ['table' => 'districts', 'label' => 'Districts'],
    'organizational-unit-types' => ['table' => 'organizational_unit_types', 'label' => 'Organizational Unit Types'],
    'position-assignment-statuses' => ['table' => 'position_assignment_statuses', 'label' => 'Position Assignment Statuses'],
    'notification-channels' => ['table' => 'notification_channels', 'label' => 'Notification Channels'],
    'notification-statuses' => ['table' => 'notification_statuses', 'label' => 'Notification Statuses'],

    // Read-only listing (title_en instead of name_en, managed via its own
    // seeder/module in Bundle 2 — not editable through the generic CRUD
    // actions here, only listed for the position-assignment dropdown).
    'organizational-positions' => ['table' => 'organizational_positions', 'label' => 'Organizational Positions', 'sort_column' => 'title_en'],

    // Read-only listing for populating organ/commission selectors on
    // meeting and work-plan forms.
    'organizational-units' => ['table' => 'organizational_units', 'label' => 'Organizational Units', 'sort_column' => 'name_en'],

    // --- Bundle 2: Governance lookups -------------------------------------
    'membership-categories' => ['table' => 'membership_categories', 'label' => 'Membership Categories'],
    'membership-status-types' => ['table' => 'membership_status_types', 'label' => 'Membership Status Types'],
    'honorary-status-types' => ['table' => 'honorary_status_types', 'label' => 'Honorary Status Types'],
    'meeting-types' => ['table' => 'meeting_types', 'label' => 'Meeting Types'],
    'meeting-statuses' => ['table' => 'meeting_statuses', 'label' => 'Meeting Statuses'],
    'attendance-statuses' => ['table' => 'attendance_statuses', 'label' => 'Attendance Statuses'],
    'resolution-outcome-statuses' => ['table' => 'resolution_outcome_statuses', 'label' => 'Resolution Outcome Statuses'],
    'audit-finding-severities' => ['table' => 'audit_finding_severities', 'label' => 'Audit Finding Severities'],
    'audit-finding-statuses' => ['table' => 'audit_finding_statuses', 'label' => 'Audit Finding Statuses'],
    'cro-dispute-types' => ['table' => 'cro_dispute_types', 'label' => 'CRO Dispute Types'],
    'cro-case-statuses' => ['table' => 'cro_case_statuses', 'label' => 'CRO Case Statuses'],
    'work-plan-statuses' => ['table' => 'work_plan_statuses', 'label' => 'Work Plan Statuses'],
    'legal-case-types' => ['table' => 'legal_case_types', 'label' => 'Legal Case Types'],
    'legal-case-statuses' => ['table' => 'legal_case_statuses', 'label' => 'Legal Case Statuses'],
    'election-cycle-statuses' => ['table' => 'election_cycle_statuses', 'label' => 'Election Cycle Statuses'],
    'candidate-statuses' => ['table' => 'candidate_statuses', 'label' => 'Candidate Statuses'],
];
