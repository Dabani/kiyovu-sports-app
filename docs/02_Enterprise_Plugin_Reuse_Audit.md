# Part 02 — LASABRO Enterprise Plugin Reuse and Upgrade Audit

## 1. Purpose and evidence status

This part identifies existing Enterprise plugins that may be reused in LASABRO Sport and those that need adaptation. The initial inventory is drawn from the previously inspected LASABRO Enterprise repository snapshot (3 December 2026), where these plugin directories were observed:

`archive`, `attendance`, `billing`, `compliance`, `files`, `hr`, `leave`, `meetings`, `payroll`, `plugin-manager`, `portal`, `procurement`, `projects`, `recruitment`, `service-desk`, `time-tracking`, `trips`.

The public repository confirms the `plugins/` structure and the intended plugin-based edition architecture. However, the exact current main-branch code, manifest schemas, test state, dependency graph and recent refactoring status must be re-audited at the commit selected for Sport. This document therefore gives **reuse decisions**, not a false claim that all plugins have already passed integration tests.

## 2. Plugin disposition matrix

| Existing plugin | Sport disposition | Required work before reuse | Sport use |
|---|---|---|---|
| Archive | KEEP + UPGRADE | Verify retention, legal hold, classification, document versioning, tenant isolation, bulk import/export and links to sporting records | Constitutions, contracts, registration files, minutes, medical evidence (restricted), licensing files |
| Attendance | KEEP + UPGRADE | Separate staff attendance, athlete session attendance, event check-in and school attendance; support recurring sessions and team rosters | Training, academy, staff, volunteers, match/event check-in |
| Billing | KEEP + UPGRADE | Generalize from business invoices to memberships, subscriptions, sponsorship instalments, ticket orders and programme fees; clarify invoice vs payment ownership | Invoices, receivables, subscriptions, payment requests |
| Compliance | KEEP + MAJOR UPGRADE | Add configurable licensing criteria, evidence packs, recurring obligations, federation/jurisdiction profiles, expiry and remediation | Club licensing, athlete eligibility, policy compliance, audit readiness |
| Files | KEEP + UPGRADE | Verify tenant-scoped storage, private access, malware scanning, signed URLs, retention, evidence immutability and media rights | Documents, photos, videos, contracts, medical/safeguarding evidence |
| HR | KEEP + UPGRADE | Reconcile HR plugin migration/refactoring; add volunteer and sports-specific staff categories without merging athlete records into employee records | Employees, coaches, officials, medical and operations staff |
| Leave | KEEP | Check employee/contractor applicability and calendar integration | Staff leave and availability |
| Meetings | KEEP + UPGRADE | Verify translation keys, agenda/minutes, attendance, quorum, resolutions, confidential sessions, voting and action tracking | GA, board, committees, disciplinary panels, staff meetings |
| Payroll | KEEP + UPGRADE | Add sports remuneration, bonuses, allowances, image-rights/tax considerations only through jurisdiction packs; integrate with Accounting if available | Staff and athlete payroll/remuneration where legally applicable |
| Plugin Manager | KEEP + CRITICAL UPGRADE | Validate dependency resolution, edition compatibility, signature/trust, migration lifecycle, activation rollback, version constraints and plugin permissions | Runtime management of Sport plugins |
| Portal | KEEP + MAJOR UPGRADE | Multiple portal personas and scoped access; fan, member, parent, athlete, sponsor, partner and federation views | Self-service and stakeholder portals |
| Procurement | KEEP + UPGRADE | Configurable procurement thresholds and policy templates; vendor due diligence, conflict checks, quotations, tendering, contracts and asset linkage | Club procurement and facilities/equipment purchases |
| Projects | KEEP + UPGRADE | Add season plans, facility projects, academy programmes, community projects, sponsorship activations, milestones and grants | Strategic/action plans and project delivery |
| Recruitment | KEEP + UPGRADE | Support coaching/technical recruitment, volunteer screening, referee/official hiring, background checks and role-specific clearances | Staff, coach, volunteer and academy-facing recruitment |
| Service Desk | OPTIONAL KEEP + UPGRADE | Use for internal IT/facility support only; separate incident types, asset links, SLAs and tenant portal | IT, venue, equipment and operations tickets |
| Time Tracking | OPTIONAL KEEP + UPGRADE | Distinguish billable time, staff time, coaching hours, volunteer hours and training duration; avoid treating session attendance as timesheet | Staff and programme time capture |
| Trips | KEEP + UPGRADE | Sports delegation, team travel, tours, away fixtures, accommodation, guardian consent, itinerary, emergency contacts and travel risk | Team travel and institutional travel |

### 2.1 Important distinction: plugin reuse does not mean domain ownership reuse

Examples:
- Billing owns invoice generation and receivable workflows; the Payments/USSD plugin owns gateway transactions and reconciliation events; Accounting owns posted ledger entries.
- Attendance owns attendance records and event check-ins; the Sport Training plugin owns training sessions and session plans.
- HR owns employment relationships; Athlete Management owns player/athlete profiles and sporting eligibility.
- Files owns storage and access mechanics; Safeguarding owns the business classification, restricted access rules and case lifecycle for sensitive reports.
- Projects owns project delivery; Sporting Operations owns fixtures, competitions, squads and match operations.

No new Sport plugin may directly modify another plugin's private tables to avoid implementing a proper contract.

## 3. Existing Enterprise host capabilities to verify

The earlier repository snapshot documented the following platform capabilities in the host/framework direction: authentication, organization context, plugin lifecycle, API routing, permission/role infrastructure and shared services. The Enterprise host must be inspected for actual ownership and readiness before duplicating any of them.

Create a capability map with columns:
`capability_code`, `provider_type` (host/plugin), `provider_plugin_id`, `contract_version`, `status`, `tests`, `consumer_plugins`.

Candidate shared capabilities:
- Authentication and user identity.
- Organization/tenant context.
- Authorization and permission evaluation.
- Plugin discovery, dependency resolution and lifecycle.
- Audit/event recording.
- File storage and attachment references.
- Notification dispatch.
- Localization and translation.
- Settings/configuration.
- Workflow/approval engine (if host does not already provide it).
- Scheduler and queues.
- API resource conventions.
- UI extension registry and navigation.
- Feature entitlements and plan checks (may require new SaaS core work).

Do not create a second Sport-specific implementation of a capability already supplied by the host.

## 4. Mandatory source audit checklist

Before a plugin is accepted for Sport:
1. Read its `composer.json`, manifest, provider and package metadata.
2. Confirm stable plugin ID, namespace, semantic version and package type.
3. Confirm dependencies and minimum compatible versions.
4. Inspect migrations for tenant ownership, foreign keys, indexes, destructive changes and database portability.
5. Inspect routes and middleware; verify tenant context and permission enforcement.
6. Inspect policies and permission declarations.
7. Inspect frontend route/menu/widget registration.
8. Inspect translation bundle loading and fallback behavior.
9. Inspect event contracts and cross-plugin imports.
10. Run unit, feature, integration, migration-upgrade and tenant-isolation tests.
11. Verify disable/re-enable behavior and data retention.
12. Verify upgrade/rollback procedure and migration safety.
13. Inspect export, search, notification and queue paths for tenant leakage.
14. Review sensitive data classification and access logging.
15. Record known defects and approved exclusions.

### 4.1 Plugin compatibility states

- `candidate`: discovered, not yet inspected.
- `audited`: source inspected, no integration approval yet.
- `compatible`: contracts and tests pass for the selected framework version.
- `compatible_with_adapters`: usable only through a documented adapter or extension.
- `upgrade_required`: known gaps block Sport adoption.
- `blocked`: security, tenancy or architectural defect prevents use.
- `excluded`: intentionally not included in the Sport edition.

## 5. Known refactoring risks to address

### 5.1 HR route ownership

Prior Enterprise development discussions indicated that HR routes should have moved when the HR functionality was converted into the `Lasabro.Hr` plugin. Re-audit all routes, policies, translations, models and migrations to ensure the host does not retain duplicate legacy HR ownership.

### 5.2 Meeting translations

Prior work encountered raw translation keys in the Meetings plugin, and a proposed fix affected previously working plugins. Before Sport depends on Meetings:
- establish canonical translation bundle registration;
- ensure plugin namespaces are collision-free;
- add missing-key and fallback tests;
- test multiple plugins together, not just Meetings in isolation;
- verify frontend and backend translation key parity.

### 5.3 Plugin manifest and lifecycle

The earlier Enterprise architecture snapshot used `Lasabro\Framework\PluginServiceProvider`, a manifest under `extra.lasabro`, and a plugin lifecycle manager. Confirm current schemas rather than copying stale manifest examples. In particular, test:
- `provided` capabilities;
- `boot_all` or equivalent boot behavior;
- plugin dependencies and version ranges;
- edition allow/deny lists;
- migrations and route loading;
- deactivation without data loss;
- plugin-manager UI/API authorization.

### 5.4 Tenant model alignment

The previous Enterprise snapshot contained an organization-context approach and organization-scoped data. Sport must verify that every reused plugin uses the same canonical tenant key and middleware. Avoid introducing a second `tenant_id` convention if LASABRO's authoritative field is `organization_id`; document the chosen canonical model once.

## 6. New plugins required for Sport

| Proposed plugin | Reason |
|---|---|
| `Lasabro.SportCore` | Sport registry, disciplines, governing rules, seasons, teams, roster concepts and sport-specific configuration |
| `Lasabro.SportGovernance` | Configurable organs, membership rights, elections, quorum, resolutions and governance instruments |
| `Lasabro.SportMembership` | Club membership lifecycle, categories, fees, renewals and membership cards |
| `Lasabro.AthleteManagement` | Athlete profiles, eligibility, registration, contracts, transfers, loans and sporting history |
| `Lasabro.Coaching` | Coach profiles, qualifications, staff assignments, plans and evaluations |
| `Lasabro.Competitions` | Competition formats, fixtures, standings, results, sanctions and tournament administration |
| `Lasabro.Training` | Training plans, sessions, attendance, drills, load and development monitoring |
| `Lasabro.SportMedical` | Medical clearance, injury/return-to-play workflows and restricted health records |
| `Lasabro.Safeguarding` | Safeguarding policies, reports, clearances, case controls and protected disclosures |
| `Lasabro.SportFacilities` | Venue, pitch/court, equipment, maintenance, inspections and bookings |
| `Lasabro.Ticketing` | Ticket inventory, seats/stands, passes, QR/serial validation, gate scanning and refunds |
| `Lasabro.FanEngagement` | Supporters, fan clubs, campaigns, loyalty/recognition, surveys and fan communications |
| `Lasabro.Sponsorship` | Sponsor pipeline, agreements, rights inventory, deliverables, activation and valuation |
| `Lasabro.Payments` | Provider-independent payment orchestration, collection, payout, refunds, reconciliation and webhook processing |
| `Lasabro.USSD` | Interactive USSD session/menu journeys integrated into payments, membership, ticketing and fan services |
| `Lasabro.SportAnalytics` | Sporting and organizational KPIs, benchmarking, dashboards and report models |
| `Lasabro.FederationConnect` | Optional adapters and controlled exchange with federations, leagues and competition bodies |

A plugin may be split further if implementation size or release independence requires it. Do not split merely to create many tiny packages.

## 7. Recommended Sport edition bundle

### Required platform dependencies
- LASABRO host/framework and web kit.
- Authentication, organization context, authorization, audit, files, notifications and localization capabilities.
- Plugin Manager.
- SaaS subscription/entitlement capability (new or confirmed host capability).

### Core Sport plugins
- SportCore.
- SportGovernance.
- SportMembership.
- AthleteManagement.
- Competitions.
- Coaching and Training.
- Safeguarding.
- Payments.
- FanEngagement.
- SportAnalytics.

### Optional/plan-dependent plugins
- Sponsorship.
- Ticketing.
- USSD.
- SportMedical.
- SportFacilities.
- FederationConnect.
- Academy/Youth Development (may be a module in AthleteManagement initially, but should have a clear plugin boundary if it grows).
- Procurement, Payroll, HR, Meetings, Archive, Compliance, Billing, Portal, Projects, Attendance, Trips and other reusable Enterprise plugins.

Optional does not mean that safety controls can be switched off when the corresponding activities are being conducted. For example, if a club registers minors or runs a youth academy, applicable safeguarding and consent controls must be active.
