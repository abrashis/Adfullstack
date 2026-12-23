@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
            <a
                href="{{ route('courses.index') }}"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
            >
                Back to Courses
            </a>
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <dl class="grid grid-cols-1 gap-4 p-5 md:grid-cols-2 md:p-6">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">ID</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->id }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Description</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->description ?? 'Not available' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Duration</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->duration }} weeks</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Fee</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Difficulty</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->difficulty }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Active</dt>
                    <dd class="mt-1">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $course->is_active ? 'Yes' : 'No' }}
                        </span>
                    </dd>
                </div>
            </dl>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 md:flex-row md:items-center md:justify-between md:px-6">
                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                >
                    Back to Courses
                </a>
                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition"
                >
                    Edit Course
                </a>
            </div>
        </div>
    </div>
@endsection
