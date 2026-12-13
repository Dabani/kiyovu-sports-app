# Part 04 — Universal Sports Domain and New Requirements

## 1. Design for collective sports without football bias

The product must support multiple collective sports and should be extensible to individual sports in later packs. Core sports entities must be generic; rule-specific logic belongs in versioned sport packs.

Initial collective-sport coverage:
- Association football / soccer.
- Basketball.
- Volleyball.
- Handball.
- Rugby union / rugby sevens.
- Hockey.
- Netball.
- Futsal.
- Cricket.
- Other team sports through configurable discipline definitions.

Each sport pack defines:
- sport identifier and governing body references;
- participant roles and positions;
- roster and eligibility rules;
- match/event structure;
- scoring model;
- period/half/set/quarter/round structure;
- substitutions and lineup rules;
- official/referee roles;
- equipment and facility requirements;
- disciplinary event types;
- statistical categories;
- competition formats;
- sport-specific registration documents;
- applicable safeguarding and medical controls.

Never hard-code a sport's rules in a shared generic match controller.

## 2. New SportCore entities

Recommended domain model:
- `sports`
- `sport_rule_sets`
- `sport_rule_set_versions`
- `sport_positions`
- `sport_participant_roles`
- `seasons`
- `clubs`
- `teams`
- `team_categories`
- `age_categories`
- `squads`
- `squad_memberships`
- `staff_assignments`
- `registrations`
- `eligibility_assessments`
- `venues`
- `venue_surfaces`
- `equipment_categories`
- `competition_entries`
- `fixtures`
- `events`
- `match_periods`
- `match_official_assignments`
- `match_sheets`
- `match_incidents`
- `results`
- `standings`
- `sport_statistics`
- `disciplinary_events`.

Use explicit relationships and effective dates. An athlete can be registered to a club, assigned to a team, eligible for a competition and temporarily unavailable; these are separate states.

## 3. Competitions and fixtures

[SPORT-ADD] Competition administration must support:
- league, round-robin, knockout, group stage, double elimination, cup, friendly, tournament, invitational and configurable hybrid formats;
- season/competition registration and entry fees;
- divisions, pools, groups and brackets;
- fixture generation and manual adjustment;
- venue, date, kickoff/start time and timezone;
- postponement, cancellation, abandonment and rescheduling;
- roster submission and eligibility checks;
- officials and referee assignment;
- match sheet and event recording;
- scores, results, sanctions and protests;
- standings, tie-breakers and qualification;
- competition calendar and publication;
- competition rules and version history;
- results approval and dispute workflow.

A club may use the module for internal competitions, academy events and friendly fixtures even if it is not the competition organizer.

## 4. Team and athlete management

[SPORT-ADD]
- team creation by sport, age group, gender category where lawfully applicable, competition and season;
- roster planning and squad numbering;
- athlete registration, eligibility, contract status and availability;
- trialists and guest athletes;
- transfers, loans and releases;
- dual registration where permitted by governing rules;
- parental/guardian relationships for minors;
- player passport/history and club service;
- equipment allocation;
- disciplinary and suspension status;
- athlete development plans;
- scholarship and financial support;
- athlete/parent self-service portal.

Sensitive demographic data must not be collected without a defined purpose, lawful basis and retention policy. Gender categories and age verification must be configured to applicable competition and legal requirements.

## 5. Training and performance

[SPORT-ADD]
- annual and seasonal training plans;
- microcycles and weekly plans;
- session objectives and drills;
- attendance and absence reasons;
- training duration and intensity;
- coach notes and athlete feedback;
- workload and wellness self-reporting;
- physical testing and performance assessments;
- skill/tactical development;
- video and media analysis links;
- return-to-training progression after injury;
- coach evaluation and staff development;
- individual development plans.

Do not present consumer wearable metrics or algorithmic load calculations as medical diagnoses. Medical advice remains under qualified professionals.

## 6. Medical and athlete welfare

[SPORT-ADD]
A separate medical domain is recommended because athlete health data is especially sensitive.

Capabilities:
- medical profile and emergency contacts;
- pre-participation assessment;
- medical clearance and expiry;
- injury/illness record;
- treatment and rehabilitation plan;
- return-to-play approval;
- emergency response plan;
- concussion protocol configuration where relevant;
- medication/TUE record where applicable;
- medical staff assignment;
- insurance and accident claims;
- restricted document vault;
- consent and access logging.

Rules:
- coaches see only fitness/availability status and information necessary for safe participation.
- Medical details are restricted to authorized healthcare professionals and legally authorized roles.
- A medical clearance status is not equivalent to sharing the diagnosis.
- Emergency access is logged and reviewed.
- Retention and data subject rights follow applicable law.

## 7. Facilities, equipment and operations

[SPORT-ADD]
- facility/venue directory and ownership/lease status;
- pitch, court, gym, pool or training-ground surfaces;
- booking and allocation;
- maintenance requests and preventive maintenance;
- inspections and safety certificates;
- equipment inventory and issue/return;
- asset depreciation integration;
- utilities and operating costs;
- accessibility and spectator capacity;
- emergency exits and event safety plans;
- venue hire and revenue;
- facility project and capital investment tracking.

## 8. Sport-specific pack examples

| Sport | Sport pack requirements |
|---|---|
| Football | 11-a-side and variants, positions, halves, extra time, penalties, cards, substitutions, transfer windows, player registration, match officials, offside-related event notation, league/cup formats |
| Basketball | quarters, shot values, team fouls, player fouls, timeouts, substitutions, possession, shot clock, box score, overtime |
| Volleyball | sets, points, rotations, libero, substitutions, service order, rally scoring, technical timeouts and match sheet |
| Handball | halves, goals, suspensions, exclusions, goalkeeper and court-player roles, substitutions, fast-break and penalty statistics |
| Rugby | union/sevens variants, halves, tries, conversions, penalties, cards, substitutions, position/role structures and match officials |
| Hockey | quarters/periods, cards, penalty corners/shootouts, substitutions and player positions |
| Netball | quarters, positions, substitutions, centre passes, scoring and player restrictions |
| Futsal | halves, accumulated fouls, timeouts, rolling substitutions, goalkeeper rules and disciplinary events |
| Cricket | innings, overs, wickets, batting/bowling/fielding statistics, match formats and scorecards |

Sport rule packs must be versioned and must state the governing source and effective date. The product should not claim to certify rule compliance unless the rule set and licensing authority have been formally validated.

## 9. Club licensing and organizational maturity

[SPORT-ADD] Provide a configurable Club Licensing & Readiness module:
- legal and governance criteria;
- sporting criteria;
- youth development programme;
- personnel and administrative criteria;
- infrastructure and safety;
- financial sustainability and audited statements;
- social/environmental sustainability;
- equality and inclusion;
- anti-racism and safeguarding;
- document evidence, owner, deadline and remediation;
- self-assessment and reviewer workflow;
- readiness score with transparent criterion-level evidence.

UEFA's 2026 club licensing framework illustrates that licensing extends beyond sporting results into governance, legal, finance, infrastructure, personnel, social/environmental sustainability and youth development. It should be a configurable reference profile, not a universal rule for all jurisdictions. See https://documents.uefa.com/r/UEFA-Club-Licensing-and-Financial-Sustainability-Regulations-2026-Online and https://www.uefa.com/running-competitions/integrity/club-licensing/.

## 10. Social impact, inclusion and community

[SPORT-ADD]
- girls' and women's sport programmes;
- disability inclusion and accessible facilities;
- anti-racism and anti-discrimination initiatives;
- community outreach and school partnerships;
- volunteer programmes;
- environmental sustainability;
- athlete education and dual-career support;
- mental wellbeing signposting and safe referral (not diagnosis);
- community impact indicators;
- grants, donor restrictions and outcomes.

## 11. Media, communications and digital presence

[SPORT-ADD]
- club news and announcements;
- media accreditation;
- press releases and media contacts;
- team/athlete public profiles with consent controls;
- match centre and live event updates;
- photo/video asset library and rights/consent;
- social media publishing integrations (optional);
- brand and sponsor asset approvals;
- website widgets and public API;
- crisis communication templates.

## 12. Data, statistics and analytics

[SPORT-ADD]
- sporting performance dashboards;
- team and athlete statistics;
- competition standings;
- attendance and supporter engagement;
- membership retention;
- academy progression;
- financial sustainability;
- sponsorship delivery and renewal;
- facility utilization;
- safeguarding training and policy implementation metrics;
- licensing readiness;
- strategic-plan KPI tracking.

Every KPI must document its formula, source, refresh cadence, data quality, owner and permission scope. Avoid opaque composite scores that cannot be explained.

## 13. External standards and product discovery sources

### Safeguarding
FIFA Guardians guidance emphasizes assessment of the existing environment, an approved policy, named leadership, implementation procedures, education, monitoring and improvement. The product should operationalize those pillars through policy, risk, recruitment, reporting, response and monitoring workflows:
https://inside.fifa.com/human-rights/fifa-guardians/guidance

FIFA's safeguarding framework highlights prevention, response, competition safeguarding, monitoring/evaluation/learning and governance/accountability:
https://legal.fifa.com/human-rights/fifa-guardians

CAF safeguarding materials provide Africa-relevant operational guidance, including safe recruitment, training, risk mitigation, dressing rooms, social media, images, transport and overnight stays:
https://www.cafonline.com/media/0wmloxtk/caf-safeguarding-toolkit.pdf

### Youth development
UEFA 2026 Article 19 includes objectives, youth-sector organization, personnel qualifications, infrastructure, financial resources, age-appropriate football education, integrity/anti-doping education, medical support, review and programme duration. It also addresses continued school education:
https://documents.uefa.com/r/UEFA-Club-Licensing-and-Financial-Sustainability-Regulations-2026/Article-19-Youth-development-programme-Online

### Product implications
These references support adding:
- policy and risk registers;
- safeguarding officer role;
- safe recruitment and training evidence;
- youth development programme management;
- medical and school engagement records;
- facilities and infrastructure evidence;
- licensing and continuous monitoring.

The sources are football-specific where stated. LASABRO Sport should implement general controls and optional sport/jurisdiction profiles, not represent UEFA/FIFA rules as binding on basketball or other sports.
