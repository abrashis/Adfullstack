@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="w-full max-w-md mx-auto">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-900">Create an account</h1>
            <p class="mt-1 text-sm text-gray-600">Register to create and manage your own courses.</p>
        </div>

        @include('partials.errors')

        <form
            action="{{ route('register.store') }}"
            method="POST"
            class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 shadow-sm"
        >
            @csrf

            <x-form-input
                label="Name"
                name="name"
                type="text"
                required
                autofocus
                autocomplete="name"
            />

            <x-form-input
                label="Email"
                name="email"
                type="email"
                required
                autocomplete="email"
            />

            <div>
                <x-form-input
                    label="Password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                />
                <p class="mt-1 text-xs text-gray-500">Minimum 8 characters.</p>
            </div>

            <x-form-input
                label="Confirm Password"
                name="password_confirmation"
                type="password"
                required
                autocomplete="new-password"
            />

            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                <span class="text-sm text-gray-600">Already registered?</span>
                <a href="{{ route('login') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">
                    Sign in
                </a>
            </div>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
            >
                Register
            </button>
        </form>
    </div>
@endsection
