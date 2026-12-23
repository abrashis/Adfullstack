@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
            <a
                href="{{ route('students.index') }}"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
            >
                Back to Students
            </a>
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <dl class="grid grid-cols-1 gap-4 p-5 md:grid-cols-2 md:p-6">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">ID</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->id }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Email</dt>
                    <dd class="mt-1 text-base text-gray-900 break-words">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Phone</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Address</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->address ?? 'Not available' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Age</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
            </dl>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 md:flex-row md:items-center md:justify-between md:px-6">
                <a
                    href="{{ route('students.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                >
                    Back to Students
                </a>
                <a
                    href="{{ route('students.edit', $student) }}"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition"
                >
                    Edit Student
                </a>
            </div>
        </div>
    </div>
@endsection
