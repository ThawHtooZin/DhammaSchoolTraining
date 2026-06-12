@extends('layouts.guest')

@section('title', config('app.name'))

@section('content')
    <main class="ds-page-bg min-h-screen w-full">
        {{-- Hero + banner --}}
        <section class="mx-auto w-full max-w-6xl px-4 pb-8 pt-6 sm:px-6 sm:pt-10 lg:pb-12">
            <div class="lg:grid lg:grid-cols-12 lg:items-center lg:gap-10 xl:gap-14">
                <div class="text-center lg:col-span-5 lg:text-left">
                    <img
                        src="{{ asset(config('branding.logo')) }}"
                        alt="{{ config('app.name') }}"
                        class="mx-auto h-20 w-20 rounded-full object-contain ring-4 ring-[#ffc107]/40 drop-shadow-md sm:h-24 sm:w-24 lg:mx-0 lg:h-28 lg:w-28"
                    >
                    <h1 class="ds-text-heading mt-4 text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl">
                        {{ config('app.name') }}
                    </h1>
                    <p class="mt-3 text-lg font-semibold leading-relaxed text-[#3d5c42] sm:text-xl lg:max-w-md">
                        {{ config('branding.tagline') }}
                    </p>

                    <div class="mt-8 hidden lg:block">
                        <a href="{{ route('login') }}" class="guest-btn-primary !w-auto !min-w-[14rem] !px-8">
                            Sign in to start
                        </a>
                    </div>
                </div>

                <div class="mt-8 lg:col-span-7 lg:mt-0">
                    <x-image-carousel class="w-full ring-4 ring-[#1a7a2e]/20" />
                </div>
            </div>

            <div class="mx-auto mt-8 max-w-md lg:hidden">
                <a href="{{ route('login') }}" class="guest-btn-primary">
                    Sign in to start
                </a>
            </div>
        </section>

        {{-- Feature chips --}}
        <section class="mx-auto w-full max-w-6xl px-4 pb-12 sm:px-6">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                <div class="student-card text-center">
                    <div class="text-4xl sm:text-5xl">🎧</div>
                    <h2 class="ds-text-heading mt-3 text-lg font-bold sm:text-xl">Listen</h2>
                    <p class="ds-text-muted mt-2 text-sm font-medium sm:text-base">Hear questions with a big friendly Listen button.</p>
                </div>
                <div class="student-card text-center">
                    <div class="text-4xl sm:text-5xl">🎤</div>
                    <h2 class="ds-text-heading mt-3 text-lg font-bold sm:text-xl">Speak</h2>
                    <p class="ds-text-muted mt-2 text-sm font-medium sm:text-base">Record your voice right in the browser.</p>
                </div>
                <div class="student-card text-center sm:col-span-2 lg:col-span-1">
                    <div class="text-4xl sm:text-5xl">🏆</div>
                    <h2 class="ds-text-heading mt-3 text-lg font-bold sm:text-xl">Succeed</h2>
                    <p class="ds-text-muted mt-2 text-sm font-medium sm:text-base">Earn marks and celebrate your progress.</p>
                </div>
            </div>
        </section>
    </main>
@endsection
