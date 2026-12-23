@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Create Course</h1>
            <a
                href="{{ route('courses.index') }}"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
            >
                Back to Courses
            </a>
        </div>

        @include('partials.errors')

        <form
            action="{{ route('courses.store') }}"
            method="POST"
            class="space-y-4 rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm"
        >
            @csrf

            <x-form-input label="Name" name="name" type="text" />

            <x-form-textarea label="Description" name="description" rows="3" />

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-form-input label="Duration (weeks)" name="duration" type="number" min="1" />

                <x-form-input label="Fee" name="fee" type="number" step="0.01" min="0" />
            </div>

            <x-form-select
                label="Difficulty"
                name="difficulty"
                placeholder="-- Select Difficulty --"
                :options="['Easy', 'Medium', 'Hard']"
            />

            <div class="pt-1">
                <input type="hidden" name="is_active" value="0">
                <label for="is_active" class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 cursor-pointer">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    Active
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 md:flex-row md:justify-end">
                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
                >
                    Create Course
                </button>
            </div>
        </form>
    </div>
@endsection
