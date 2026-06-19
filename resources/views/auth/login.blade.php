@extends('layouts.guest')

@section('title', __('app.auth.sign_in_title', ['app' => config('app.name')]))

@section('content')
    <main class="ds-page-bg flex min-h-screen items-center justify-center px-4 py-12">
        <div class="ds-card w-full max-w-md p-6 shadow-lg">
            <div class="text-center">
                <img
                    src="{{ asset(config('branding.logo')) }}"
                    alt="{{ config('app.name') }}"
                    class="mx-auto h-20 w-20 rounded-full object-contain ring-4 ring-[#ffc107]/40"
                >
                <h1 class="ds-text-heading mt-3 text-2xl font-bold">{{ __('app.auth.sign_in') }}</h1>
                <p class="ds-text-muted mt-1 text-base font-medium">{{ __('app.auth.sign_in_prompt') }}</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="username" class="ds-label text-base">{{ __('app.auth.username') }}</label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                        autofocus
                        class="ds-input ds-input-lg mt-1"
                    >
                    @error('username')
                        <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="ds-label text-base">{{ __('app.auth.password') }}</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="ds-input ds-input-lg mt-1"
                    >
                    @error('password')
                        <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-base font-medium text-[#3d5c42]">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        @checked(old('remember'))
                        class="rounded border-[#c8e6c9] text-[#1a7a2e] focus:ring-[#ffc107]"
                    >
                    {{ __('app.auth.remember_me') }}
                </label>

                <button type="submit" class="guest-btn-primary">
                    {{ __('app.auth.sign_in') }}
                </button>
            </form>

            <p class="mt-4 text-center text-base font-medium text-[#1a7a2e]">
                <a href="{{ route('home') }}" class="font-bold hover:underline">{{ __('app.auth.back_to_home') }}</a>
            </p>
        </div>
    </main>
@endsection
