# Part 07 — Implementation Roadmap, Agent Work Packages and Acceptance Gates

## 1. Delivery strategy

Do not ask separate agents to build plugins independently before platform contracts and domain ownership are frozen. The KSOS suite's lesson remains valid: first establish shared workflow, identity, authorization, audit, notifications and data conventions, then build dependent modules.

Recommended approach:
- one architecture owner controls canonical contracts;
- plugin owners implement bounded packages;
- integration owner maintains cross-plugin contract tests;
- product owner signs off workflow and acceptance criteria;
- security/safeguarding reviewer validates sensitive workflows;
- release manager controls edition manifest and version compatibility.

## 2. Proposed implementation waves

### Wave 0 — Repository and architecture audit
Deliverables:
- pinned LASABRO commit and branch;
- current plugin inventory;
- host-provided capability map;
- plugin dependency graph;
- manifest schema and extension-point documentation;
- baseline tests and build;
- Enterprise regression fingerprint;
- list of refactoring blockers.

Exit gate: no plugin is labelled reusable until source audit and tests are complete.

### Wave 1 — Platform foundations
- tenant and organization model alignment;
- role and contextual authorization;
- plugin/edition manifest;
- feature entitlement checks;
- audit and event contracts;
- files and secure attachments;
- notification/localization contracts;
- workflow/approval/case capability;
- SaaS provisioning foundation.

Exit gate: cross-tenant isolation tests, plugin lifecycle tests, permission tests and Enterprise regression tests pass.

### Wave 2 — Governance and institutional administration
- SportGovernance;
- SportMembership;
- organization structure designer;
- Meetings integration;
- HR/Recruitment/Archive/Compliance integration;
- governance calendar;
- policy and instrument management.

Exit gate: configurable club structure can represent Kiyovu's organs and a different club's distinct governance model without code changes.

### Wave 3 — Finance and commercial foundation
- Billing/Procurement/Payroll/Projects reuse upgrades;
- Payments;
- Accounting adapter;
- budgeting and approvals;
- sponsorship and supporter contribution workflows;
- member fee schedules and receipts.

Exit gate: payment event can be traced to source obligation, receipt, reconciliation and accounting reference without duplicate posting.

### Wave 4 — Core sporting operations
- SportCore;
- AthleteManagement;
- Coaching;
- Training;
- Competitions;
- sport packs for football, basketball and volleyball as first reference packs;
- attendance integration.

Exit gate: at least three sports can configure distinct roster, match and scoring rules without changing shared core code.

### Wave 5 — Youth, medical, facilities and safeguarding
- Academy/youth management;
- SportMedical;
- Safeguarding;
- SportFacilities;
- Trips and event safety integration.

Exit gate: minor registration, consent, clearance, access control and safeguarding response are structurally enforced.

### Wave 6 — Supporter, ticketing and USSD
- FanEngagement;
- Ticketing;
- USSD;
- mobile money provider adapters;
- campaigns and recurring contributions;
- event registration;
- reconciliation and exception queues.

Exit gate: end-to-end sandbox contribution, membership fee and ticket purchase journeys with callback replay and timeout tests.

### Wave 7 — SaaS hardening and analytics
- subscription plans and metering;
- tenant self-service;
- dashboards and reporting;
- observability and backups;
- penetration testing;
- load and recovery testing;
- data export/offboarding;
- AI-ready but human-controlled assistance.

Exit gate: production readiness review and pilot acceptance.

## 3. Agent work packages

| Package | Owner | Inputs | Outputs |
|---|---|---|---|
| A00 Repository Audit | Platform architect | LASABRO commit | Plugin inventory, capability map, compatibility matrix |
| A01 SaaS Foundation | Platform team | tenant model and plans | tenant provisioning, entitlements, subscription APIs |
| A02 Sport Governance | Governance team | KSOS phases 2, 8 | organs, membership rights, elections, policy versioning |
| A03 Institutional Admin | Admin team | KSOS phase 3 | positions, HR integrations, archive, calendar, risk |
| A04 Finance Integration | Finance team | KSOS phase 4 | finance workflows and Billing/Payments/Accounting contracts |
| A05 Fan Economy | Fan team | KSOS phase 5 | supporter, fan clubs, tickets, contribution campaigns |
| A06 Sport Core | Sport domain team | KSOS phase 6 | sport registry, teams, athletes, competitions |
| A07 Sport Packs | Discipline teams | sport rules | football, basketball, volleyball and future sport packs |
| A08 Academy & Welfare | Youth team | KSOS phase 6/7 | academy, guardian, consent, welfare and progression |
| A09 Integrity & Safeguarding | Safety team | KSOS phase 7 | safeguarding, integrity, disciplinary cases and appeals |
| A10 USSD & Payments | Payments team | Part 05 | USSD sessions, provider adapters, reconciliation |
| A11 Analytics | Data team | all domain contracts | KPI definitions, dashboards, reporting |
| A12 QA & Security | QA/security | all packages | tenant isolation, regression, threat model, release evidence |

## 4. Contract freeze required before parallel development

Freeze and publish:
- plugin ID/namespace/package naming;
- manifest schema and version policy;
- dependency and capability declarations;
- tenant identifier and organization context;
- user/role/permission contract;
- API response/error envelope;
- event naming and payload versioning;
- file/attachment contract;
- notification contract;
- workflow/approval contract;
- audit contract;
- frontend extension contract;
- translation key naming;
- money/currency representation;
- identifier strategy;
- soft-delete/immutable record policy;
- idempotency rules;
- feature entitlement contract.

Changes after freeze require an architecture decision record and compatibility plan.

## 5. Canonical domain events (illustrative)

- `sport.club.created.v1`
- `sport.team.created.v1`
- `sport.athlete.registered.v1`
- `sport.athlete.eligibility_changed.v1`
- `sport.fixture.published.v1`
- `sport.match.result_approved.v1`
- `sport.training.session_completed.v1`
- `sport.membership.approved.v1`
- `sport.membership.fee_assessed.v1`
- `sport.ticket.issued.v1`
- `sport.contribution.received.v1`
- `sport.payment.succeeded.v1`
- `sport.payment.failed.v1`
- `sport.safeguarding.report_received.v1`
- `sport.disciplinary.decision_issued.v1`
- `sport.sponsorship.deliverable_completed.v1`.

Events must carry tenant ID, source plugin, source record reference, event ID, schema version, occurred-at timestamp and correlation ID. Do not include sensitive medical or safeguarding payloads in broad domain events; publish minimal references and resolve details under authorization.

## 6. Testing strategy

### Unit
- domain rules;
- state transitions;
- fee calculations;
- roster eligibility;
- scoring and standings;
- payment status normalization;
- USSD menu/session transitions.

### Feature/integration
- plugin routes and permissions;
- tenant context;
- event consumers;
- payment callbacks;
- file access;
- notifications;
- exports and reports;
- workflow approvals;
- cross-plugin contracts.

### Security
- cross-tenant IDOR;
- role escalation;
- unauthorized export;
- malicious file upload;
- webhook spoof/replay;
- USSD replay and brute force;
- support access abuse;
- sensitive record enumeration;
- stale role/mandate access.

### Regression
- run LASABRO Enterprise tests and fingerprint suite after platform/plugin changes;
- verify unrelated plugins remain operational;
- verify translation bundle loading;
- verify plugin activation/deactivation and upgrade.

### Sport pack tests
- football scoring/standings;
- basketball quarter and shot scoring;
- volleyball set and rotation scoring;
- competition tie-breakers;
- athlete registration and roster cut-off;
- fixture rescheduling and result correction.

## 7. Data migration from KSOS

The transformation is a redesign, not a blind database copy. If a KSOS implementation or data exists:
1. inventory source tables and records;
2. map Kiyovu-specific roles and structures to tenant-configurable records;
3. map membership categories and rights;
4. map fee schedules and payment history;
5. map governance decisions and terms;
6. map player, academy, contracts and match records;
7. map financial records and reconcile opening balances;
8. map safeguarding and disciplinary records under restricted migration controls;
9. preserve source IDs and provenance;
10. run dry-run import and validation;
11. reconcile counts and balances;
12. obtain authorized sign-off;
13. switch over and preserve source archive.

Do not migrate passwords or payment credentials as plain data. Do not broaden access to sensitive case or medical records during migration.

## 8. Definition of done — edition level

LASABRO Sport is ready for a controlled pilot only when:
- installs through LASABRO edition/plugin lifecycle;
- uses canonical LASABRO host services;
- preserves all KSOS phase capabilities in the traceability register;
- supports at least football, basketball and volleyball as configured sport packs;
- supports at least two materially different governance templates;
- has strict tenant isolation across all data paths;
- has audited and tested plugin dependencies;
- supports membership, athletes, teams, competitions, training and match operations;
- supports budgeting, procurement, receipts and payment reconciliation;
- supports fan contributions and ticketing;
- supports integrated USSD sandbox flows;
- enforces safeguarding and sensitive-data restrictions;
- has usable multilingual web/PWA experience;
- supports tenant data export and backup/restore;
- has security, regression, integration and performance test evidence;
- has documented support, incident response and release procedures.

## 9. Decisions that remain open

These are implementation decisions, not reasons to delay the product specification:
1. Exact current LASABRO main commit and plugin manifest schema.
2. Whether workflow/case/approval are host-provided or separate reusable plugins.
3. Exact SaaS subscription/billing capability ownership.
4. First launch country/provider agreements and settlement model.
5. Which payment providers pass legal and commercial due diligence.
6. Whether ticketing uses a third-party ticketing system or LASABRO-owned ticket inventory.
7. Federation APIs and data-sharing agreements available in the first launch markets.
8. Jurisdiction-specific data residency, retention, child protection and financial rules.
9. Exact first-release sport packs and competition formats.
10. Pilot tenant, migration scope and acceptance authority.

## 10. Final implementation instruction

All agents must treat this document set as a coordinated specification. Do not invent competing table names, plugin IDs, event names, permission codes, route prefixes, tenant keys or state machines. Where an item is unspecified, raise an architecture decision request and wait for the canonical decision before implementing a conflicting convention.
