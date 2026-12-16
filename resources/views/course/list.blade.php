@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Courses</h1>
            <p class="mt-1 text-sm text-slate-600">Manage training courses, duration, fees, and status.</p>
        </div>

        <a
            href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition"
        >
            Create Course
        </a>
    </div>

    <div class="mb-4">
        <label for="course-search" class="block text-sm font-medium text-slate-700 mb-1.5">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full max-w-md rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
        >
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration (Weeks)</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-slate-100 bg-white">
                    @forelse($courses as $course)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 text-slate-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $course->duration }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('courses.show', $course) }}"
                                        class="rounded-md px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100 transition"
                                    >
                                        View
                                    </a>
                                    <a
                                        href="{{ route('courses.edit', $course) }}"
                                        class="rounded-md px-2.5 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-50 transition"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        action="{{ route('courses.destroy', $course) }}"
                                        method="POST"
                                        class="inline"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-md px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50 transition cursor-pointer"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchUrl = @json(route('courses.search'));
        let searchTimeout = null;
        let courseController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const courseId = Number(course.id);
            const duration = Number(course.duration);
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            const isActive = Boolean(course.is_active);
            const activeBadgeClass = isActive
                ? 'bg-emerald-50 text-emerald-700'
                : 'bg-slate-100 text-slate-600';

            return `
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="px-4 py-3 text-slate-500">${courseId}</td>
                    <td class="px-4 py-3 font-medium text-slate-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-slate-600">${duration}</td>
                    <td class="px-4 py-3 text-slate-600">${fee}</td>
                    <td class="px-4 py-3 text-slate-600">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ${activeBadgeClass}">
                            ${isActive ? 'Yes' : 'No'}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a
                                href="/courses/${courseId}"
                                class="rounded-md px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100 transition"
                            >
                                View
                            </a>
                            <a
                                href="/courses/${courseId}/edit"
                                class="rounded-md px-2.5 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-50 transition"
                            >
                                Edit
                            </a>
                            <form
                                action="/courses/${courseId}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button
                                    type="submit"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50 transition cursor-pointer"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search.trim(),
            });

            try {
                const response = await fetch(`${courseSearchUrl}?${params.toString()}`, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error(`HTTP error: ${response.status}`);
                }

                const courses = await response.json();

                if (!Array.isArray(courses) || courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Failed to search courses:', error);
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-rose-600">Unable to load courses. Please try again.</td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function () {
            const query = this.value;
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(query);
            }, 300);
        });
    </script>
@endsection
