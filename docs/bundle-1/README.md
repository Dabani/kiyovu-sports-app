# Kiyovu Sports Operations Application

## Delivery status

- ✅ **Bundle 0 — Environment & Scaffolding** (see `docs/README-ENVIRONMENT.md`)
- ✅ **Bundle 1 — Core Platform** (see `docs/BUNDLE-1-README.md`) — Identity &
  Access CRUD, System Settings, shared reporting engine, notifications
- ⏳ **Bundle 2 — Governance Core** — next up

Start with `docs/README-ENVIRONMENT.md` for setup, then `docs/BUNDLE-1-README.md`
for what's new in this delivery and its verification checklist.

---

## Bundle 0 detail — what it contains

**Backend (`backend/`)**
- `.env.example` — pinned to your MySQL/Laragon setup, Brevo + Africa's Talking placeholders
- Migrations:
  - `create_core_lookup_tables` — base_roles, genders, account_statuses, languages, districts
  - `create_users_table` — phone mandatory/unique, email optional/unique
  - `create_permissions_tables` — modules, permissions, base_role_permissions
  - `create_positions_tables` — organizational_unit_types, organizational_units,
    organizational_positions, organizational_position_permissions,
    position_assignment_statuses, **user_positions** (the dynamic toggle),
    **user_permission_overrides** (the per-user escape hatch)
  - `create_translations_and_notifications_tables` — translations, notification
    channels/templates/statuses/logs
- Models: `User`, `BaseRole`, `AccountStatus`, `Gender`, `District`, `Language`,
  `Module`, `Permission`, `OrganizationalUnitType`, `OrganizationalUnit`,
  `OrganizationalPosition`, `PositionAssignmentStatus`, `UserPosition`,
  `UserPermissionOverride`
- `Services/PermissionService.php` — computes each user's effective permission
  set (base role ∪ active positions ∪ overrides)
- `Http/Controllers/Auth/LoginController.php` + `Http/Requests/LoginRequest.php`
  — phone-or-email login issuing a Sanctum token scoped to the user's
  effective permissions
- `routes/api.php` — `/api/health`, `/api/auth/login`, `/api/auth/logout`, `/api/auth/me`
- `config/cors.php` — allows the Vite dev server origin
- Seeders: `RoleSeeder` (languages, account statuses, base roles, M01
  permissions), `OrganizationalPositionSeeder` (every organ, commission, HQ
  department, and named position from the Constitution/Internal Rules, with
  correct term lengths)

**Frontend (`frontend/`)**
- `package.json` pinned to Mantine 7.15, React 18, Vite 6, TypeScript 5.7,
  `mantine-datatable`, `@mantine/tiptap`, ApexCharts, i18next, PWA plugin
- `theme.ts` — Kiyovu green (`#006400`) as the Mantine primary color, Lato as
  the brand font
- `vite.config.ts` — API proxy to the Laravel backend + PWA manifest wired to
  the crest icons
- Layout shell: `AppShellLayout.tsx`, `Header.tsx` (branding + user menu),
  `Sidebar.tsx` (permission-aware navigation, grouped by module domain)
- `LoginPage.tsx` — single "phone or email" identifier field, per requirement #8
- `AuthContext.tsx` — login/logout, stores the effective permission list,
  exposes a `can(permissionCode)` helper used to hide/show nav items and
  (in later bundles) action buttons
- `DashboardPage.tsx` — placeholder; real widgets ship in Bundle 8
- `public/` — `favicon.ico`, `favicon.png`, `crest-192.png`, `crest-512.png`
  generated from your uploaded crest, original colors/transparency preserved

**Docs (`docs/`)**
- `README-ENVIRONMENT.md` — step-by-step setup for Windows 11 + Laragon 6 +
  your exact PHP/Composer/Node/MySQL versions
- `BRANDING.md` — color/font/logo usage rules
- `GITHUB-SETUP.md` — repo layout, branching, commit convention

## Verification checklist

1. `php artisan migrate` runs clean (5 migrations, 0 errors)
2. `php artisan db:seed --class=RoleSeeder` then
   `php artisan db:seed --class=OrganizationalPositionSeeder` run clean
3. `php artisan tinker` → `App\Models\OrganizationalPosition::count()` returns
   **≈ 40** (5 Executive + 1 Board + 1 Audit + 1 CRO + 1 Electoral + 2 Legal +
   1 HR Committee + 3 Honorary College + 12 Commission positions across 6
   pillars + 15 HQ positions)
4. `GET /api/health` → `{"status":"ok"}`
5. Create one Super Admin manually (tinker or a raw SQL insert — a proper
   registration/admin-creation screen ships in Bundle 1) and confirm
   `POST /api/auth/login` with `{"identifier": "<phone>", "password": "..."}`
   returns a token and a `permissions` array
6. `npm run dev` → login screen renders with crest, green branding, Lato font
7. Logging in redirects to `/dashboard` and shows the sidebar filtered to
   only the nav items the seeded permissions allow

## What's next (as of Bundle 0)

**Bundle 1 — Core Platform** (now delivered — see `docs/BUNDLE-1-README.md`):
user registration/management screens (CRUD for
M01), System Settings (M39) for editing lookup tables and translations from
the UI, the shared Reporting Engine (M40: list/search/filter/paginate/export
to Excel/print to PDF, with daily/weekly/monthly/quarterly/annual/custom
period reports) as a reusable package every later module plugs into, and the
notification service (Brevo + Africa's Talking) wired to real events.
