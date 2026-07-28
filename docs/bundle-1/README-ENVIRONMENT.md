# Bundle 0 — Environment & Scaffolding

This bundle sets up the development environment and the base application skeleton
on **Windows 11 + Laragon 6**, matching the exact tool versions you specified:

| Tool | Version |
|---|---|
| PHP | 8.3.11 (Zend Engine v4.3.11) |
| Composer | 2.8.12 |
| Node.js | v23.1.0 |
| npm | 11.11.0 |
| MySQL | 8.0.30 |
| Laravel | 11.x |
| React | 18/19 + TypeScript + Vite |
| Mantine | latest v7/v8 |

Follow the steps in order. Every command below is meant to be run from **Laragon's
Terminal** (Laragon > Menu > Terminal), which already has PHP/Composer/Node/MySQL on
PATH — do not use a plain `cmd.exe` unless you've added these to your system PATH
yourself.

---

## Step 1 — Verify your toolchain

```bash
php -v          # should report PHP 8.3.11
composer -V     # should report Composer 2.8.12
node -v         # should report v23.1.0
npm -v          # should report 11.11.0
mysql --version # should report 8.0.30
```

If any of these mismatch, fix the version in Laragon's version switcher
(Laragon > Menu > PHP / Node.js / MySQL) before continuing — the migrations and
package.json in this bundle are pinned to these versions.

---

## Step 2 — Create the project folder

Laragon serves sites from `C:\laragon\www` by default (confirm in
Laragon > Menu > Preferences > Server if you changed it).

```bash
cd C:\laragon\www
mkdir kiyovu-sports-app
cd kiyovu-sports-app
git init
git branch -M main
```

Create the GitHub repository (empty, no README/license — we'll push our own) and
add it as the remote:

```bash
git remote add origin https://github.com/<your-org>/kiyovu-sports-app.git
```

---

## Step 3 — Backend: create the Laravel 11 application

```bash
cd C:\laragon\www\kiyovu-sports-app
composer create-project laravel/laravel backend "11.*"
cd backend
composer require laravel/sanctum spatie/laravel-permission:^6 maatwebsite/excel barryvdh/laravel-dompdf spatie/laravel-medialibrary
```

What each package is for (all free/open-source, MIT/BSD licensed):
- `laravel/sanctum` — token-based auth for the SPA (email-or-phone login sessions/API tokens)
- `spatie/laravel-permission` — role/permission plumbing; we layer our
  `organizational_positions` / `user_positions` design on top of it rather than
  replacing it, so we keep its battle-tested caching and middleware
- `maatwebsite/excel` — Excel export for every module's list screen
- `barryvdh/laravel-dompdf` — PDF generation for the reporting engine
- `spatie/laravel-medialibrary` — file/document attachments used by many forms
  (contracts, certificates, ID scans, etc.)

Configure the database. Open Laragon's MySQL (HeidiSQL, bundled) or run:

```bash
mysql -u root -e "CREATE DATABASE kiyovu_sports CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Copy `backend/.env.example` (provided in this bundle — replaces the default
Laravel one) to `backend/.env` and adjust if your MySQL root password differs
from Laragon's default (empty):

```bash
copy .env.example .env
php artisan key:generate
```

Then copy the migration and model files from this bundle's `backend/` folder
into your project's matching folders (`database/migrations`, `app/Models`,
`app/Services`, `app/Http/Controllers/Auth`, `app/Http/Requests`,
`database/seeders`), and run:

```bash
php artisan migrate
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=OrganizationalPositionSeeder
```

Start the backend:

```bash
php artisan serve
# or simply let Laragon auto-serve it at http://kiyovu-sports-app.test/backend/public
```

For the clean `.test` domain, enable Laragon's Auto Virtual Hosts (on by
default) and browse to **http://backend.kiyovu-sports-app.test/** — Laragon
maps `<folder>.test` to any subfolder automatically.

---

## Step 4 — Frontend: create the Vite + React-TS + Mantine SPA

```bash
cd C:\laragon\www\kiyovu-sports-app
npm create vite@latest frontend -- --template react-ts
cd frontend
```

Replace the generated `package.json` with the one provided in this bundle
(`frontend/package.json`), which pins Mantine and the supporting packages this
project needs (DataTable, RichTextEditor, forms, notifications, charts, dates,
PWA plugin), then install:

```bash
npm install
```

Copy the rest of this bundle's `frontend/src` and `frontend/public` folders
into your project (overwriting the Vite defaults), then run:

```bash
npm run dev
```

The dev server runs at **http://localhost:5173** by default and proxies API
calls to the Laravel backend (see `vite.config.ts` — `server.proxy`, pointed
at `http://backend.kiyovu-sports-app.test` — adjust if your backend URL
differs).

---

## Step 5 — Confirm the two apps talk to each other

1. Backend running (`php artisan serve` or Laragon auto-serve)
2. Frontend running (`npm run dev`)
3. Open http://localhost:5173 — you should see the Kiyovu Sports login screen
   (green/white branding, crest logo) with **Email or Phone** as the single
   login field, per requirement #8.
4. `GET http://backend.kiyovu-sports-app.test/api/health` should return
   `{"status":"ok"}` (health-check route included in this bundle).

---

## Step 6 — Commit and push

```bash
cd C:\laragon\www\kiyovu-sports-app
git add .
git commit -m "Bundle 0: environment scaffolding, branding, core auth/permission schema"
git push -u origin main
```

From here, each further bundle (Bundle 1: Core Platform, Bundle 2: Governance
Core, …) is delivered the same way: copy the bundle's files into the matching
`backend/` or `frontend/` folders, run any new migrations, commit.

---

## Troubleshooting

- **`php artisan migrate` fails with "SQLSTATE[HY000] [2002]"** — MySQL isn't
  running; start it from Laragon's main window (click MySQL to toggle it on).
- **Composer memory errors** — run `set COMPOSER_MEMORY_LIMIT=-1` before the
  composer command, or add it permanently to Windows environment variables.
- **npm install is slow/hangs** — Laragon's bundled Node sometimes needs the
  npm registry set explicitly: `npm config set registry https://registry.npmjs.org/`.
- **Port 5173 already in use** — another Vite instance is running; stop it or
  run `npm run dev -- --port 5174` and update the CORS `allowed_origins` in
  `backend/config/cors.php` to match.

---

## Bundle 1 additions — Core Platform

Bundle 1 adds M01 (Identity & Access CRUD), M39 (System Settings), the
shared reporting engine, and the notification service. After copying
Bundle 1's files into your project:

```bash
cd backend
composer require maatwebsite/excel barryvdh/laravel-dompdf
```
(if you haven't already installed these from the Bundle 0 step)

1. **Register the permission middleware alias.** Open `bootstrap/app.php`
   and add the line shown in `backend/bootstrap-app-middleware-snippet.php`
   inside the `withMiddleware()` callback.
2. **Register the event listener.** Open
   `app/Providers/AppServiceProvider.php` and add the `Event::listen(...)`
   line shown in `backend/app-service-provider-events-snippet.php` inside
   `boot()`.
3. **Merge `config/services-additions.php` into `config/services.php`**
   (add the `brevo` and `africastalking` arrays to the existing return array).
4. Run the new seeders:
   ```bash
   php artisan db:seed --class=NotificationSeeder
   ```
5. Create your first real Super Admin (replace the placeholder you may have
   made in Bundle 0's checklist):
   ```bash
   php artisan tinker
   >>> $role = App\Models\BaseRole::where('code', 'super_admin')->first();
   >>> $status = App\Models\AccountStatus::where('code', 'active')->first();
   >>> App\Models\User::create([
   ...     'first_name' => 'Admin', 'last_name' => 'User',
   ...     'phone' => '+250700000000', 'email' => 'admin@kiyovusports.rw',
   ...     'password' => Hash::make('ChangeMe123!'),
   ...     'base_role_id' => $role->id, 'account_status_id' => $status->id,
   ... ]);
   ```
6. `npm install` again in `frontend/` (new dependencies: `mantine-datatable`,
   i18next packages) then `npm run dev`.
7. Log in and confirm: Users list loads with search/export/print working,
   System Settings → Lookup Tables lets you edit e.g. Districts, System
   Settings → Translations lets you add a `nav.dashboard` key in French.

Brevo/Africa's Talking sending only works once you add real API keys to
`.env` — until then, notifications are logged to `notification_logs` with
a clear error message instead of failing silently, so registration still
works end-to-end in development.
