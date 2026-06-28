# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Common Commands

```bash
# Development
php artisan serve
npm run dev

# Database
php artisan migrate
php artisan migrate:fresh --seed          # full reset with all data
php artisan db:seed --class="Database\Seeders\ERP\ERPDatabaseSeeder"

# Testing
php artisan test
php artisan test --filter=TestClassName   # single test class

# Code style
./vendor/bin/pint                         # Laravel Pint (PSR-12)

# Useful during development
php artisan telescope                     # Telescope is local-only
php artisan route:list --path=api
```

## Architecture Overview

This is a **Laravel 12 API-first** project. The main app is a travel/tourism platform with a separate ERP module added for practice.

### Request Lifecycle

```
routes/api.php → FormRequest (validation) → Controller → Service → Model → Resource (response)
```

All API controllers extend `App\Http\Controllers\API\BaseController`, which provides three response helpers used everywhere:
- `successResponse($data, $message, $statusCode)`
- `errorResponse($message, $statusCode)`
- `validationErrorResponse($errors, $message, $statusCode)`

Never return raw `response()->json()` — always use these helpers.

### Authentication

Two separate auth systems:

| Guard | Driver | Model | Used by |
|-------|--------|-------|---------|
| `api` | JWT (`php-open-source-saver/jwt-auth`) | `User` | Mobile API |
| `admin` | session | `Admin` | Filament panel |

The `User` model implements `JWTSubject`. OTP verification (via `ichtrojan/laravel-otp`) is required after registration. Social login is handled via `SocialAuthController` with `provider` as a route parameter.

Middleware on protected routes: `auth:api`

### Service Layer Pattern

Business logic lives in `app/Services/`. Controllers are thin — they receive a validated request, call a service method, and return a response. Services receive `auth()->user()` as a parameter (not resolved inside the service directly).

### Models

- `User` — implements `JWTSubject` + `HasMedia` (Spatie). Avatar stored via `registerMediaCollections()` as single-file collection.
- `Admin` — Filament admin panel user.
- `TouristGuide`, `GuideApp`, `Device`, `Language` — travel domain models.
- `App\Models\ERP\*` — 31 ERP practice models (see below).

### ERP Module (`app/Models/ERP/`)

A standalone practice module with 31 tables. All models use namespace `App\Models\ERP`. Key tables:

```
branches → departments (self-join parent_id) → positions → employees
employees → employee_profiles (1:1), employee_contracts, payroll_items, attendance_records,
            leave_requests, performance_reviews, training_enrollments, asset_assignments,
            warnings, rewards, advances
```

Seeded with ~200 employees, ~32K attendance records, 12 months of payroll, Arabic data throughout. To reset: `php artisan migrate:fresh --seed`.

The `Employee` model has a `full_name` accessor and relationships to every dependent table.

### API Routes Structure (`routes/api.php`)

| Prefix | Auth | Description |
|--------|------|-------------|
| `auth/*` | mixed | Register, login, OTP, social login, profile |
| `lookups/*` | none | Languages, countries, Saudi areas |
| `guide-apps/*` | `auth:api` | Tourist guide applications |
| `payment/*` | mixed | PayTabs payment creation + callbacks |

### Key Packages

- **Filament 4** — admin panel at `/admin`. Admin models must use `HasFilamentUser` or equivalent.
- **Spatie MediaLibrary 11** — file uploads. Use `registerMediaCollections()` on models, not direct storage calls.
- **PayTabs** — configured in `config/paytabs.php`. Payment flow: create → callback → return.
- **Laravel Telescope** — enabled in local env only (`config/telescope.php`).
- **laravel-ide-helper** — run `php artisan ide-helper:generate` after adding new facades.

### Database

MySQL (local via Laragon). Database name: `Travel-360`. The ERP tables are plain (no prefix) and share the same connection as the travel app tables.
