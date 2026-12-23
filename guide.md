# Training Institute Management System — Week 1 to Week 6 Guide

This guide summarizes the evolution of the Laravel Training Institute application across branches `week1`, `week2`, `week3`, `week4`, `week5`, and `week6`, along with commands to run and verify the app locally.

---

## Branch Timeline Overview

```text
week1 (0f8741c -> d9f0fed)   Initial Laravel setup + route-closure CRUD
  └── week2 (29daa59)        Full MVC refactor (Controllers, Form Requests, Views)
        ├── week3 (89cddc4)  REST API + Laravel Sanctum + API Resources
        └── week4 (acd99e4)  Web Auth (Login/Register/Logout), Roles, Ownership & Gates
              └── week5 (8a2ad9c)  Live Course Search, Fetch API, Debounce, AbortController & Student Pagination
                    └── week6      Tailwind CSS v4 Styling, Reusable Blade Components & Mobile-First UI
```

> **Note:** Both `week3` and `week4` branch from `week2` (`29daa59`): `week3` extends the MVC app with a JSON REST API, while `week4` extends the MVC web app with session authentication, role-based access control, and Gate authorization.

---

## Week 1 — Initial Setup & Closure-Based CRUD (`week1`)

**Commits:** `0f8741c` (*Week 1: Initial coursework setup*), `d9f0fed` (*add composor*)

### What was built
- **Database Schema & Models:**
  - `database/migrations/2026_12_02_000001_create_students_table.php` (`name`, `email` unique, `phone`, `address`, `date_of_birth`) and `app/Models/Student.php`.
  - `database/migrations/2026_12_02_000002_create_courses_table.php` (`name`, `description`, `duration`, `fee`, `difficulty` enum `Easy|Medium|Hard`, `is_active`) and `app/Models/Course.php`.
- **Routing (`routes/web.php`):**
  - Inline closure routes for listing, creating, storing, showing, editing, updating, and deleting `students` and `courses`, with inline `$request->validate(...)` logic inside route closures.
- **Views (`resources/views/`):**
  - Initial layout (`layouts/app.blade.php`) and Blade templates under `student/` and `course/` (`list`, `create`, `detail`, `edit`).

---

## Week 2 — MVC Refactor & Form Requests (`week2`)

**Commit:** `29daa59` (*Complete Workshop 2 MVC refactor*)

### What changed
- **Controllers:** Replaced closure logic in `routes/web.php` with resource controllers:
  - `app/Http/Controllers/StudentController.php`
  - `app/Http/Controllers/CourseController.php`
  - `routes/web.php` simplified to `Route::resource('students', StudentController::class)` and `Route::resource('courses', CourseController::class)`.
- **Form Request Validation:** Extracted validation rules out of routes into dedicated classes:
  - `app/Http/Requests/StoreStudentRequest.php`, `UpdateStudentRequest.php` (handles unique email ignoring the current student on update).
  - `app/Http/Requests/StoreCourseRequest.php`, `UpdateCourseRequest.php`.
- **Model Enhancements:** Added `date_of_birth` cast and computed `age` accessor (`Attribute::get`) in `app/Models/Student.php`.
- **UI & Partials:**
  - Refined Tailwind CSS UI in `layouts/app.blade.php` and all `student/*` and `course/*` views.
  - Added shared validation banner `resources/views/partials/errors.blade.php`.
- **Tests:** Added Pest feature tests in `tests/Feature/StudentCrudTest.php` and `tests/Feature/CourseCrudTest.php`.

---

## Week 3 — REST API & Laravel Sanctum (`week3`)

**Commit:** `89cddc4` (*Complete Workshop 3 REST API*, branched from `week2`)

### What changed
- **API Routing & Setup:**
  - Installed `laravel/sanctum`, added `config/sanctum.php` and `2026_12_11_155343_create_personal_access_tokens_table.php`.
  - Registered `routes/api.php` in `bootstrap/app.php` with JSON exception rendering for `api/*` routes.
  - Defined `api.students` and `api.courses` `Route::apiResource(...)` routes plus `/api/user` (`auth:sanctum`).
- **API Controllers, Requests & Resources:**
  - `app/Http/Controllers/Api/StudentController.php` and `app/Http/Controllers/Api/CourseController.php` returning proper HTTP status codes (`201` on store, `204` on delete).
  - Namespaced API Form Requests under `app/Http/Requests/Student/` and `app/Http/Requests/Course/`.
  - `app/Http/Resources/StudentResource.php` and `app/Http/Resources/CourseResource.php` for standardized JSON formatting.
- **API Tests:** Added `tests/Feature/StudentApiTest.php` and `tests/Feature/CourseApiTest.php`.

---

## Week 4 — Authentication, Roles, Ownership & Gates (`week4`)

**Commit:** `acd99e4` (*Complete Workshop 4 authentication, roles, and course authorization*, branched from `week2`)

### What changed
- **Authentication Controller & Views:**
  - `app/Http/Controllers/AuthController.php` (`showLogin`, `login`, `showRegister`, `register`, `logout`):
    - `login()` uses `Auth::attempt()`, regenerates the session, redirects to `intended(route('courses.index'))`, and returns a generic credential error without revealing whether an email exists.
    - `register()` validates `name`, unique `email`, and `confirmed` `password` (`min:8`), forces `role = 'user'` (never reading `role` from request input), logs the user in, and regenerates the session.
    - `logout()` logs out, invalidates the session, regenerates the CSRF token, and redirects to `route('login')`.
  - Added `resources/views/auth/login.blade.php` and `resources/views/auth/register.blade.php` matching the existing Tailwind layout and `partials/errors.blade.php`.
- **Protected Routes & Dynamic Navbar:**
  - `routes/web.php`: Kept `/` public; grouped auth pages under `middleware('guest')` (with `->name('login')` on `GET /login`); grouped `students`, `courses`, and `POST /logout` under `middleware('auth')`.
  - Extracted navbar into `resources/views/components/navbar.blade.php` (`<x-navbar />` in `layouts/app.blade.php`) showing **Login** / **Register** to `@guest` and **Students** / **Courses** / user badge / **Log Out** form to `@auth`.
- **Roles & Admin Seeder:**
  - Migration `2026_12_11_165023_add_role_to_user.php` adds `role` (`string`, default `'user'`) to `users`. `User` keeps `role` out of `#[Fillable]` so it cannot be mass-assigned from forms.
  - `database/seeders/AdminSeeder.php` (called by `DatabaseSeeder`) seeds the admin account via `User::updateOrCreate`:
    - **Email:** `admin@example.com`
    - **Password:** `Admin@123`
    - **Role:** `admin`
- **Course Ownership & Gate Authorization:**
  - Migration `2026_12_11_165024_add_user_id_foreign_key_in_course.php` adds `user_id` (`constrained()->onDelete('cascade')`) to `courses`.
  - Added `User::courses()` (`hasMany`) and `Course::user()` (`belongsTo`) plus `'user_id'` in `Course::$fillable`.
  - Defined `'manage-course'` Gate in `app/Providers/AppServiceProvider.php` allowing access when `$user->role === 'admin' || $user->id === $course->user_id`.
  - Updated `CourseController`:
    - `index()` lists all courses for `admin`, or only `$request->user()->courses()` for regular users.
    - `store()` creates courses via `$request->user()->courses()->create($validated)` so ownership is always bound to the authenticated user.
    - `show()`, `edit()`, `update()`, `destroy()` enforce `Gate::authorize('manage-course', $course)`.
  - `StudentController` remains accessible to all authenticated users without per-user ownership restrictions.
- **Verification Tests:**
  - Updated `CourseCrudTest.php` and `StudentCrudTest.php` for authenticated users and `user_id` ownership.
  - Added `tests/Feature/AuthAndCourseAuthorizationTest.php` covering registration, validation, default role enforcement, login/invalid login, session/CSRF regeneration, hashed passwords, route protection, owner isolation, admin full access, and shared student access (**28 passed, 179 assertions**).

---

## Week 5 — Live Search, Fetch API, Debouncing, AbortController & Pagination (`week5`)

**Branched from:** `week4` (`acd99e4`)

### What changed
- **Layout CSRF Meta Tag (`resources/views/layouts/app.blade.php`):**
  - Added `<meta name="csrf-token" content="{{ csrf_token() }}">` in `<head>` so dynamically rendered Fetch rows can submit CSRF-protected `DELETE` forms.
- **Live Course Search:**
  - **Route (`routes/web.php`):** Added `GET courses/search` (`courses.search`) inside `middleware('auth')` **before** `Route::resource('courses', CourseController::class)` so `/courses/search` is not captured by `/courses/{course}`.
  - **Controller (`app/Http/Controllers/CourseController.php`):** Added `search(Request $request): JsonResponse`, validating `search`, enforcing role-based scoping (`admin` searches all courses; regular users search only `$user->courses()`), filtering by `name` with Eloquent `LIKE` bindings, and returning JSON.
  - **View (`resources/views/course/list.blade.php`):** Added `#course-search` input, `#course-results` table body, `URLSearchParams` + `fetch()` request, XSS-safe row building (`escapeHtml`, `buildTableRow`), empty-state (`No courses found.`), `setTimeout`/`clearTimeout` debouncing (300ms), `AbortController` (`AbortError` handling), and HTTP/network error handling.
- **Student Search & Server-Side Pagination:**
  - **Route (`routes/web.php`):** Added `GET /students/data` (`students.data`) inside `middleware('auth')` **before** `Route::resource('students', StudentController::class)`.
  - **Controller (`app/Http/Controllers/StudentController.php`):**
    - Simplified `index()` to return `view('student.list')` without querying students on initial page load.
    - Added `data(Request $request): JsonResponse`, validating `search` and `page`, searching across `name`, `email`, and `phone`, paginating with `skip()` and `take()` (10 students per page), clamping out-of-range pages, and returning `{ students, current_page, last_page }`.
  - **View (`resources/views/student/list.blade.php`):** Removed `@forelse`, added `#student-search`, empty `#student-table-body`, and `#student-pagination` (`#student-previous` initially disabled, `#student-page`, `#student-next`), plus `loadStudents(page)`, `renderStudents(data)`, `updateStudentPagination()`, `DOMContentLoaded` initial fetch, Previous/Next button handlers, debounced search resetting to page 1, `AbortController`, and error handling.
- **Verification Tests:**
  - Updated `tests/Feature/StudentCrudTest.php` for Fetch-based student loading.
  - Added `tests/Feature/Workshop5SearchAndPaginationTest.php` covering guest protection, course search scoping (admin vs regular user), validation, student `index()` non-query shell, `data()` pagination (`skip`/`take`), multi-field student search, and empty/invalid page handling.

---

## Workshop 6 — Styling a Laravel Application with Tailwind CSS (`week6`)

**Branched from:** `week5` (`8a2ad9c`) *(renamed from `Workshop6` to match the `week1`–`week5` branch naming convention)*

### Goal & Scope
Improve the visual appearance and mobile-first responsiveness of the Training Institute Management System using **Tailwind CSS v4** utility classes and reusable Blade components, **without changing any backend logic, controllers, models, migrations, routes, or JavaScript functionality**.

### Differences Between the Workshop 6 Sheet and This Project
- Layout lives at `resources/views/layouts/app.blade.php` using `@extends` / `@yield('content')` (kept in place instead of moving to `components/layouts/app.blade.php` with `{{ $slot }}`).
- Course and student views live under singular folders `resources/views/course/` and `resources/views/student/` (kept in place to match existing controllers).
- Reusable `footer`, `alert`, `form-input`, `form-select`, and `form-textarea` components were missing and were created under `resources/views/components/`.
- No legacy `btn` CSS classes existed; consistent primary (`bg-blue-600`) and secondary (`border-gray-300 bg-white`) Tailwind button styles were applied throughout.
- `resources/css/app.css` already used Tailwind CSS v4 with `@tailwindcss/vite`; no `tailwind.config.js` was created.

### What Changed (Tasks 1–10)
- **Task 1 — Tailwind CSS Configuration:**
  - Updated `resources/css/app.css` to `@import "tailwindcss";` plus the two `@source` lines for Laravel's pagination templates and compiled Blade views (each on one line).
  - Updated `resources/views/layouts/app.blade.php` to load `@vite(['resources/css/app.css', 'resources/js/app.js'])` directly in `<head>` (preserving the CSRF meta tag).
- **Task 2 — Shared Application Layout (`resources/views/layouts/app.blade.php`):**
  - Styled `<body>` with `min-h-screen flex flex-col bg-gray-50 text-gray-900 antialiased` and `<main>` with `flex-1 w-full max-w-6xl mx-auto px-4 py-6 md:px-6 md:py-8 lg:px-8`.
- **Task 3 — Navigation Bar & Footer:**
  - Updated `resources/views/components/navbar.blade.php` to a dark responsive navbar (`bg-gray-900 text-white`, `flex flex-col gap-3 md:flex-row md:items-center md:justify-between`) with hover states, active route highlights (`bg-blue-600 text-white`), wrapped links on small screens, and a matching **Log Out** button. Preserved `@auth`, `@guest`, `request()->is('/')`, `request()->routeIs(...)`, and the CSRF logout form.
  - Created `resources/views/components/footer.blade.php` with a light background (`bg-white`), subtle top border (`border-t border-gray-200`), muted text (`text-gray-500`), consistent padding, and centred text. Stays pinned to the bottom via `min-h-screen flex flex-col` and `flex-1` on `<main>`.
- **Task 4 — Alerts & Consistent Buttons:**
  - Created `resources/views/components/alert.blade.php` (`border-green-200 bg-green-50 text-green-800 rounded-md px-4 py-3`) preserving `session('success')`.
  - Updated `resources/views/partials/errors.blade.php` to matching red alert styling (`border-red-200 bg-red-50 text-red-700`), preserving `Please fix the following errors:`.
  - Standardized primary buttons (`bg-blue-600 text-white hover:bg-blue-700`) and secondary buttons (`border-gray-300 bg-white text-gray-700 hover:bg-gray-50`) across all views.
- **Task 5 — Reusable Form Components & Form Pages:**
  - Created `resources/views/components/form-input.blade.php`, `resources/views/components/form-select.blade.php`, and `resources/views/components/form-textarea.blade.php` with stacked labels, full-width bordered inputs, blue focus rings, `old()` value support (never echoing passwords), `$attributes->merge(...)`, and inline `@error($name)` red validation messages.
  - Updated `course/create.blade.php`, `course/edit.blade.php`, `student/create.blade.php`, and `student/edit.blade.php` to use these components inside white rounded panels (`max-w-2xl mx-auto`) with mobile-friendly stacked-to-row action buttons (`flex-col-reverse gap-3 md:flex-row md:justify-end`).
- **Task 6 — Course & Student Listings:**
  - Updated `course/list.blade.php` and `student/list.blade.php` with responsive header rows, white table panels, `overflow-x-auto` containers, `table class="w-full min-w-[600px] text-left text-sm"`, muted `bg-gray-50` headers, row borders and hover highlights, and consistent `whitespace-nowrap` action buttons (**View**, **Edit**, **Delete**).
  - Updated both inline Fetch API row builders (`buildTableRow` and `renderStudents`) to match the Blade table classes while keeping all IDs, CSRF tokens, `escapeHtml`, debouncing, `AbortController`, and pagination logic untouched.
- **Task 7 — Course & Student Detail Pages:**
  - Updated `course/detail.blade.php` and `student/detail.blade.php` to white cards using a mobile-first `<dl class="grid grid-cols-1 gap-4 md:grid-cols-2">`, muted uppercase labels, prominent values, full-width description/address (`md:col-span-2`), and consistent **Back** / **Edit** action bars.
- **Task 8 — Authentication Pages:**
  - Updated `auth/login.blade.php` and `auth/register.blade.php` as centred `w-full max-w-md mx-auto` white cards reusing `<x-form-input>`, full-width blue submit buttons, and styled links between Login and Register.
- **Task 9 — Responsive Review:**
  - Applied mobile-first unprefixed classes across every view with `md:` and `lg:` enhancements, `flex-wrap` navigation, `overflow-x-auto` tables, `break-words` on student emails, and stacked mobile button groups to avoid horizontal overflow.
- **Task 10 — Testing Checklist & Report:**
  - Automated verification passed: `npm run build` (`app-DzMRMO40.css`, 65.71 kB) and `php artisan test --compact` (**37 passed, 256 assertions**).
  - Manual browser verification across mobile (375px), tablet (768px), and desktop (1280px+) widths plus valid/invalid form submissions is tracked in the testing checklist in `Workshop_6_Report.docx` (with labelled placeholders for screenshots).

---

## Running & Testing Locally (Workshop 6)

```powershell
# 1. Switch to week6 (create it from your committed branch if it does not exist yet)
git checkout week6
# First time: git checkout -b week6

# 2. Install dependencies & run migrations + seeders if required
composer install
npm install
php artisan migrate
php artisan db:seed

# 3. Run the automated Pest test suite
php artisan test --compact

# 4. Run Laravel + Vite + queue together with Composer (recommended)
composer run dev

# Or run them in two separate terminals:
# Terminal 1: npm run dev
# Terminal 2: php artisan serve
```

### Workshop 6 Git Submission Commands

```powershell
git add .
git commit -m "Add Tailwind CSS styling to application"

# First push of the week6 branch (sets upstream):
git push -u origin week6

# Subsequent pushes:
git push
```

Open `http://127.0.0.1:8000` in your browser:
- Register a regular user at `/register` or log in as the seeded admin (`admin@example.com` / `Admin@123`) at `/login`.
- Unauthenticated visits to `/courses`, `/courses/search`, `/students`, or `/students/data` automatically redirect to `/login`.
- On `/courses`, verify the styled table, horizontal scroll on narrow screens, and debounced Fetch search (`No courses found.` empty state).
- On `/students`, verify the styled table, initial Fetch load of page 1, **Previous**/**Next** pagination controls, and debounced search starting from page 1.
- On create/edit and auth forms, test both valid submissions (green `<x-alert />` success banner) and invalid submissions (red `partials/errors.blade.php` banner and inline `@error` messages).
- Inspect mobile (`~375px`), tablet (`~768px`), and desktop (`~1280px+`) widths in browser DevTools to confirm there is no unwanted horizontal page overflow.
