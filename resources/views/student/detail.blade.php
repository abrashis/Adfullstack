@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Student Details</h1>
            <a href="{{ route('students.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Back to Students
            </a>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">ID</dt>
                    <dd class="col-span-2 text-slate-900">{{ $student->id }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Name</dt>
                    <dd class="col-span-2 font-medium text-slate-900">{{ $student->name }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Email</dt>
                    <dd class="col-span-2 text-slate-900">{{ $student->email }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Phone</dt>
                    <dd class="col-span-2 text-slate-900">{{ $student->phone }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Address</dt>
                    <dd class="col-span-2 text-slate-900">{{ $student->address ?? 'Not available' }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Date of Birth</dt>
                    <dd class="col-span-2 text-slate-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd>
                </div>
                <div class="grid grid-cols-3 gap-4 px-6 py-4">
                    <dt class="font-medium text-slate-500">Age</dt>
                    <dd class="col-span-2 text-slate-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
            </dl>

            <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50 px-6 py-4">
                <a
                    href="{{ route('students.index') }}"
                    class="text-sm font-medium text-slate-600 hover:text-slate-900"
                >
                    Back to Students
                </a>
                <a
                    href="{{ route('students.edit', $student) }}"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition"
                >
                    Edit Student
                </a>
            </div>
        </div>
    </div>
@endsection
