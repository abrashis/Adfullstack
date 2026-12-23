@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="w-full max-w-md mx-auto">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-900">Sign in to your account</h1>
            <p class="mt-1 text-sm text-gray-600">Enter your credentials to manage courses and students.</p>
        </div>

        @include('partials.errors')

        <form
            action="{{ route('login.attempt') }}"
            method="POST"
            class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 shadow-sm"
        >
            @csrf

            <x-form-input
                label="Email"
                name="email"
                type="email"
                required
                autofocus
                autocomplete="email"
            />

            <x-form-input
                label="Password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
            />

            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                <label for="remember" class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    Remember me
                </label>

                <a href="{{ route('register') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">
                    Need an account?
                </a>
            </div>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
            >
                Login
            </button>
        </form>
    </div>
@endsection
