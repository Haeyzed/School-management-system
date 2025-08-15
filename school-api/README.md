# School Management API (Laravel 11)

A comprehensive, production-ready Laravel 11 API for University/College/Polytechnic school management. Built with modern best practices, modular architecture, robust validation, authorization, auditing, and documentation-ready structure.

## Key Features

- Authentication & Security
  - Token-based auth via Laravel Sanctum
  - Role-Based Access Control (RBAC) with fine-grained permissions
  - Policy & Gate authorization on all resources
  - Activity/audit logging for sensitive changes
- Core Academic Domain
  - Students: profiles, admissions, status (active/suspended/graduated), guardians
  - Staff & Faculty: instructors, departments, roles, HR profiles
  - Programs & Departments: undergraduate/postgraduate programs, majors/minors
  - Courses & Curriculum: course catalog, prerequisites, credit units
  - Semesters/Terms & Academic Calendar: registration windows, deadlines
  - Course Offerings/Sections: instructors, classrooms, capacity, waitlists
  - Enrollment & Registration: add/drop, pre-req checks, overload rules
  - Timetables: class schedules, room allocation, conflicts detection
  - Exams & Assessments: exam schedules, grading schemes, grade scales
  - Attendance: sessions, per-student records, bulk operations
  - Transcripts & GPA: term GPA, cumulative GPA, transcript export
- Finance & Assets
  - Fees, Invoices, Payments (online/offline), refunds
  - Scholarships & Financial aid
  - Inventory & Assets: assignment, lifecycle
- Campus Life & Services
  - Library: books, copies, loans, penalties
  - Hostels: rooms, allocations
  - Transport: routes, passes
  - Events & Announcements
- Cross-cutting
  - Notifications: mail, database, optional SMS/webhook abstraction
  - Search: Scout-ready for future indexing
  - Reports: endpoints providing analytics & summaries
  - Settings: institution-wide and per-department configurations
  - Multi-tenancy-ready structure (single-tenant by default)

## Tech Stack & Packages

- PHP 8.2+, Laravel 11
- Sanctum for API tokens
- Spatie packages
  - `spatie/laravel-permission` for RBAC
  - `spatie/laravel-activitylog` for auditing
  - `spatie/laravel-query-builder` for filtering/sorting/includes
- Scout-ready for search (Meilisearch or Algolia later)
- PHPUnit and Pest-ready tests, Pint for code style

## Project Structure (high-level)

- `app/`
  - `Http/Controllers/Api/V1/*` – Versioned controllers
  - `Http/Requests/*` – FormRequest validation
  - `Models/*` – Eloquent models
  - `Policies/*` – Authorization policies
  - `Services/*` – Business logic services (e.g., Transcript calculation)
  - `Providers/*` – App and Auth providers
- `database/migrations` – Schema migrations
- `routes/api.php` – Versioned API routes

## Quickstart

1) Ensure PHP 8.2+, Composer, and a database (MySQL/PostgreSQL) are available.

2) Install dependencies:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

3) Configure `.env` database and queue.

4) Run migrations and seeders:

```bash
php artisan migrate --seed
```

5) Serve API:

```bash
php artisan serve
```

6) Authentication: Issue tokens via `/api/v1/auth/login` or create personal tokens for testing using Sanctum.

## Coding Standards

- Strict FormRequest validation for all writes
- Policies guard all sensitive resources
- Rich PHPDoc docblocks on classes and public methods
- Resourceful controllers; service layer for complex logic
- Unified error response structure

## Next Steps

- Add Docker/Sail for containerized local dev
- Hook up Meilisearch/Algolia for search
- Add OpenAPI/Swagger docs generation