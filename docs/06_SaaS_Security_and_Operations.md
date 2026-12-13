# Part 06 — SaaS, Security, Compliance and Operational Readiness

## 1. SaaS operating model

LASABRO Sport is a multi-tenant SaaS edition. It should support:
- shared SaaS deployment with strict logical tenant isolation;
- dedicated deployment option for larger/regulatory customers where commercially justified;
- tenant onboarding and self-service organization setup;
- subscription plans, trials, renewals and invoices;
- plugin/feature entitlements;
- tenant-level user seats and usage limits;
- tenant data export and offboarding;
- support and service-level monitoring.

The tenant's subscription must not determine the legality of processing its data. Legal obligations and security controls apply independently of plan tier.

## 2. Subscription and entitlement architecture

Recommended SaaS core entities:
- `saas_plans`
- `saas_plan_versions`
- `saas_plan_features`
- `saas_subscriptions`
- `saas_subscription_items`
- `saas_entitlements`
- `saas_usage_counters`
- `saas_usage_events`
- `saas_invoices`
- `saas_payment_records`
- `saas_trials`
- `saas_grace_periods`
- `saas_suspension_events`
- `saas_tenant_provisioning_jobs`.

Plan dimensions may include:
- active users;
- clubs/teams;
- sports;
- athletes;
- storage;
- API usage;
- SMS/USSD transaction quota;
- ticket scan volume;
- report/analytics features;
- support level;
- optional plugin access.

Entitlements control product availability. They are not authorization. A user must still have permission to perform an action within an entitled feature.

### Suspension rules
- do not delete customer data when a subscription expires;
- apply a documented grace period;
- notify tenant administrators;
- distinguish read-only, limited operations and full suspension;
- preserve access to export, billing and support as required by contract and law;
- never block access to emergency safeguarding reporting solely because a tenant subscription is overdue;
- never silently interrupt an active payment reconciliation or legally required record retention process.

## 3. Tenant onboarding wizard

1. Create tenant and verify organization contact.
2. Select country, timezone, default currency and languages.
3. Select organization type: club, academy, multi-sport organization, association or other supported profile.
4. Select sport disciplines.
5. Select organization/governance template or start blank.
6. Configure legal entities and clubs.
7. Select membership model and categories.
8. Configure departments, organs, roles and approval thresholds.
9. Select optional modules.
10. Configure payment providers and merchant credentials (or defer).
11. Import members, athletes, staff and historical records using validated templates.
12. Configure privacy, retention, safeguarding and notification policies.
13. Invite users and assign scoped roles.
14. Run readiness checks and publish the tenant workspace.

All templates are starting points. Tenant administrators must review them before activation.

## 4. Security architecture

### 4.1 Authentication
- secure password hashing;
- MFA options for privileged users;
- email/phone verification;
- secure password reset;
- session/device management;
- rate limiting and credential-stuffing controls;
- optional SSO for enterprise plans;
- short-lived API tokens and rotation.

### 4.2 Authorization
- tenant-scoped RBAC plus contextual policy checks;
- least privilege;
- separation of duties;
- time-bound access;
- case-level confidentiality;
- guardian/child relationship checks;
- role/mandate expiry;
- emergency break-glass access with mandatory audit.

### 4.3 Data security
- TLS in transit;
- encryption at rest for database, backups and object storage;
- secrets manager or encrypted environment configuration;
- key rotation;
- private object storage and expiring signed URLs;
- malware scanning;
- content-type and file-size validation;
- backup encryption;
- secure export generation and expiry;
- log redaction.

### 4.4 Audit
Audit:
- login and authentication failures;
- role, permission and configuration changes;
- viewing or exporting sensitive records;
- financial approval and posting;
- payment and refund lifecycle;
- athlete registration and eligibility decisions;
- medical clearance state changes;
- safeguarding access and case actions;
- disciplinary decisions and appeals;
- plugin activation/deactivation;
- tenant support access;
- data export and deletion requests.

Audit records must be append-only from the application perspective. For legal and privacy obligations, retention/deletion rules need jurisdiction-specific design and must distinguish immutable financial records, safeguarding evidence, medical data and ordinary operational records.

## 5. Privacy and sensitive data

Data classes:
- public;
- internal;
- confidential;
- restricted;
- highly restricted (medical, safeguarding, minors, identity documents, whistleblower data).

For each field/data class define:
- purpose;
- lawful basis;
- collection notice;
- access roles;
- retention;
- disclosure recipients;
- export permissions;
- correction process;
- deletion/anonymization policy;
- audit requirement.

Minors' data must have guardian relationship and consent records where required. A guardian must not automatically gain access to all records or communications if law, safety concerns or court/authority restrictions say otherwise.

Medical and safeguarding data must be isolated by permission and service-layer policy. Do not include it in general search indexes, broad exports, AI prompts or notification previews.

## 6. Safeguarding as a protected capability

The Safeguarding plugin should be required when a tenant uses youth/minor programmes or other activities that trigger safeguarding obligations.

Controls:
- tenant safeguarding policy and action plan;
- named safeguarding lead and deputies;
- risk assessments;
- safer recruitment and background-check status;
- mandatory training;
- codes of conduct;
- parent/guardian consent;
- confidential reporting;
- triage, referral and response;
- interim protective measures;
- independent case assignment;
- evidence access controls;
- survivor-centred and trauma-informed handling;
- monitoring and annual review.

The FIFA Guardians model supports assessment, policy definition, implementation, education and monitoring. These concepts should be configurable and localized. https://inside.fifa.com/human-rights/fifa-guardians/guidance

## 7. Availability, resilience and performance

- health checks for API, database, queue, scheduler, storage, payment callbacks and USSD gateway;
- structured logs and correlation IDs;
- metrics and distributed tracing where useful;
- queue retry and dead-letter handling;
- idempotent jobs;
- database backups and restore drills;
- object-storage backup/versioning;
- disaster recovery plan;
- documented RPO/RTO by service tier;
- graceful degradation when external providers fail;
- maintenance windows and release communication;
- tenant-aware rate limits;
- database indexing and query monitoring;
- load testing for ticket launches and high-volume match-day events.

Offline PWA behavior must be explicitly limited. Do not promise that payment, ticket issuance, roster validation or sensitive-case workflows work offline unless their conflict and synchronization semantics have been designed and tested.

## 8. Data portability and lifecycle

- tenant export in documented formats;
- export of files with metadata and checksums;
- data migration/import templates;
- reconciliation and sign-off for imported financial/sporting records;
- retention and legal-hold management;
- account closure and deletion workflow;
- anonymization where appropriate;
- tenant deletion only after contractual, statutory and retention checks;
- export audit trail.

## 9. Integration governance

Every integration needs:
- owner and business purpose;
- provider/legal entity;
- data categories;
- credentials and secret rotation;
- API version and environment;
- scopes and consent;
- webhook verification;
- retry/backoff;
- idempotency;
- reconciliation;
- failure escalation;
- service-level expectation;
- data-processing agreement;
- exit/portability plan.

Federation integrations must be optional adapters. Use official APIs where authorized; otherwise support controlled import/export with provenance and human verification.

## 10. Localization and accessibility

Initial language baseline:
- English;
- French;
- Kinyarwanda;
- Kiswahili.

Languages must be extendable without source-code changes to every plugin. Translation keys must be namespaced and tested for missing keys and collisions. Tenant administrators may select enabled languages and default language.

Support:
- locale-aware date, number and currency formatting;
- timezone;
- accessible labels and keyboard navigation;
- readable contrast and scalable text;
- responsive layouts;
- concise USSD language content;
- screen-reader semantics;
- accessible public-facing ticket and supporter journeys.

## 11. AI and automation policy

Future AI opportunities:
- summarize meetings and draft minutes;
- extract metadata from uploaded contracts and policy documents;
- assist policy mapping and compliance evidence preparation;
- draft communications and sponsor reports;
- explain dashboard trends;
- assist search over authorized documents;
- identify anomalies for human review;
- help generate training plans from approved templates;
- translate content with human review.

Prohibited autonomous decisions:
- approve/reject payments;
- issue final disciplinary findings;
- adjudicate safeguarding reports;
- determine medical fitness;
- make final athlete eligibility or selection decisions;
- make legally binding governance/election decisions;
- make final employment decisions.

AI access must inherit tenant, role, case and document permissions. Sensitive data must not be sent to external AI services without approved processing arrangements and user/tenant controls.

## 12. Operational administration

Platform operator console:
- tenant lifecycle and subscription state;
- plugin/edition version compatibility;
- provisioning status;
- integration health;
- payment/USSD callback health;
- queue failures;
- storage usage;
- backup status;
- security alerts;
- support access approvals;
- incident and maintenance management.

Tenant admin console:
- organization structure and roles;
- enabled sports and plugins;
- membership and user management;
- policies and workflow configuration;
- payment and notification settings;
- imports/exports;
- audit reports;
- data protection settings;
- tenant subscription and usage.

## 13. SaaS acceptance criteria

1. Two tenants cannot access each other's records through UI, API, search, reports, exports, files, queues or callbacks.
2. A user with multiple tenants sees only the selected tenant's scoped workspace.
3. Subscription entitlements do not bypass user authorization.
4. Expired plans do not delete data.
5. Emergency safeguarding intake remains available under defined suspension conditions.
6. Backups are encrypted and restore-tested.
7. Sensitive data is excluded from broad search, logs and notifications.
8. Tenant export is complete, documented and audited.
9. Plugin deactivation does not delete tenant data.
10. Provider outages do not cause duplicate payments or ticket issuance.
