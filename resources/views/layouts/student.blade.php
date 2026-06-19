<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#0d5c1a">
    <link rel="icon" href="{{ asset(config('branding.logo')) }}" type="image/jpeg">
    <title>@yield('title', config('app.name'))</title>
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <x-js-translations />
    @stack('scripts')
</head>
<body class="ds-page-bg antialiased">
    <div class="student-app relative pb-[5.5rem]">
        <header class="student-header">
            <div class="flex items-center gap-3">
                <img src="{{ asset(config('branding.logo')) }}" alt="" class="h-11 w-11 rounded-full object-contain ring-2 ring-[#ffc107]/60">
                <span class="student-header__brand">{{ config('app.name') }}</span>
            </div>
            <span class="student-header__user">
                {{ auth()->user()->username }}
            </span>
        </header>

        <main class="page-enter px-5 py-5">
            <x-flash-messages />
            @yield('content')
        </main>

        <nav class="student-bottom-nav">
            <div class="grid grid-cols-2">
                <a
                    href="{{ route('student.dashboard') }}"
                    class="student-nav-link {{ request()->routeIs('student.dashboard') ? 'student-nav-link--active' : '' }}"
                >
                    <span class="text-2xl" aria-hidden="true">🏠</span>
                    <span>{{ __('app.common.home') }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="contents">
                    @csrf
                    <button type="submit" class="student-nav-link w-full">
                        <span class="text-2xl" aria-hidden="true">👋</span>
                        <span>{{ __('app.common.log_out') }}</span>
                    </button>
                </form>
            </div>
        </nav>
    </div>
</body>
</html>
