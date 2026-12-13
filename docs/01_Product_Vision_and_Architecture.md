# Part 01 — Product Vision and Target Architecture

## 1. Executive product definition

LASABRO Sport is a universal sports-organization operating platform. It combines institutional governance, membership, administration, finance, sporting operations, athlete development, supporter engagement, commercial activity, safeguarding, compliance and analytics.

It is an **edition of LASABRO**. The host application, startup kit, plugin lifecycle, web core, shared UI kit and common platform services remain LASABRO responsibilities. Sport-specific workflows are packaged as independent plugins with explicit dependencies and contracts.

### 1.1 Product operating model

A single SaaS deployment can host many customer organizations. Each customer may manage one or more clubs, teams, academies, branches, venues and sports. A club may run football, basketball and volleyball simultaneously. The organization may also have separate legal entities or affiliated structures where its jurisdiction and accounting model require them.

Recommended hierarchy:

```text
LASABRO SaaS Platform
  └── Edition: LASABRO Sport
       └── Tenant Organisation
            ├── Legal Entities (optional)
            ├── Clubs / Operating Units
            │    ├── Sports
            │    │    ├── Teams / Squads
            │    │    ├── Age / Competition Categories
            │    │    └── Programmes / Academies
            │    ├── Governance Organs
            │    ├── Departments / Committees
            │    ├── Members / Supporters / Partners
            │    ├── Facilities / Venues
            │    └── Financial Accounts / Budgets
            └── Tenant Users and Memberships
```

Do not collapse tenant, legal entity, club, team, sport and competition into one `organization_id`. They are different concepts with explicit relationships and lifecycle rules.

## 2. Architecture decision

### 2.1 Architecture style

Use a **modular monolith with plugin boundaries**, not microservices at the start.

Reasons:
- The existing LASABRO framework and Enterprise edition are Laravel-based.
- Shared transactions are important for membership, payment, accounting, procurement and approvals.
- The product must remain deployable on modest infrastructure during development and early adoption.
- Plugin packages provide modularity without requiring distributed infrastructure, network calls and operational overhead for every domain.
- Extract a service only when scale, isolation, regulatory requirements or independent release cadence justify it.

The architecture must nevertheless be service-ready: domain events, stable contracts, idempotency, explicit ownership and versioned APIs.

### 2.2 Logical layers

1. **LASABRO platform host:** authentication, organization context, plugin lifecycle, API routing, global exception handling, queues, scheduler, logging, configuration and edition entitlements.
2. **LASABRO shared capabilities:** permissions, audit, files, notifications, localization, settings, workflow/approval contracts and other host-provided services.
3. **Sport domain plugins:** governance, membership, sports registry, teams, athlete management, competitions, training, medical, facilities, ticketing, fan engagement and commercial workflows.
4. **Integration adapters:** payment gateways, USSD aggregators, SMS/voice, federation/league data exchange, identity verification, accounting exports and analytics.
5. **Presentation clients:** React/TypeScript web application, responsive PWA, optional native mobile clients and USSD/feature-phone journeys.
6. **SaaS operations:** tenant provisioning, subscriptions, plans, metering, support operations, backups, disaster recovery, observability and release management.

### 2.3 Domain ownership rules

- Every business concept has one authoritative owning plugin.
- Other plugins consume it through a public contract, API or domain event.
- No plugin queries another plugin's private tables or imports its internal models.
- Cross-plugin foreign references use stable public identifiers and declared dependency contracts.
- A plugin must remain portable to another LASABRO edition unless its manifest explicitly declares an edition-specific dependency.
- Deactivation hides functionality and blocks new operations but never deletes tenant data.
- Uninstallation is a separate privileged process with dependency checks, backup, retention checks and explicit confirmation.

## 3. Tenant and organization model

### 3.1 Tenant boundary

The SaaS tenant is the customer organization account. Every tenant-owned record must carry an organization/tenant scope or be reachable through a verified tenant-owned parent.

Recommended shared concepts:
- `organizations` — tenant identity and lifecycle.
- `organization_memberships` — user-to-tenant membership and tenant-level roles.
- `organization_settings` — tenant-wide configuration.
- `organization_domains` — verified custom domains, if enabled.
- `organization_subscriptions` — plan and billing relationship.
- `organization_entitlements` — effective feature/plugin entitlements.
- `clubs` — clubs or operating units under the tenant.
- `legal_entities` — legal entities, if the tenant has more than one.
- `organization_brands` — brand identities for multi-club structures.
- `organization_sports` — sports activated by the tenant.
- `organization_units` — departments, branches and operational units.

A single user may belong to multiple tenant organizations. A user may hold different roles in each tenant. Never use a global role assignment as a substitute for tenant-scoped membership.

### 3.2 Tenant isolation

Required controls:
- Resolve tenant context from authenticated membership, verified domain or explicit invitation context; never trust an arbitrary client-supplied tenant ID.
- Apply tenant scope in policies, services, query builders, exports, search, notifications, queues, scheduled jobs, webhooks and file access.
- Use composite unique keys and foreign-key strategies that prevent cross-tenant references where supported.
- Run automated isolation tests for every plugin.
- Use tenant-aware cache keys, storage paths, queue payloads, audit events and analytics aggregates.
- Cross-tenant support access must be time-limited, approved, purpose-bound and audited.
- Super-admin access is not ordinary tenant access; use a controlled support/break-glass workflow.

### 3.3 Organization structure designer

Provide a configurable structure designer:
- Add, rename, deactivate and order organizational organs, boards, executive committees, commissions, departments, working groups and subcommittees.
- Define parent-child relationships and reporting lines.
- Define mandate duration, appointment/election method, quorum, voting method and eligibility rules.
- Define whether a structure is mandatory, optional or not applicable for the tenant.
- Define term dates, vacancies, acting appointments, suspension, replacement and succession.
- Configure roles and responsibilities independently from user accounts.
- Define separation-of-duties and conflict-of-interest restrictions.
- Support multiple governance models and versioned constitutions/bylaws.
- Preserve historical structures; a structural change must not rewrite past decisions.

Kiyovu's GA, Board, Executive Organ, Audit Organ, Conflict Resolution Organ, Permanent Commissions and Legal Commission are a template pack, not mandatory universal organs.

## 4. Configurable policy and rules engine

The policy engine must allow administrators to configure business rules without code changes, within safe schema-supported boundaries.

Configuration domains:
- Membership categories, rights, eligibility and fees.
- Governance organs, roles, mandates, quorum and voting.
- Approval thresholds and authorized signatories.
- Workflow states, transitions, SLA, escalation and exception paths.
- Procurement thresholds and procurement methods.
- Financial periods, budgets, currencies and payment methods.
- Athlete eligibility, roster limits, age bands and registration documents.
- Sport-specific rules and match formats.
- Academy consent, welfare and progression requirements.
- Ticket types, season passes, fan clubs and supporter tiers.
- Sponsorship packages, inventory and deliverables.
- Safeguarding roles, report channels and escalation rules.
- Data retention, legal hold and access restrictions.
- Notifications, languages, dashboards and report templates.

Every rule needs:
- stable code;
- tenant/club scope;
- effective-from and effective-to dates;
- version;
- status and approval metadata;
- source/reference (law, constitution, policy, federation rule or internal decision);
- author and approver;
- change history;
- validation constraints.

Do not execute arbitrary administrator-provided PHP, SQL or scripts. Use declarative rule definitions, typed configuration and an allow-listed evaluator.

## 5. Workflow and case engine

Preserve the KSOS process-oriented engine as a shared platform capability or a reusable plugin only if the selected LASABRO framework does not already provide it.

Core concepts:
- workflow definitions and versions;
- workflow types;
- states and transitions;
- transition guards;
- actor/role resolution;
- approval steps;
- delegation and reassignment;
- SLA, reminders and escalation;
- comments and attachments;
- history and immutable event trail;
- exception/waiver decisions;
- case records, evidence, hearings, decisions and appeals.

Workflow lifecycle example:

```text
Draft → Submitted → Validation → Review → Approval → Execution → Closure
                         ↘ Rework / Rejection
```

Actual states are domain-specific and tenant-configurable. Do not impose this exact lifecycle on every process.

Cases are required for safeguarding, discipline, integrity, legal matters, complaints, conflicts, audit observations, incidents, grievances and risk events. Sensitive cases require restricted case teams and segregated evidence access.

## 6. Identity, roles and authorization

- Users can hold multiple roles concurrently.
- Roles are tenant-scoped and may be attached to a club, team, committee, event or case.
- Elected/appointed roles have effective dates and mandate records.
- Permissions follow `plugin.resource.action` or the LASABRO canonical convention after verification.
- Use role-based access control plus contextual policies (tenant, club, team, subject, case assignment, consent and conflict-of-interest).
- Enforce authorization in APIs and background jobs, not only in UI.
- Apply least privilege and separation of duties.
- Record privileged actions and sensitive-record views.
- Support external users (parents/guardians, sponsors, ticket holders, members, volunteers, medical providers) with scoped portal access.

## 7. API and frontend contracts

- Versioned REST API under the LASABRO host's canonical version prefix.
- React web client consumes API resources only; no direct database access.
- Stable pagination, filtering, sorting, validation and error envelopes.
- Idempotency keys for payment, ticket issuance, registrations and integration callbacks.
- API resources must expose only fields authorized for the current actor.
- Frontend navigation, routes, menu items, widgets, permissions and translations register through LASABRO extension points.
- All forms must support validation feedback, accessible labels, keyboard navigation and responsive layouts.
- PWA support should provide a safe offline shell and selected cached read-only content. Never cache highly sensitive medical, safeguarding or financial records without explicit security design.

## 8. Database and data modelling conventions

Adopt LASABRO plugin conventions after confirming the current manifest and migration contracts:
- ULID/UUID strategy consistent with framework.
- Tenant-aware keys and indexes.
- Relational lookup tables for configurable classifications; avoid database ENUMs.
- No JSON column as the sole source of truth for operational lists, permissions, statuses, sport types, workflow steps or approval rules.
- JSON may be used for bounded technical metadata or immutable snapshots where justified and documented.
- Money uses fixed precision decimals and explicit currency.
- Timestamps stored consistently (UTC) and rendered in tenant/user timezone.
- Use soft deletion only where the domain permits it; financial postings, audit evidence and disciplinary records need immutable/reversal/retention semantics.
- Every table has clear plugin ownership.
- Migrations are additive, reversible where possible and tested against upgrade paths.

## 9. SaaS edition composition

The edition manifest should distinguish:
- core required plugins;
- optional bundled plugins;
- installable marketplace plugins;
- incompatible plugins;
- edition defaults;
- feature entitlements;
- dependencies and minimum versions.

A tenant can enable/disable a feature only if:
1. the plugin is installed and compatible;
2. the tenant plan allows it;
3. required dependencies are enabled;
4. no mandatory legal/safety control is being disabled;
5. disabling will not corrupt or delete data.

The edition must offer a setup wizard to choose sports, organization type, governance template, financial model, languages, payment providers, optional modules and user roles.
