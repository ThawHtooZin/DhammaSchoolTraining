@extends('layouts.staff')

@section('title', __('app.teacher.submissions_title', ['app' => config('app.name')]))

@section('content')
    <h1 class="ds-text-heading mb-4 text-xl font-semibold">{{ __('app.teacher.submissions') }}</h1>

    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        @foreach ([
            'ready' => __('app.teacher.filter_ready'),
            'in_progress' => __('app.teacher.filter_in_progress'),
            'graded' => __('app.teacher.filter_graded'),
            'all' => __('app.teacher.filter_all'),
        ] as $key => $label)
            <a
                href="{{ route('teacher.submissions.index', ['filter' => $key]) }}"
                class="ds-filter-pill {{ $filter === $key ? 'ds-filter-pill--active' : 'ds-filter-pill--inactive' }}"
            >{{ $label }}</a>
        @endforeach
    </div>

    <div class="ds-table-wrap">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>{{ __('app.teacher.student') }}</th>
                    <th>{{ __('app.teacher.quiz') }}</th>
                    <th>{{ __('app.teacher.status') }}</th>
                    <th class="text-right">{{ __('app.teacher.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($submissions as $submission)
                    <tr>
                        <td>{{ $submission->user->username }}</td>
                        <td>{{ $submission->quiz->title }}</td>
                        <td>
                            @if ($submission->isInProgress())
                                {{ __('app.status.in_progress') }}
                            @elseif ($submission->isGraded())
                                {{ __('app.status.graded') }}
                            @else
                                {{ __('app.status.pending') }}
                            @endif
                        </td>
                        <td class="text-right">
                            @if (! $submission->isInProgress())
                                <a href="{{ route('teacher.submissions.show', $submission) }}" class="font-medium text-[#1a7a2e] hover:underline">{{ __('app.teacher.grade_action') }}</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="ds-text-subtle px-4 py-6 text-center">{{ __('app.teacher.no_submissions') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $submissions->links() }}</div>
@endsection
