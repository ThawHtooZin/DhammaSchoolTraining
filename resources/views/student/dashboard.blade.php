@extends('layouts.student')

@section('title', __('app.student.your_journey'))

@section('content')
    <div class="journey-header mb-8">
        <p class="text-lg font-semibold text-[#1a7a2e]">{{ __('app.student.your_path') }}</p>
        <h1 class="ds-text-heading text-3xl font-extrabold leading-tight">{{ __('app.student.week_by_week') }}</h1>
        <p class="ds-text-muted mt-2 text-base font-medium">{{ __('app.student.week_by_week_desc') }}</p>
    </div>

    <div class="journey-path relative mx-auto max-w-sm pb-8">
        @foreach ($weeks as $index => $node)
            @if ($index > 0)
                <div
                    @class([
                        'journey-connector',
                        'journey-connector--active' => $node['unlocked'],
                        'journey-connector--locked' => ! $node['unlocked'],
                        'journey-connector--left' => $index % 2 === 1,
                        'journey-connector--right' => $index % 2 === 0,
                    ])
                    aria-hidden="true"
                ></div>
            @endif

            <x-journey-week-node
                :week="$node['week']"
                :unlocked="$node['unlocked']"
                :completed="$node['completed']"
                :progress-percent="$node['progress_percent']"
                :days-until="$node['days_until']"
                :unlocks-at="$node['unlocks_at']"
                :quiz-count="$node['quiz_count']"
                :align="$index % 2 === 0 ? 'left' : 'right'"
            />
        @endforeach
    </div>
@endsection
