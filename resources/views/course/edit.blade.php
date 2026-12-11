@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Course</h1>
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Back to Courses
            </a>
        </div>

        @include('partials.errors')

        <form
            action="{{ route('courses.update', $course) }}"
            method="POST"
            class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-xs"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $course->name) }}"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="duration" class="block text-sm font-medium text-slate-700">Duration (weeks)</label>
                    <input
                        type="number"
                        id="duration"
                        name="duration"
                        min="1"
                        value="{{ old('duration', $course->duration) }}"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                </div>

                <div>
                    <label for="fee" class="block text-sm font-medium text-slate-700">Fee</label>
                    <input
                        type="number"
                        id="fee"
                        name="fee"
                        step="0.01"
                        min="0"
                        value="{{ old('fee', $course->fee) }}"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                </div>
            </div>

            <div>
                <label for="difficulty" class="block text-sm font-medium text-slate-700">Difficulty</label>
                <select
                    id="difficulty"
                    name="difficulty"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option
                            value="{{ $level }}"
                            {{ old('difficulty', $course->difficulty ?? '') === $level ? 'selected' : '' }}
                        >
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pt-1">
                <input type="hidden" name="is_active" value="0">
                <label for="is_active" class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                    >
                    Active
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition cursor-pointer"
                >
                    Update Course
                </button>
            </div>
        </form>
    </div>
@endsection
