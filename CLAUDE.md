# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

AroundUz is a Laravel 12 travel platform connecting tourists with local guides and travel agencies in Uzbekistan. It features role-based access (admin, guide, agency, tourist), multi-step profile completion, an approval workflow for guides/agencies, and separate frontend/backend interfaces.

## Development Commands

```bash
# Start full dev environment (server + queue + logs + Vite)
composer run dev

# Run tests (clears config cache first)
composer run test

# Build frontend assets
npm run build

# Database
php artisan migrate
php artisan db:seed

# Lint/format PHP
vendor/bin/pint
```

## Architecture

### Controller Namespaces

- `App\Http\Controllers\FrontEnd\*` — Public-facing pages (guides, agencies, blogs, destinations, search)
- `App\Http\Controllers\Backend\*` — Admin dashboard and management (`AdminController`, `DashboardController`)
- `App\Http\Controllers\Auth\*` — Registration, login, profile completion, Firebase phone verification

### View Directory Structure

Views are split into `frontend/`, `backend/`, and `auth/` directories. This is critical for correct `view()` and `@include` paths:

```
resources/views/
├── frontend/
│   ├── layouts/master_frontend.blade.php    # Frontend layout
│   ├── pages/{feature}/                     # Full pages (home, blogs, destinations, local-guide, agency-details)
│   └── sections/                            # Reusable cards and components (guide-card, agency-card, blog-card, etc.)
├── backend/
│   ├── layouts/master_backend.blade.php     # Backend layout with sidebar
│   ├── admin/                               # Admin management pages
│   └── dashboard/                           # Role-specific dashboards
└── auth/                                    # Login, register, profile completion, verification
```

**View path conventions:**

- Frontend pages: `frontend.pages.blogs.index`, `frontend.pages.local-guide.list`
- Frontend reusable cards: `frontend.sections.guide-card`, `frontend.sections.agency-card`
- Backend admin: `backend.admin.users.index`, `backend.admin.verifications.guides`
- Backend dashboards: `backend.dashboard.admin`, `backend.dashboard.guide`
- Auth views: `auth.login`, `auth.register`, `auth.complete-profile`

### Route Organization (routes/web.php)

- **Public routes** — No auth required: `/`, `/guides`, `/agencies`, `/blogs`, `/destinations`, `/search`
- **Auth-only routes** — Profile completion (`/profile/complete`, `/profile/upload`), AJAX APIs
- **Backend routes** — Require `auth + verified + status.active`: `/dashboard`
- **Role-specific routes** — Additional `role:admin|guide|agency|tourist` middleware, prefixed `/admin/*`, `/guide/*`, `/agency/*`, `/tourist/*`

### Middleware Aliases (bootstrap/app.php)

- `role` — Spatie `RoleMiddleware` (checks `$user->role` field)
- `status.active` — `CheckUserStatus` (ensures user account is active)
- `check.profile` — `CheckProfileCompletion`
- `check.approval` — `CheckApprovalStatus`

### Role System

Uses Spatie Laravel Permission but also checks `$user->role` field directly. Four roles: `admin`, `guide`, `agency`, `tourist`. Role middleware uses `in_array(Auth::user()->role, $roles)`.

### Key Models & Relationships

- `User` hasOne `Guide`, hasOne `Agency`
- `Guide`/`Agency` belongsToMany `Language`, `Specialization`
- `Agency` hasMany `TeamMember`, `TourPackage`
- `Review` is polymorphic (reviewable: Guide or Agency)
- `BlogPost` hasMany `BlogComment`, belongsTo `BlogCategory`, belongsToMany `BlogTag`

### Profile Completion Flow

Multi-step process tracked by `User.profile_completion_status`:

1. Registration → `incomplete`
2. Basic info + professional details → `profile_filled`
3. Photo upload (avatar, cover, gallery) → `photos_uploaded` / `pending_approval`
4. Admin approval → `approved` (guide/agency become visible on frontend)

### ImageHelper (app/Helpers/ImageHelper.php)

Globally autoloaded via composer.json. Provides static methods with automatic fallbacks:

- `ImageHelper::getAvatarUrl($path, $name, $type)` — Falls back to ui-avatars.com
- `ImageHelper::getCoverImageUrl($path)` — Falls back to Unsplash
- `ImageHelper::getLogoUrl($path, $name)` — Falls back to ui-avatars.com
- Image Package: Intervention

### View Composer

`AppServiceProvider::boot()` shares `pendingGuidesCount` and `pendingAgenciesCount` with the backend sidebar partial.

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+, Spatie Permission, Intervention Image
- **Frontend:** Tailwind CSS (CDN + Vite build), Alpine.js, SweetAlert2, Font Awesome 6, Swiper 11
- **Database:** SQLite (dev), database-backed sessions/queue/cache
- **Custom colors:** skyblue (`#87CEEB`), coral (`#FF7F50`)
- **Fonts:** Inter (Google Fonts)

## Testing

- PHPUnit with in-memory SQLite (`:memory:`)
- `composer run test` or `php artisan test`
- Test config overrides in `phpunit.xml`: sync queue, array cache
