<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
<body class="staff-app text-[#171c1f] antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        <div
            class="fixed inset-0 z-40 bg-[#0d5c1a]/50 lg:hidden"
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
        ></div>

        <aside
            class="staff-sidebar fixed inset-y-0 left-0 z-50 w-64 -translate-x-full transition-transform lg:static lg:translate-x-0"
            :class="{ 'translate-x-0': sidebarOpen }"
        >
            <div class="staff-sidebar__brand">
                <img src="{{ asset(config('branding.logo')) }}" alt="" class="h-10 w-10 rounded-full object-contain ring-2 ring-[#ffc107]/50">
                <span class="staff-sidebar__title text-sm leading-tight">{{ config('app.name') }}</span>
            </div>
            <nav class="space-y-1 p-4 text-sm">
                @php
                    $navClass = fn (string $pattern) => request()->routeIs($pattern)
                        ? 'staff-nav-link staff-nav-link--active'
                        : 'staff-nav-link';
                @endphp
                @if (auth()->user()->role === \App\Enums\UserRole::Teacher)
                    <a href="{{ route('teacher.submissions.index') }}" class="{{ $navClass('teacher.submissions.index') }}">{{ __('app.teacher.grade') }}</a>
                    <a href="{{ route('teacher.submissions.by-student') }}" class="{{ $navClass('teacher.submissions.by-student') }}">{{ __('app.teacher.students') }}</a>
                @endif
                @if (auth()->user()->role === \App\Enums\UserRole::Admin)
                    <a href="{{ route('admin.weeks.index') }}" class="{{ $navClass('admin.weeks.*') }}">{{ __('app.admin.weeks') }}</a>
                    <a href="{{ route('manage.quizzes.index') }}" class="{{ $navClass('manage.quizzes.*') }}">{{ __('app.admin.quizzes') }}</a>
                    <a href="{{ route('admin.users.index') }}" class="{{ $navClass('admin.users.*') }}">{{ __('app.admin.users') }}</a>
                @endif
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="staff-header">
                <button type="button" class="staff-icon-btn lg:hidden" @click="sidebarOpen = true" aria-label="{{ __('app.common.open_menu') }}">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="staff-header__user">{{ auth()->user()->username }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ds-btn-secondary !min-h-9 !py-2 !text-sm">{{ __('app.common.log_out') }}</button>
                </form>
            </header>

            <main class="flex-1 p-4 md:p-6">
                <x-flash-messages />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
