# Part 03 — KSOS-to-LASABRO Sport Conversion Catalogue

## 1. Conversion rule

Every KSOS requirement must be mapped to:
1. an owning Sport plugin or LASABRO shared capability;
2. one or more business workflows;
3. the tenant configuration that controls applicability;
4. permission and approval rules;
5. notifications and escalation;
6. audit and evidence requirements;
7. dashboards and reports;
8. acceptance tests.

A feature is not considered preserved merely because a menu item exists. Its full business process must remain implementable.

## 2. Phase 1 — Shared workflow and platform framework

| KSOS capability | Target ownership | Conversion requirements |
|---|---|---|
| User identity and login by email/phone | LASABRO host | Reuse canonical auth; support multiple tenant memberships and MFA/OTP policy |
| Multi-role user | Host authorization + SportGovernance | Tenant-scoped roles, terms, multiple concurrent roles and contextual access |
| Workflow definitions and transitions | Host capability or Workflow plugin | Versioned state machines, guard rules, approvers, SLAs, escalations, delegation |
| Case management | Host capability or Case plugin | Evidence, hearings, decisions, appeals, confidentiality and case-team access |
| Generic attachments | Files plugin | Tenant scope, descriptions, scanning, versioning and restricted evidence |
| Notification channels/templates/triggers/log | Notifications host capability | In-app, email, SMS, push, optional WhatsApp provider; delivery status and retries |
| Permission matrix | Host authorization | Stable permission codes, contextual policies, role/permission grants |
| Audit trail | Host audit capability | Immutable state history, sensitive views, exports, payment events and admin actions |
| Lookups and translations | Host localization/settings | Tenant-editable classifications with versioning and language fallback |
| Dashboards | Each domain + SportAnalytics | Widget registry, role-aware data scopes, configurable layouts |
| CRUD/export/report conventions | LASABRO web/API conventions | Search, filtering, pagination, XLSX/PDF/CSV where appropriate, scheduled reports |
| PWA | LASABRO web kit | Installable responsive shell, offline-safe capabilities, push support |

**Correction to the original KSOS design:** KSOS uses polymorphic subject references and some JSON snapshots. LASABRO Sport should retain the audit-snapshot principle but must align operational data and plugin ownership with LASABRO's current database conventions. Avoid unrestricted polymorphic references where referential integrity is important; use declared subject registries or explicit linking tables for critical relationships.

## 3. Phase 2 — Membership and governance

### 3.1 Membership Management
Preserve:
- application and identity/document verification;
- category assignment;
- admission recommendation and authorized decision;
- fee assessment and payment;
- member register and digital membership card;
- rights and obligations;
- renewal, suspension, resignation, expulsion and reinstatement;
- member communications and reporting.

Generalize:
- categories are tenant-defined;
- decision authority and voting eligibility are policy-defined;
- categories may be honorary, founder, active, associate, youth, life, corporate or any tenant-defined classification;
- a supporter or season-ticket holder is not automatically a voting member;
- fee schedules and hardship/waiver rules are configurable.

### 3.2 Honorary Membership
- nominations, supporting evidence and eligibility;
- review and approval by configured authority;
- certificate and recognition record;
- benefits and limitations;
- revocation process with due process;
- no automatic governance rights.

### 3.3 General Assembly / Congress
- member eligibility snapshot at record date;
- agenda and supporting papers;
- notice and invitation;
- attendance and quorum calculation;
- motions, amendments and voting;
- proxy/delegated voting where permitted;
- minutes, resolutions and action tracking;
- publication and controlled archive.

### 3.4 Board and Executive Organs
- configurable organ structure;
- appointments/elections and mandate terms;
- meeting scheduling and attendance;
- agenda, minutes, resolutions and action items;
- conflicts of interest and recusal;
- delegated authority and signing powers;
- succession, vacancy and handover.

### 3.5 Elections
- election calendar and eligibility rules;
- nomination, validation and objections;
- candidate disclosures;
- voter roll snapshot;
- ballot configuration (secret/open, single/multiple choice, ranked, etc. where lawful);
- vote counting, observer record, result certification;
- challenge/appeal;
- tamper-evident audit.
Electronic voting must not be enabled without a jurisdiction-specific legal and security assessment.

### 3.6 Audit, Conflict Resolution, Commissions and Legal Affairs
- annual audit plans, findings, recommendations and follow-up;
- complaints and internal conflict mediation;
- commission/committee terms of reference, work plans and KPIs;
- legal matters, deadlines, counsel engagements and legal document repository;
- confidentiality and conflict checks.

## 4. Phase 3 — Institutional administration

### 4.1 Position and Organization Catalogue
- configurable departments and positions;
- duties, qualifications, reporting lines, KPIs and job descriptions;
- elected/appointed/employed/volunteer/contractor classifications;
- acting assignments and effective dates;
- position vacancies and succession.

### 4.2 HR and Recruitment
- workforce planning, recruitment, screening, interview, selection, offer and onboarding;
- contract and credential management;
- background checks for relevant roles;
- mandatory safeguarding training and clearance for child-facing roles;
- performance reviews, grievances, workplace discipline and offboarding.

### 4.3 Document and Records Management
- classification, retention, legal hold and controlled access;
- versioned policies and constitutions;
- meeting minutes, contracts, official correspondence and archives;
- document approval, signature and publication;
- records transfer/handover.

### 4.4 Signature Authority and Delegation
- authority matrix by transaction and value;
- authorized signatories and validity dates;
- dual authorization and segregation of duties;
- delegation scope, expiry and revocation;
- emergency exception with recorded justification.

### 4.5 Risk and Business Continuity
- risk register, owner, likelihood, impact and mitigation;
- incident response and continuity plans;
- key-person dependency and succession;
- periodic review, escalation and lessons learned.

### 4.6 Governance Calendar
- annual governance calendar;
- automatic event aggregation from other modules;
- statutory, federation, league, budget, audit, election and licensing deadlines;
- approvals, reminders and calendar exports.

## 5. Phase 4 — Finance and administration

Preserve the entire financial scope:
1. financial policy and annual budget cycle;
2. revenue and receipts;
3. expenditure requests and payment authorization;
4. petty cash;
5. procurement and contract management;
6. travel and expense claims;
7. payroll;
8. banking and cash management;
9. bank reconciliation;
10. match-day cash collection;
11. asset acquisition, disposal, handover and inventory;
12. accounting and financial reporting;
13. internal controls, anti-fraud, whistleblowing and audit.

### 5.1 Financial domain ownership

- Billing owns invoices and receivables workflow.
- Payments owns gateway collection/disbursement transaction lifecycle.
- Accounting owns the ledger, journals, period close and financial statements.
- Procurement owns purchase requests, vendor selection and purchase orders.
- Payroll owns payroll calculation and approval; Accounting consumes approved posting batches.
- Assets owns fixed-asset registers and custody; Accounting owns depreciation and ledger postings.
- Ticketing owns ticket inventory/order/validation; Billing/Payments/Accounting receive relevant financial events under defined contracts.

**Do not build a second ledger inside Sport if a suitable LASABRO Accounting plugin exists or is planned.** Integrate with it through an accounting contract. If no Accounting plugin is available at launch, create a narrow, auditable financial adapter and explicitly defer full general-ledger functionality rather than creating an incompatible parallel accounting system.

## 6. Phase 5 — Fees, tickets, supporters and fan clubs

### 6.1 Membership Fees
- configurable compulsory or optional fees;
- fee schedules by category, season, age or membership period;
- waivers, instalments and arrears;
- receipts, reconciliation and reminders;
- governance rights must be derived from membership policy, not payment amount alone.

### 6.2 Season Tickets
- ticket tiers and pricing;
- seat/stand/zone inventory where applicable;
- season validity, benefits and transfer rules;
- renewals, refunds, replacement and lost-ticket handling;
- ticket-holder portal and gate validation.

### 6.3 Supporter Contributions
- one-time and recurring voluntary contributions;
- campaigns and fundraising targets;
- donor privacy and recognition preferences;
- restricted/unrestricted designation;
- receipts, reconciliation and donor reports;
- transparent project allocation where funds are earmarked.

### 6.4 Fan Clubs
- registration and recognition;
- geographic or community chapters;
- leadership and membership;
- annual fees and recurring contributions;
- benefits, codes of conduct and disciplinary process;
- event participation and reporting.

## 7. Phase 6 — Commercial and sporting operations

### 7.1 Corporate Partnerships
- sponsor pipeline and relationship management;
- sponsorship categories/tiers;
- proposals, due diligence and approval;
- agreement and rights inventory;
- logo/brand placement inventory;
- deliverables, activation evidence and performance;
- instalment billing, payment reconciliation and renewal;
- sponsor portal and reports.

### 7.2 Government and Umbrella Relations
- regulator/federation/league/association directory;
- affiliation and membership status;
- official correspondence;
- submissions and statutory deadlines;
- collaboration records, meetings and resolutions;
- controlled evidence repository.

### 7.3 Athlete Registration and Contracts
- athlete profile and identity;
- sport/team/category assignment;
- registration and eligibility;
- contracts, remuneration and bonuses where applicable;
- transfer, loan, release and renewal;
- registration windows and federation documentation;
- anti-doping declarations and education where relevant;
- historical sporting record.

Football-specific transfer rules (including FIFA RSTP and ITC/TMS workflows) belong in the football rules pack and must not be applied to basketball or volleyball.

### 7.4 Academy and Youth Development
- academy programme and age groups;
- parent/guardian relationships and verified consent;
- safeguarding clearance for staff and volunteers;
- medical baseline and restricted health records;
- education and school-attendance monitoring where required;
- training load and welfare assessments;
- progression pathways and development plans;
- scholarship/financial assistance;
- parent communications;
- safe transport and travel.

### 7.5 Match-Day Operations
- fixture preparation and venue inspection;
- security and emergency plans;
- medical coverage;
- staff, volunteer and steward assignments;
- VIP/hospitality guest lists;
- ticketing and access control;
- equipment and match officials;
- incidents and violations;
- post-event debrief and financial reconciliation.

## 8. Phase 7 — Conduct, safeguarding, integrity and discipline

### 8.1 Code of Conduct
- general and role-specific codes;
- acknowledgement and training;
- gifts and hospitality declaration;
- social media/public communication policy;
- discrimination, harassment, bullying and intimidation reporting.

### 8.2 Safeguarding
- policy, named safeguarding lead and responsibilities;
- safe recruitment and vetting;
- consent and guardian records;
- training and awareness;
- risk assessment;
- confidential reporting and response;
- survivor-centred handling;
- referral and escalation;
- case monitoring and review.

### 8.3 Integrity and Anti-Corruption
- match manipulation approaches and suspicious activity;
- bribery, gifts, conflicts and corruption;
- confidential/anonymous reporting where legally supported;
- evidence handling and external authority notification;
- provisional risk controls and disciplinary referral.

### 8.4 Disciplinary Chamber and Appeals
- case intake and jurisdiction;
- prima facie assessment;
- notice and response;
- evidence disclosure and hearing;
- independent decision-makers and conflict checks;
- sanctions and enforcement;
- appeal panel independent of original decision-makers;
- retention and confidentiality.

Safety-critical controls must be enforced server-side and tested against direct API calls, not merely hidden in the UI.

## 9. Phase 8 — Governance lifecycle and consolidation

Preserve:
- governance instrument register;
- policy/constitution/IRR amendment lifecycle;
- provisional decision register and later ratification;
- annual and triennial governance review;
- consolidated permission matrix;
- notification matrix;
- role dashboards;
- complete screen and workflow inventory;
- consolidated reporting catalogue;
- AI integration roadmap.

AI must be introduced only as an assistive layer after deterministic workflows, permissions, audit and data quality are stable. AI must not autonomously adjudicate safeguarding or disciplinary cases, approve payments, determine athlete medical fitness or make final eligibility decisions.

## 10. Traceability register

Every KSOS business rule should be migrated into a traceability record with:
- original KSOS phase and section;
- original rule/workflow/screen/report identifier;
- source instrument and clause (if any);
- generalized Sport requirement;
- target plugin and API;
- tenant configuration key;
- acceptance test ID;
- migration status: `not_started`, `mapped`, `specified`, `implemented`, `verified`, `deferred_with_approval`.

No source requirement may be marked `dropped` without a formal product decision and recorded rationale.
