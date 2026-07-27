# GitHub Setup & Branching Strategy

## Repository layout

Monorepo with two top-level apps, matching Step 2–4 of `README-ENVIRONMENT.md`:

```
kiyovu-sports-app/
├── backend/     (Laravel 11 API)
├── frontend/    (React-TS + Vite + Mantine SPA)
└── docs/        (architecture plan, this bundle's docs, per-module READMEs)
```

## Branching

- `main` — always deployable; protected, requires PR review.
- `develop` — integration branch; each bundle is merged here first.
- `bundle/0X-<name>` — one branch per delivery bundle (e.g.
  `bundle/02-governance-core`), merged into `develop` via PR once the
  bundle's own `README.md` checklist passes locally.
- `hotfix/*` — urgent fixes branched from `main`.

## Suggested `.gitignore` (create at repo root)

```
/backend/vendor
/backend/.env
/backend/storage/*.key
/backend/storage/framework/cache/*
/backend/storage/framework/sessions/*
/backend/storage/framework/views/*
/backend/storage/logs/*
/backend/bootstrap/cache/*.php

/frontend/node_modules
/frontend/dist
/frontend/.vite

.DS_Store
Thumbs.db
```

## Commit convention

Conventional Commits, scoped by module code where relevant, e.g.:

```
feat(M02): add membership application form
fix(M16): correct budget variance calculation
docs(bundle-0): add environment setup guide
```

## Suggested GitHub Actions (added starting Bundle 1)

- `backend-tests.yml` — PHPUnit/Pest on push to `develop`/`main`
- `frontend-build.yml` — `npm run build` + `tsc` type-check on push
- Both are optional for a small internal team but recommended once Bundle 2
  onward introduces real business logic worth protecting with CI.
