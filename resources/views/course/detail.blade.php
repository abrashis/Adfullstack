@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Course Details</h1>
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Back to Courses
            </a>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">ID</dt>
                    <dd class="col-span-2 text-slate-900">{{ $course->id }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Name</dt>
                    <dd class="col-span-2 font-medium text-slate-900">{{ $course->name }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Description</dt>
                    <dd class="col-span-2 text-slate-900">{{ $course->description ?? 'Not available' }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Duration</dt>
                    <dd class="col-span-2 text-slate-900">{{ $course->duration }} weeks</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Fee</dt>
                    <dd class="col-span-2 text-slate-900">{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Difficulty</dt>
                    <dd class="col-span-2 text-slate-900">{{ $course->difficulty }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Active</dt>
                    <dd class="col-span-2 text-slate-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
                </div>
            </dl>

            <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50 px-6 py-4">
                <a
                    href="{{ route('courses.index') }}"
                    class="text-sm font-medium text-slate-600 hover:text-slate-900"
                >
                    Back to Courses
                </a>
                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition"
                >
                    Edit Course
                </a>
            </div>
        </div>
    </div>
@endsection
