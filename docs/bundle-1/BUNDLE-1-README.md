# Bundle 1 — Core Platform

## What's in this bundle

**Shared reporting engine (M40 — used by every future module)**
- `Support/Reporting/ReportableQuery.php` — search/filter/sort/paginate builder
- `Support/Reporting/PeriodResolver.php` — daily/weekly/monthly/quarterly/annual/custom period resolution
- `Exports/GenericCollectionExport.php` — branded Excel export (green header, autosized columns)
- `Services/PdfReportService.php` + `resources/views/reports/generic-table.blade.php` — branded PDF export/print with crest header
- Frontend: `components/reporting/DataTableToolbar.tsx` + `PeriodPicker.tsx` — the reusable search/filter/export/print toolbar every module's list page will use
- `lib/reporting.ts` — `downloadFile()` / `previewPdf()` helpers

**Notification service (requirement #11)**
- `Services/Notifications/NotificationChannelInterface.php`,
  `BrevoEmailChannel.php`, `AfricasTalkingSmsChannel.php`, `NotificationService.php`
- `Events/UserRegistered.php` + `Listeners/SendUserRegisteredNotifications.php`
  — queued, sends a welcome notification to the new user and an alert to
  every Super Admin
- `NotificationSeeder` — default channels, statuses, and English templates
  for `user_registered_welcome` and `admin_new_user_registered`

**M01 — Identity & Access (full CRUD)**
- `Http/Controllers/Admin/UserController.php` — index (list/search/filter/paginate),
  store, show, update, destroy (soft delete), `export` (Excel), `report` (PDF, period-aware)
- `Http/Requests/StoreUserRequest.php` / `UpdateUserRequest.php` — phone
  mandatory/unique, email optional/unique, enforced server-side
- `Http/Resources/UserResource.php`
- `Http/Controllers/Admin/PositionAssignmentController.php` — the dynamic
  position/task toggle from architecture plan §2.2: assign, revoke, renew
- Frontend: `UsersListPage.tsx` (DataTable + toolbar), `UserFormPage.tsx`
  (create/edit), `UserPositionsPage.tsx` (the position-toggle UI)

**M39 — System Settings**
- `Http/Controllers/Admin/LookupTableController.php` — generic CRUD for any
  registered DB-driven dropdown/checkbox table (`config/lookup_tables.php`
  is the registry — add a line, no new controller needed)
- `Http/Controllers/Admin/TranslationController.php` — public
  `GET /api/translations/{lang}` feeding i18next, plus admin CRUD
- Frontend: `LookupTablesPage.tsx` (tabbed generic table editor),
  `TranslationsPage.tsx`, `SettingsLayout.tsx`

**Access control**
- `Http/Middleware/CheckPermission.php` — backs `->middleware('permission:M01.view')`
  style route protection, checked against the user's *effective* permission
  set (base role ∪ active positions ∪ overrides), not a static role list —
  this is what makes §2.2's dynamic toggle actually take effect immediately.
- `RoleSeeder` updated: registers M01 + M39 modules/permissions, grants
  Executive/Personnel base roles read+export on M01 by default.

## Verification checklist

1. Complete the setup steps added to `docs/README-ENVIRONMENT.md` under
   "Bundle 1 additions" (middleware alias, event listener, services config,
   seeders, first real Super Admin).
2. Log in as the Super Admin you created.
3. **Users list**: confirm search, sorting, pagination work; click Export →
   an `.xlsx` downloads with a green header row; click Print → pick
   "Monthly" → a PDF opens in a new tab with the crest header.
4. **Add User**: create a second user with only a phone number (no email) —
   confirm it saves (email truly optional) and that a welcome SMS log
   appears in `notification_logs` (check via `php artisan tinker` →
   `App\Models\NotificationLog::latest()->first()`).
5. **Positions**: open that new user's "Positions" screen, activate e.g.
   "Treasurer" — confirm the end date auto-fills 5 years out (the
   Executive Organ's term length from the Constitution), then revoke it and
   confirm it disappears from their active positions.
6. **System Settings → Lookup Tables**: edit a Districts entry, confirm it
   updates.
7. **System Settings → Translations**: add `nav.dashboard` = "Tableau de
   bord" for French, confirm it's saved (frontend consumption of this via
   `i18next` becomes visible once Bundle 2+ pages start using `t()` calls
   instead of hard-coded English strings — the plumbing is in place now).

## What's next

**Bundle 2 — Governance Core**: Membership Management (M02) through
Electoral Commission (M11) — the first modules built directly on top of
this bundle's reporting engine, notification service, and position-toggle
system, including the membership application form, the Board/Executive/
Audit/CRO meeting & minutes screens, and commission work-plan tracking.
