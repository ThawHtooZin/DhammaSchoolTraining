@extends('layouts.student')

@section('title', $quiz->title)

@section('content')
    <a
        href="{{ $quiz->week_id ? route('student.weeks.show', $quiz->week_id) : route('student.dashboard') }}"
        class="inline-flex min-h-11 items-center text-lg font-bold text-[#1a7a2e]"
    >
        ← {{ __('app.common.back') }}
    </a>

    <h1 class="ds-text-heading mt-3 text-3xl font-extrabold leading-tight">{{ $quiz->title }}</h1>
    <p class="ds-text-muted mt-3 text-lg leading-relaxed">{{ $quiz->description }}</p>

    <div class="mt-4 flex flex-wrap gap-2">
        <span class="ds-chip ds-chip-green">{{ trans_choice('app.student.questions', $quiz->questions_count, ['count' => $quiz->questions_count]) }}</span>
        <span class="ds-chip ds-chip-gold">{{ __('app.student.marks', ['count' => $quiz->total_marks]) }}</span>
        @if ($quiz->time_limit_seconds)
            <span class="ds-chip ds-chip-gold">{{ __('app.student.min_limit', ['count' => (int) ceil($quiz->time_limit_seconds / 60)]) }}</span>
        @endif
        <span class="ds-chip ds-chip-green">{{ trans_choice('app.student.tries', $attempts->count(), ['count' => $attempts->count()]) }}</span>
    </div>

    <x-question-type-tags :types="$quiz->distinctQuestionTypes()" class="mt-3" />

    <div class="mt-8 space-y-3">
        @if ($inProgress)
            <a href="{{ route('student.quizzes.play', $quiz) }}" class="student-btn-primary">
                {{ __('app.student.continue_quiz') }}
            </a>
        @elseif ($attempts->isEmpty())
            <a href="{{ route('student.quizzes.play', ['quiz' => $quiz, 'start' => 1]) }}" class="student-btn-primary">
                {{ __('app.student.start_quiz') }}
            </a>
        @else
            <form method="POST" action="{{ route('student.quizzes.new-try', $quiz) }}">
                @csrf
                <button type="submit" class="student-btn-primary w-full">
                    {{ __('app.student.new_try') }}
                </button>
            </form>
        @endif
    </div>

    @if ($attempts->isNotEmpty())
        <h2 class="ds-text-heading mb-4 mt-10 text-xl font-bold">{{ __('app.student.your_tries') }}</h2>
        <div class="space-y-3">
            @foreach ($attempts as $attempt)
                <div class="student-card">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-base font-semibold text-[#4f4632]">{{ $attempt->created_at->format('M j, Y') }}</span>
                        <x-quiz-status-chip :status="$attempt->isInProgress() ? 'in_progress' : ($attempt->isGraded() ? 'graded' : 'pending')" />
                    </div>
                    @if ($attempt->isGraded())
                        <p class="mt-2 text-lg font-bold text-[#0d5c1a]">{{ __('app.student.score', ['mark' => $attempt->total_mark]) }}</p>
                    @endif
                    @if ($attempt->duration_seconds)
                        <p class="mt-1 text-base text-[#4f4632]">{{ __('app.student.time_seconds', ['seconds' => $attempt->duration_seconds]) }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
@endsection
