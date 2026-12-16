# Training Institute Management System — Week 1 to Week 5 Guide

This guide summarizes the evolution of the Laravel Training Institute application across branches `week1`, `week2`, `week3`, `week4`, and `week5`, along with commands to run and verify the app locally.

---

## Branch Timeline Overview

```text
week1 (0f8741c -> d9f0fed)   Initial Laravel setup + route-closure CRUD
  └── week2 (29daa59)        Full MVC refactor (Controllers, Form Requests, Views)
        ├── week3 (89cddc4)  REST API + Laravel Sanctum + API Resources
        └── week4 (acd99e4)  Web Auth (Login/Register/Logout), Roles, Ownership & Gates
              └── week5      Live Course Search, Fetch API, Debounce, AbortController & Student Pagination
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

## Running & Testing Locally (Week 5)

```powershell
# 1. Switch to week5
git checkout week5

# 2. Install dependencies & run migrations + admin seeder
composer install
php artisan migrate
php artisan db:seed

# 3. Run the automated Pest test suite
php artisan test --compact

# 4. Start the local development server
php artisan serve --host=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000` in your browser:
- Register a regular user at `/register` or log in as the seeded admin (`admin@example.com` / `Admin@123`) at `/login`.
- Unauthenticated visits to `/courses`, `/courses/search`, `/students`, or `/students/data` automatically redirect to `/login`.
- On `/courses`, type in **Search Courses** to verify debounced Fetch search, `No courses found.` empty state, and clearing search.
- On `/students`, verify the initial Fetch load of page 1, **Previous**/**Next** pagination controls, and debounced search starting from page 1.
