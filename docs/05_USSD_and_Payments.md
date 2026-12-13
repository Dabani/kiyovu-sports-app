# Part 05 — Integrated USSD, Mobile Money and Payment Architecture

## 1. Product decision

USSD is an integrated LASABRO Sport plugin/utility, not a standalone application, independent product or separate edition.

Recommended plugin: `Lasabro.USSD`  
Payment orchestration plugin: `Lasabro.Payments`  
Optional fan interaction layer: `Lasabro.FanEngagement`  
Owning business plugins: Membership, Ticketing, Sponsorship, Donations/Campaigns, Academy, Events and Billing.

USSD sessions are simply another channel for authorized business operations. They must call the same application services and domain APIs as web/PWA clients. They must not contain a second implementation of membership, ticketing or finance rules.

## 2. Why USSD matters

USSD can serve users with feature phones, limited data access or low-connectivity environments. It is particularly useful for:
- voluntary contributions to clubs;
- membership fee payment;
- season ticket purchase or renewal;
- match tickets and event registration;
- fan club dues;
- campaign fundraising;
- academy or programme fees;
- donation acknowledgements;
- balance and payment-status inquiry;
- limited member/supporter self-service.

USSD is not itself a payment rail. It is a session and interaction channel. The actual money movement must be processed by a licensed/approved mobile-money operator, payment service provider or bank integration.

## 3. Core architecture

```text
Feature Phone
    │
    ▼
Mobile Network / USSD Gateway
    │  inbound session request
    ▼
LASABRO USSD Adapter
    │
    ├── Session / menu state manager
    ├── Phone-number normalization and verification
    ├── Language selection
    ├── Rate limiting / abuse controls
    └── Auth / consent / PIN policy (never collect wallet PIN)
            │
            ▼
      LASABRO Application Services
        ├── Membership
        ├── Fan Engagement
        ├── Ticketing
        ├── Campaigns / Donations
        ├── Events
        ├── Billing
        └── Payments
                │
                ▼
        Payment Provider Adapter
          ├── MTN MoMo
          ├── Airtel Money
          ├── Licensed PSP / aggregator
          └── Future country providers
                │
                ▼
        Webhook / Status Reconciliation
                │
                ▼
        Receipt + Domain Event + Audit
```

## 4. USSD session model

Required concepts:
- `ussd_sessions`
- `ussd_session_events`
- `ussd_menu_definitions`
- `ussd_menu_versions`
- `ussd_menu_options`
- `ussd_language_options`
- `ussd_session_contexts`
- `ussd_phone_verifications`
- `ussd_consent_records`
- `ussd_gateway_configs`
- `ussd_gateway_callbacks`
- `ussd_error_logs`
- `ussd_rate_limit_events`.

Each gateway has its own adapter contract. Session payloads and response formats vary by aggregator; do not couple domain workflows to one gateway's raw request format.

### Session state
- session identifier;
- provider/gateway;
- phone/MSISDN;
- normalized country code;
- tenant/service short code or routing context;
- menu version;
- language;
- current state;
- expiry time;
- interaction counter;
- consent context;
- linked business transaction reference (if any).

USSD is stateless at the gateway boundary in many implementations. Persist enough state server-side to resume or safely terminate a session. Enforce expiry and replay protection.

## 5. Initial menu design

Illustrative menu; each tenant may enable/disable options and localize text.

```text
Welcome to [Club Name]
1. Support our club
2. Membership
3. Season tickets
4. Match tickets
5. Fan clubs
6. Academy / programmes
7. My payments
8. Language
0. Exit
```

The menu is illustrative, not a universal fixed menu. USSD screens have strict character and timeout limits. Keep each step concise and avoid long data entry.

## 6. Required USSD use cases

### 6.1 Voluntary contribution
1. User dials the club's USSD code.
2. Selects Support our club.
3. Selects a campaign or general contribution.
4. Selects amount or enters an allowed amount.
5. Confirms club/campaign, amount and currency.
6. LASABRO creates a pending payment intent with unique reference.
7. Provider initiates a wallet approval prompt or customer-initiated payment flow.
8. User approves on the mobile-money provider's own secure interface.
9. Provider sends final callback or LASABRO reconciles status through a status API.
10. Successful payment creates a receipt and supporter contribution record.
11. Failed, expired or cancelled payment remains visible with its correct final status.

### 6.2 Membership fees
- identify member using verified phone plus a second safe identifier or OTP;
- show amount due and period;
- allow full/instalment payment only if policy allows;
- create payment intent;
- confirm via provider;
- update receivable and membership payment status;
- never change voting rights until the configured admission/eligibility rules are satisfied.

### 6.3 Season-ticket purchase/renewal
- choose season and tier;
- check availability/eligibility;
- show price and terms;
- initiate payment;
- on confirmed payment issue ticket entitlement and send ticket reference;
- deliver QR code through app/SMS link where supported; USSD itself may provide a short reference;
- prevent duplicate issuance on repeated callbacks.

### 6.4 Match ticket purchase
- select fixture;
- choose ticket category/zone;
- verify remaining inventory;
- reserve inventory for a short configured window;
- confirm amount and terms;
- initiate payment;
- issue ticket only on final successful payment;
- release reservation on failure/expiry;
- provide cancellation/refund workflow under policy.

### 6.5 Fan club dues
- select fan club;
- authenticate/verify member;
- show outstanding dues;
- initiate payment;
- update fan club ledger/receivable;
- send confirmation and notify the fan club treasurer if configured.

### 6.6 Campaign fundraising
- list active campaigns;
- display campaign purpose and target in short form;
- accept one-off donation;
- optionally record donor as anonymous;
- support restricted/unrestricted designation;
- issue receipt and campaign progress update;
- prevent public exposure of donor identity without consent.

### 6.7 Academy/programme fees
- guardian verifies identity;
- select registered child/programme;
- show due amount and period;
- initiate payment;
- update billing record;
- never disclose sensitive child or medical information in USSD.

### 6.8 Event registration
- select event;
- check capacity;
- register participant;
- collect fee if applicable;
- send reference;
- support cancellation and waitlist notification.

### 6.9 Payment inquiry
- verify user;
- list limited recent payment references;
- show pending/successful/failed/refunded;
- provide support contact for disputed transactions;
- never reveal another person's payment history.

### 6.10 Refund and reversal status
- user may request assistance, but USSD should not execute high-risk refunds without authorization;
- show status of a refund already initiated through an approved workflow;
- wallet-provider reversals are distinct from club refunds and must be reconciled separately.

### 6.11 Ticket validation fallback
A short code/reference lookup may help where QR scanning or connectivity fails. It must not replace secure gate validation or permit unlimited guessing. Gate staff need a separate authorized workflow.

### 6.12 Sponsor and partner payments
A sponsor may use a payment reference to settle a scheduled instalment or invoice. High-value payments should generally use bank transfer or approved business channels; USSD is not the preferred interface for complex contract acceptance.

## 7. Payment provider adapter

Canonical internal interface:
- `createCollection(PaymentRequest): PaymentIntent`
- `getCollectionStatus(reference): PaymentStatus`
- `createDisbursement(PayoutRequest): PayoutIntent`
- `getDisbursementStatus(reference): PayoutStatus`
- `requestRefund(RefundRequest): RefundIntent` (only where provider supports it)
- `verifyWebhook(headers, body): VerifiedEvent`
- `normalizeProviderStatus(providerPayload): CanonicalStatus`.

Canonical payment states:
`created`, `pending_customer_action`, `processing`, `succeeded`, `failed`, `cancelled`, `expired`, `reversed`, `partially_refunded`, `refunded`, `unknown_reconciliation_required`.

Do not map provider `ACCEPTED`, `PENDING` or HTTP 202 to `succeeded`.

### Required payment data
- tenant and club;
- payer identity reference (nullable for anonymous donor);
- business purpose and source plugin;
- source record ID/reference;
- amount and currency;
- provider and merchant account;
- internal unique reference;
- provider transaction ID;
- status and status timestamps;
- fees and net settlement where available;
- callback verification details;
- reconciliation batch;
- refund/reversal links;
- audit metadata.

### Security
- never request/store a mobile wallet PIN;
- use HTTPS and signed/authenticated callbacks;
- verify webhook signatures and timestamps;
- use idempotency keys and unique provider transaction constraints;
- rate-limit initiation and inquiry;
- prevent amount/recipient tampering;
- do not trust a client-supplied payment status;
- reconcile callbacks with provider status where needed;
- maintain exception queue for missing, duplicated or contradictory callbacks;
- segregate merchant credentials by tenant/provider account;
- encrypt secrets and rotate credentials;
- record consent and privacy notices.

## 8. Rwanda payment provider discovery

Potential integrations discovered for evaluation:
- **MTN MoMo Open API:** request-to-pay, transaction status and callback flows. Official developer portal: https://momodeveloper.mtn.co.rw/
- **IntaSend Rwanda:** published support for RWF collections through MTN MoMo and Airtel Money; documents a pending/processing lifecycle with webhook/status confirmation: https://developers.intasend.com/countries/rwanda/
- **V-Pay:** publishes MTN MoMo API documentation, asynchronous callbacks and USSD-related integration modes: https://vonsung.rw/docs/
- **PalmKash:** documents Rwanda MTN MoMo and Airtel Money collections/disbursements through an asynchronous API: https://dashboard.palmkash.com/docs
- **UrubutoPay:** advertises MTN, Airtel and USSD collection options, with merchant payment links and recurring payments: https://urubutopay.rw/

These are candidates for technical and commercial due diligence, not approved providers. Verify current BNR licensing/authorization, legal contracting entity, settlement account, safeguarding of funds, transaction fees, reversals, webhook retry policy, data processing, uptime, sandbox quality and production support. Direct MTN integration may require a merchant/partner onboarding agreement.

## 9. Payment and USSD operational workflows

### Reconciliation
- daily provider transaction import/API reconciliation;
- compare initiated, final, settled and bank-received amounts;
- identify fee deductions and settlement delays;
- handle orphan provider transactions;
- detect duplicate references;
- create reconciliation exceptions and assign reviewers;
- close batch only after authorized sign-off.

### Disbursement scenarios
- approved player/staff expense reimbursement;
- coach/official allowance;
- match-day staff and vendor payments;
- prize or scholarship payment;
- supplier payment;
- approved refund;
- grant/partner disbursement.

Disbursements require stronger authorization, beneficiary verification, sanctions/fraud checks where applicable, maker-checker controls and provider limits. They must not be exposed as a generic USSD menu option for ordinary users.

### Offline and failure scenarios
- user abandons session;
- USSD timeout after payment intent created;
- duplicate user submission;
- provider accepts request but callback is delayed;
- callback is sent twice;
- callback signature invalid;
- payment status remains unknown;
- customer approves but merchant settlement delayed;
- provider reverses transaction;
- phone number is recycled or belongs to another person;
- provider outage or network downtime;
- tenant merchant account suspended;
- campaign/ticket inventory closes while payment is pending.

Every scenario must have a deterministic state transition and reconciliation procedure.

## 10. USSD analytics and reports
- sessions initiated/completed/abandoned;
- menu conversion by step;
- payment initiation and success rate;
- time to completion;
- failure reason and provider;
- amounts by purpose/campaign/club;
- refunds/reversals;
- reconciliation exceptions;
- language and network distribution (only where lawful and useful);
- suspected abuse and rate-limit triggers.

Do not use USSD session analytics to infer sensitive personal characteristics.

## 11. USSD acceptance criteria
1. A USSD contribution can be initiated and reconciled end-to-end in sandbox.
2. A pending provider response never creates a paid receipt.
3. Duplicate callbacks cannot duplicate membership credit, ticket issue or donation receipt.
4. A failed or expired payment releases reserved ticket inventory.
5. A user cannot retrieve another person's payment history.
6. USSD sessions expire and cannot be replayed to change a payment amount.
7. Menu text is tenant-configurable and multilingual.
8. Gateway downtime does not corrupt domain records.
9. Provider secrets never appear in logs or tenant-facing screens.
10. Every transaction is traceable from USSD session to payment intent, provider transaction, receipt and accounting/reconciliation reference.
