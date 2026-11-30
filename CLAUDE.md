# Project Guide: Laravel Application (Eloquent & Blade)

This document contains strict rules, guidelines, and commands that Claude MUST follow during development, testing, and automated code reviews.

1. ## System Commands & Workflow

Before finalizing any task, creating a commit, or finishing a review, you must execute verification.

- **Backend & Feature Tests:** `php artisan test` (or `./vendor/bin/pest`)
- **Static Analysis:** `php artisan lounge:check` (if using Larastan) or `./vendor/bin/phpstan analyse`
- **Code Style Formatting:** `composer exec php-cs-fixer fix` or `php artisan pint`
- **Frontend Assets:** `npm run build` (Vite compilation for Blade assets)
- **Cache Clearing:** `php artisan optimize:clear`

CRITICAL: Never commit code that breaks the test suite or fails the code style check. Fix errors autonomously.

## 2. Automated Code Review Checklist

### Laravel & Architecture Guidelines

- **Skinny Controllers, Fat Models:** Controllers must only handle HTTP routing and request validation. Delegate business logic to Service Classes, Action Classes, or Eloquent Models.
- **Form Requests:** Always use dedicated Form Request classes (`php artisan make:request`) for incoming data validation. Do not validate directly inside the controller method.
- **Blade Views:** Keep Blade files purely structural. Do not execute heavy SQL queries or complex logic inside Blade. Use Blade Components (`<x-alert />`) for reusable UI elements.
- **Database Transactions:** Use explicit database transactions (`DB::transaction(...)`) for multi-step write operations to ensure data integrity.
- **Queues & Background Jobs:** Heavy or slow tasks (emails, PDF generation, external API calls) must be dispatched to queues (`implements ShouldQueue`).
- **API Resources:** Use API Resources for JSON responses instead of returning raw models.

### Eloquent ORM Best Practices

- **N+1 Query Prevention:** Always eager-load relationships using `with()` when loading data that will be looped over. (Tip: Ensure `Model::preventLazyLoading()` is enabled in development).
- **Mass Assignment:** Define `$fillable` or `$guarded` properties on every model. Never use unsafe `request()->all()` directly in `create()` without validation.
- **Database Migrations:** Every migration must be reversible (must contain a working `down()` method). Never modify an existing, committed migration file—always create a new one.
- **Return Parameters from Backend:** Use `compact('variable')` instead of `$variable` where appropriate in controllers.

### Security & Privacy Guidelines (GDPR / DSGVO)

- **XSS Protection:** Use `{{ $variable }}` in Blade for automatic escaping. Only use `{!! $variable !!}` when rendering trusted, sanitized HTML, and explicitly justify its use.
- **CSRF:** Ensure every Blade form includes the `@csrf` directive.
- **SQL-Injection:** Ensure that the code is secure against SQL injection by utilizing Eloquent/Query Builder parameter binding.
- **Local Font Hosting (Google Fonts):** Always self-host Google Fonts (download and serve locally via public assets/CSS) to prevent IP transmission to third parties (GDPR compliance).

### Legal Requirements (Impressum & Privacy)

- **Mandatory Legal Pages:** Whenever an application goes live (e.g., on netcup), it must always include a legal notice (**Impressum**) and a privacy policy (**Datenschutzerklärung**).
- **LEGAL Placeholders:** When creating an Impressum and/or Privacy Policy, always prepare distinct `LEGAL` configuration variables or placeholders (e.g., in config or env) for company details, address, contact, and VAT ID.

### Frontend & Component Guidelines (Tailwind, Alpine.js)

- **Alpine.js State:** Keep UI state localized in `x-data` components. Avoid unnecessary global stores.
- **Tailwind CSS:** Use clean utility classes without inline styles. Extract repetitive UI patterns into reusable Blade components.
- **Custom Dialogs:** Always use custom UI dialogs (e.g., custom Alpine.js / Tailwind modal components like a `confirm-dialog`) instead of native browser dialogs (`alert()`, `confirm()`, `prompt()`).

### Testing Requirements

- Every new feature or bug fix must have a corresponding Feature Test (`php artisan make:test WorkTest`).
- Use Laravel's built-in HTTP testing assertions or Pest expectations (e.g., `expect($response)->toBeSuccessful()`).
- Use database transactions (`use RefreshDatabase;` or `use LazilyRefreshDatabase;`) to keep tests isolated.
- Mock external HTTP requests using `Http::fake()`.

## 3. Naming & Style Conventions

- **Laravel Standard:** Models are Singular (User), Tables are Plural (users), Controllers are PascalCase (UserController).
- **Coding Style:** Strictly follow Laravel Pint / PSR-12 coding standards.
- **Responsive Design:** Design usable for Desktop, Laptop, Tablet and Smartphone.
- **Accessibility:** Pay attention to accessibility for every HTML-element (ARIA attributes, semantic tags).
- **Font-Size:** Select a legible font size. Minimum 12px.

### Hosting, Deployment & Automation (Netcup & Apache Specifics)

- **Forbidden Directory Names (`/icon` / `/icons`):** Never name asset directories, route prefixes, or public paths `icon` or `icons`. Netcup (and default Apache setups) uses internal aliases for system icons on `/icons/`, which will override and block public access to project assets. Always use alternative names like `app-icon` or `app-icons`.
- **Public Directory Security:** Keep strict `.htaccess` rules for Apache host environments to prevent directory browsing.
- **Deployment Script (`deploy.sh`):** Deployment must be handled exclusively via a `deploy.sh` script in the project root. Claude-Code is explicitly authorized and expected to execute `deploy.sh` for deployments.

## 4. Git & Commit Guidelines

- **Format:** Conventional Commits (e.g., `feat(blade): design new checkout component`, `fix(eloquent): eager load relationships to fix N+1 issue`).

## 5. General & Helpers

- **Sign-up/Registration:** If there is a sign-up/registration function, ensure that the user also has the option to change his password or forget it.
- **start.bat**: Create a start.bat in projectfolder for starting the app - frontend and backend (Vite + PHP server).
- **stop.bat**: Create a stop.bat in projectfolder for stopping the app - frontend and backend processes.

---

# 6. Zumbalu – Project Guide

Zumbalu is a Laravel 12 PWA (Blade + Alpine.js + Tailwind 4) for personal Zumba workouts played on an external DVD/TV player: DVD cue sheet, smart video & duration coach, stop/pause/resume timer, minute progression and a personal reward bank. All UI copy is German; tone is warm and never punishing (no red for shorter sessions, no "missed days").

Design source of truth: `UI_Mockups/design_handoff_zumbalu/` (README + screenshots + `source/*.dc.html`). Dark theme is default; all colors are CSS tokens in `resources/css/app.css` (`@theme`).

## Setup & Scripts

| Task | Command |
|---|---|
| First setup | `composer install && npm install && cp .env.example .env && php artisan key:generate && php artisan migrate --seed` |
| Start (Windows) | `start.bat` → Laravel on **8222** (or next free port, printed in terminal), Vite, queue listener. PIDs in `storage/app/dev-pids.json` |
| Stop (Windows) | `stop.bat` → kills only those PID trees, removes `public/hot` |
| Deploy (netcup, https://zumbalu.caryssa.at) | `./deploy.sh` (Git Bash). One-time: `./deploy.sh --setup`. Config in `.deploy.env`, details in `DEPLOYMENT.md`. Document root: `zumbalu.caryssa.at/app/public` (symlink to the active release). Never runs `db:seed` in production. |
| Create account (no public sign-up) | `php artisan zumbalu:create-user "Name" mail@example.de` |
| Demo login (seeder) | see `database/seeders/DatabaseSeeder.php` (password overridable via `DEMO_PASSWORD`) |
| Tests / style / static analysis | `php artisan test` · `./vendor/bin/pint` · `./vendor/bin/phpstan analyse` |

## Architecture

- **Models** (`app/Models`): `User`, `DvdVideo` (soft deletes, `withStats()` + `search()` scopes), `WorkoutSession` (timestamp-based timer state), `Reward`, `PointTransaction` (ledger; balance = `SUM(points)`).
- **Enums** (`app/Enums`): `Difficulty` (easy/medium/power → Locker/Mittel/Power, dots + tone), `Mood` (low_energy/balanced/high_energy), `SessionStatus`, `PointType`.
- **Services** (`app/Services`) – all business rules live here and are unit-tested:
  - `WorkoutSuggestionService` – minute progression (+3 high / +2 balanced / ~75 % low energy / ~70 % after ≥7 days pause, min 5, max best+3 and 60) and video ranking (mood fit → not last video → least recently danced). Offset = "Anderen Vorschlag".
  - `WorkoutTimerService` – start/pause/resume/finish/discard. Active and paused seconds are accumulated from timestamps (`resumed_at`, `paused_at`) so reloads or a locked screen never lose time.
  - `RewardCalculatorService` – 5 Pkt./min, +10 Pkt. per minute gained (max 5), Wochenrhythmus +20 (2nd day) / +40 (3rd+), first session +20, nothing under 60 s. Idempotent `award()`.
  - `RewardRedemptionService` – redeem in a DB transaction, throws `InsufficientPointsException`.
  - `ProgressService` – read-only aggregates (7-day bars, week stats, chart, history with deltas, reward goals).
- **HTTP**: thin controllers, one Form Request per input, ownership via policies + `can:` route middleware. Timer pause/resume/mood use JSON (`WorkoutSessionResource`) via axios; everything else is classic forms.
- **Views**: layouts in `resources/views/components/layouts` (app: bottom nav < md, rail md–xl, sidebar ≥ xl). Reusable components: `x-icon`, `x-logo`, `x-badge`, `x-disc`, `x-dialog` (dialog | sheet | drawer, focus trap, Esc/scrim close), `x-dvd-card`, `x-reward-card`, `x-minutes-chart`, `x-stat-tile`, `x-progress-bar`, `x-empty-state`. Create/edit forms are server-rendered drawers on `/…/neu` and `/…/{id}/bearbeiten` routes.
- **Alpine** (`resources/js/app.js`, `timer.js`): `dialog`, `passwordField`, `cooldown`, `stepper`, `moodAfter`, `toasts`, `workoutTimer` (Wake Lock, ring, second yellow lap > 100 %).
- **PWA**: `public/manifest.webmanifest`, `public/sw.js` (network-first pages with `offline.html` fallback, cache-first `/build` + `/app-icons`), icons in `public/app-icons/` (never `icons/`).
- **Legal** (private person, non-commercial): `/impressum`, `/datenschutz` read `config/legal.php` ← `LEGAL_NAME`, optional `LEGAL_ADDRESS`, `LEGAL_ZIP_CITY`, `LEGAL_COUNTRY`, `LEGAL_EMAIL`, `LEGAL_HOSTER` in `.env`. Intentionally no street, phone, company or VAT ID.
- **Queue**: password reset mail implements `ShouldQueue`. Locally `start.bat` runs `queue:listen` (database driver); on netcup `QUEUE_CONNECTION=sync` sends immediately (no worker on webhosting).

## Blade gotchas (learned the hard way)

- Don't use inline `@php($x = …)` in a file that also has `@php … @endphp` blocks – the block regex swallows it. Use `@php $x = …; @endphp`.
- A directive glued to a word (`getanzt@if`) is not compiled – keep a space or punctuation before `@if`.
