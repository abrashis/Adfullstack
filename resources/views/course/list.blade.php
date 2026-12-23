@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Manage training courses, duration, fees, and status.</p>
        </div>

        <a
            href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition whitespace-nowrap"
        >
            Create Course
        </a>
    </div>

    <div class="mb-4">
        <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
        >
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs font-semibold uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap">Duration (Weeks)</th>
                        <th class="px-4 py-3 whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 whitespace-nowrap">Active</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200 bg-white">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $course->duration }}</td>
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('courses.show', $course) }}"
                                        class="rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50 transition"
                                    >
                                        View
                                    </a>
                                    <a
                                        href="{{ route('courses.edit', $course) }}"
                                        class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100 transition"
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
                                            class="rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100 transition cursor-pointer"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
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
                ? 'bg-green-50 text-green-700'
                : 'bg-gray-100 text-gray-600';

            return `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-500 whitespace-nowrap">${courseId}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${duration}</td>
                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${fee}</td>
                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ${activeBadgeClass}">
                            ${isActive ? 'Yes' : 'No'}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a
                                href="/courses/${courseId}"
                                class="rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50 transition"
                            >
                                View
                            </a>
                            <a
                                href="/courses/${courseId}/edit"
                                class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100 transition"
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
                                    class="rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100 transition cursor-pointer"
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
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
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
                        <td colspan="7" class="px-4 py-8 text-center text-red-600">Unable to load courses. Please try again.</td>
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
