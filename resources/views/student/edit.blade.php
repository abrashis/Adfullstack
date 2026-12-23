@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Edit Student</h1>
            <a
                href="{{ route('students.index') }}"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
            >
                Back to Students
            </a>
        </div>

        @include('partials.errors')

        <form
            action="{{ route('students.update', $student) }}"
            method="POST"
            class="space-y-4 rounded-lg border border-gray-200 bg-white p-5 md:p-6 shadow-sm"
        >
            @csrf
            @method('PUT')

            <x-form-input label="Name" name="name" type="text" :value="$student->name" />

            <x-form-input label="Email" name="email" type="email" :value="$student->email" />

            <x-form-input label="Phone" name="phone" type="text" :value="$student->phone" />

            <x-form-textarea label="Address" name="address" rows="3" :value="$student->address" />

            <x-form-input
                label="Date of Birth"
                name="date_of_birth"
                type="date"
                :value="$student->date_of_birth?->format('Y-m-d')"
            />

            <div class="flex flex-col-reverse gap-3 pt-2 md:flex-row md:justify-end">
                <a
                    href="{{ route('students.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
                >
                    Update Student
                </button>
            </div>
        </form>
    </div>
@endsection
