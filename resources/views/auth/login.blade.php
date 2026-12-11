@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Sign in to your account</h1>
            <p class="mt-1 text-sm text-slate-600">Enter your credentials to manage courses and students.</p>
        </div>

        @include('partials.errors')

        <form
            action="{{ route('login.attempt') }}"
            method="POST"
            class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-xs"
        >
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div class="flex items-center justify-between pt-1">
                <label for="remember" class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                    >
                    Remember me
                </label>

                <a href="{{ route('register') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                    Need an account?
                </a>
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition cursor-pointer"
            >
                Login
            </button>
        </form>
    </div>
@endsection
