# LASABRO Sport
## Universal Sports Management SaaS — Developer Specification
**Document set:** 0.1 — Architecture and product transformation baseline  
**Date:** 13 December 2026  
**Source baseline:** KSOS Developer Documentation Suite v1.1 Consolidated (July 2026); LASABRO public repository and previously inspected Enterprise repository snapshot  
**Status:** Proposed target architecture; repository compatibility and regulatory integrations require implementation-time verification.

---

## Document purpose

This document set defines the transformation of the Kiyovu Sports Operations System (KSOS) into **LASABRO Sport**, a configurable, multi-tenant, plugin-based sports management edition of the LASABRO platform.

It is written as an implementation brief for multiple developers and coding agents. The documents establish product scope, plugin ownership, integration contracts, configuration rules, security requirements, USSD/mobile-money workflows, SaaS operations, acceptance criteria and delivery sequencing.

### Files in this delivery

| Part | File | Primary purpose |
|---|---|---|
| 00 | README and Delivery Map | How to use the specification; decisions and traceability |
| 01 | Product Vision and Architecture | Product boundaries, tenancy, architecture and core contracts |
| 02 | Enterprise Plugin Reuse Audit | Existing plugin inventory, reuse decisions and upgrade requirements |
| 03 | KSOS Conversion Catalogue | Complete preservation and mapping of KSOS capabilities into Sport plugins |
| 04 | Sports Domain Expansion | Universal team-sport requirements and sport-specific packs |
| 05 | USSD and Payments | Integrated USSD, mobile money, contributions, ticketing and payout scenarios |
| 06 | SaaS, Security and Operations | SaaS tenancy, subscription, security, operations and compliance |
| 07 | Implementation Roadmap and Agent Contracts | Work packages, dependencies, test gates and definition of done |

### Mandatory interpretation labels

- **[KSOS-PRESERVE]** — capability specified in KSOS v1.1; it must remain available.
- **[SPORT-ADD]** — new sports capability added to make the product broadly useful.
- **[LASABRO-REUSE]** — existing LASABRO platform/plugin capability proposed for reuse.
- **[UPGRADE]** — existing plugin or platform component requires changes before Sport can safely consume it.
- **[NEW-PLUGIN]** — new plugin package required.
- **[OPTIONAL]** — tenant may disable it, subject to dependencies and legal/safety constraints.
- **[MANDATORY-CONTROL]** — may be configured in policy detail but cannot be bypassed where the relevant feature is active.
- **[VERIFY]** — source code, provider access, law, or federation rule must be checked before implementation or production activation.

### Important repository-status qualification

The public repository README confirms the LASABRO direction: a Laravel/React modular platform, reusable plugins, startup kit, web core, React kit and editions. The Enterprise plugin list in Part 02 is based on the repository snapshot inspected during the earlier LASABRO work (3 December 2026). The public GitHub landing page does not prove the current branch status of every plugin. Re-run the repository audit against the exact commit selected for the Sport implementation before freezing dependencies.

The KSOS suite itself was found in the user's Library as both PDF and DOCX. The consolidated DOCX extraction exposes 180 pages; an earlier PDF extraction reports 167 pages. Use the actual uploaded source files and their version metadata as the authority when resolving pagination differences. The functional phase structure is consistent.

---

## Product identity

**Product name:** LASABRO Sport  
**Edition identifier:** `sport`  
**Suggested namespace:** `Lasabro\Sport`  
**Suggested Composer packages:** `lasabro/sport-*` for edition-owned packages; reusable plugins retain their canonical `lasabro/<plugin>` names.  
**Product category:** Sports organization and club operations SaaS  
**Primary users:** Clubs, sports associations, academies, multi-sport organizations and other eligible sports entities.

LASABRO Sport is not a federation competition-management replacement by default. It manages the club/organization's internal sporting and business operations and integrates with federation, league, ticketing, payment and other systems where APIs or approved data exchange are available.

## Product principles

1. Preserve every KSOS capability.
2. Generalize Kiyovu-specific rules into tenant-configurable policy templates.
3. Separate organization governance from sporting operations.
4. Build all functional capabilities as LASABRO plugins, except capabilities explicitly provided by the LASABRO host/framework.
5. Reuse Enterprise plugins only after a source-level compatibility audit.
6. Support multiple sports within one organization and multiple teams/programmes within each sport.
7. Support different legal forms, governance organs, approval procedures, membership categories and financial policies.
8. Provide integrated USSD and payment journeys without creating a separate USSD application or edition.
9. Operate as a secure SaaS with strict tenant isolation, subscription entitlements, backups and observability.
10. Keep web/PWA, mobile applications, USSD and external integrations on versioned APIs and contracts.
11. Preserve a complete audit and evidence trail for important decisions and transactions.
12. Never make safety, safeguarding, medical eligibility or payment integrity dependent only on front-end validation.

## Non-goals and boundaries

- Do not hard-code Kiyovu's Constitution, IRR, membership fees, board composition, number of commissions, financial thresholds or role titles as universal rules.
- Do not assume every sport uses football player-registration concepts or football-specific positions.
- Do not assume every tenant is a professional club; support grassroots, amateur, semi-professional, professional, academy and multi-sport organizations.
- Do not claim direct federation integration until a supported API, authorization and data-sharing agreement have been verified.
- Do not store payment card data or mobile-money PINs.
- Do not treat an initiated mobile-money prompt as a completed payment.
- Do not allow a tenant administrator to see another tenant's records by changing an identifier, URL, export filter or background-job payload.

## Source and reference links

- LASABRO repository: https://github.com/dabani/lasabro
- FIFA Guardians safeguarding guidance: https://inside.fifa.com/human-rights/fifa-guardians/guidance
- FIFA safeguarding and child protection: https://legal.fifa.com/human-rights/fifa-guardians
- UEFA Club Licensing and Financial Sustainability Regulations 2026: https://documents.uefa.com/r/UEFA-Club-Licensing-and-Financial-Sustainability-Regulations-2026-Online
- UEFA youth development programme, Article 19: https://documents.uefa.com/r/UEFA-Club-Licensing-and-Financial-Sustainability-Regulations-2026/Article-19-Youth-development-programme-Online
- MTN MoMo Developer portal: https://momodeveloper.mtn.co.rw/
- IntaSend Rwanda API: https://developers.intasend.com/countries/rwanda/
- V-Pay API: https://vonsung.rw/docs/
- PalmKash API: https://dashboard.palmkash.com/docs
- UrubutoPay: https://urubutopay.rw/

These references are discovery inputs, not blanket endorsements or proof of regulatory suitability. Validate provider licensing, commercial terms, country availability, merchant onboarding and API behaviour before choosing production providers.
