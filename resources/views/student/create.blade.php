@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Create Student</h1>
            <a href="{{ route('students.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Back to Students
            </a>
        </div>

        @include('partials.errors')

        <form
            action="{{ route('students.store') }}"
            method="POST"
            class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-xs"
        >
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700">Phone</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-slate-700">Address</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >{{ old('address') }}</textarea>
            </div>

            <div>
                <label for="date_of_birth" class="block text-sm font-medium text-slate-700">Date of Birth</label>
                <input
                    type="date"
                    id="date_of_birth"
                    name="date_of_birth"
                    value="{{ old('date_of_birth') }}"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a
                    href="{{ route('students.index') }}"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition cursor-pointer"
                >
                    Create Student
                </button>
            </div>
        </form>
    </div>
@endsection
