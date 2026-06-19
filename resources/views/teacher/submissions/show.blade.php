@extends('layouts.staff')

@section('title', __('app.teacher.grade_submission_title', ['app' => config('app.name')]))

@section('content')
    @php
        $quiz = $submission->quiz;
        $sortedAnswers = $submission->answers->sortBy(fn ($a) => $a->question->sort_order);
        $initialMarks = $sortedAnswers->mapWithKeys(fn ($a) => [
            $a->id => old('answers.'.$a->id.'.mark', $a->mark ?? 0),
        ])->all();
    @endphp

    <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
        <div>
            <x-staff-nav-trail
                :items="[
                    ['label' => __('app.teacher.grade'), 'url' => route('teacher.submissions.index')],
                    ['label' => $submission->user->username],
                    ['label' => $quiz->title],
                ]"
                :title="__('app.teacher.grade_submission')"
            />
            <p class="ds-text-muted mt-2 text-sm">
                {{ __('app.teacher.student_meta') }} {{ $submission->user->username }} ·
                {{ __('app.teacher.started') }} {{ $submission->started_at?->format('M j, g:i A') }}
                @if ($submission->completed_at)
                    · {{ __('app.teacher.completed') }} {{ $submission->completed_at->format('M j, g:i A') }}
                    · {{ __('app.teacher.duration') }} {{ $submission->duration_seconds }}s
                @endif
            </p>
        </div>
        <span class="ds-chip ds-chip-gold">
            {{ __('app.teacher.quiz_total_marks', ['marks' => $quiz->total_marks]) }}
        </span>
    </div>

    <div class="ds-panel mb-6">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-[#1a7a2e]">{{ __('app.teacher.quiz_details_readonly') }}</h2>
        <p class="ds-text-subtle mt-2 text-xs">{{ __('app.teacher.teachers_grade_only') }}</p>

        <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <dt class="ds-text-subtle font-medium">{{ __('app.admin.total_marks') }}</dt>
                <dd class="ds-text-heading mt-0.5 text-lg font-bold">{{ $quiz->total_marks }}</dd>
            </div>
            <div>
                <dt class="ds-text-subtle font-medium">{{ __('app.teacher.mark_per_question_max') }}</dt>
                <dd class="ds-text-heading mt-0.5 text-lg font-bold">{{ number_format($maxPerQuestion, 2) }}</dd>
            </div>
            <div>
                <dt class="ds-text-subtle font-medium">{{ __('app.admin.questions_heading') }}</dt>
                <dd class="mt-0.5 font-semibold">{{ $quiz->questions->count() }}</dd>
            </div>
            @if ($quiz->time_limit_seconds)
                <div>
                    <dt class="ds-text-subtle font-medium">{{ __('app.teacher.time_limit_label') }}</dt>
                    <dd class="mt-0.5 font-semibold">{{ gmdate('i:s', $quiz->time_limit_seconds) }}</dd>
                </div>
            @endif
            @if ($quiz->week)
                <div>
                    <dt class="ds-text-subtle font-medium">{{ __('app.admin.week_column') }}</dt>
                    <dd class="mt-0.5 font-semibold">{{ __('app.teacher.week_value', ['number' => $quiz->week->week_number, 'title' => $quiz->week->title]) }}</dd>
                </div>
            @endif
            <div>
                <dt class="ds-text-subtle font-medium">{{ __('app.teacher.question_types') }}</dt>
                <dd class="mt-1">
                    <x-question-type-tags :types="$quiz->distinctQuestionTypes()" />
                </dd>
            </div>
        </dl>

        @if ($quiz->description)
            <p class="ds-text-muted mt-4 text-sm">{{ $quiz->description }}</p>
        @endif
    </div>

    <form
        method="POST"
        action="{{ route('teacher.submissions.update', $submission) }}"
        class="space-y-6"
        x-data="teacherGradingForm({
            maxPerQuestion: @js((float) $maxPerQuestion),
            quizTotal: @js((float) $quiz->total_marks),
            marks: @js($initialMarks),
            maxPerQuestionErrorTemplate: @js(__('js.max_per_question')),
        })"
        @submit="if (!canSubmit()) { $event.preventDefault(); }"
    >
        @csrf
        @method('PUT')

        <div
            class="sticky top-16 z-10 rounded-xl border-2 px-4 py-3 text-sm"
            :class="isOverTotal() || hasQuestionErrors() ? 'border-red-300 bg-red-50 text-red-800' : 'border-[#c8e6c9] bg-white text-[#3d5c42]'"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span>
                    {{ __('app.teacher.running_total') }}
                    <strong x-text="formatMark(runningTotal)"></strong>
                    /
                    <span>{{ $quiz->total_marks }}</span>
                </span>
                <span x-show="!isOverTotal() && !hasQuestionErrors()" x-cloak>
                    {{ __('app.teacher.remaining') }} <strong x-text="formatMark(remainingTotal())"></strong>
                </span>
            </div>
            <p x-show="isOverTotal()" x-cloak class="mt-1 font-medium">
                {{ __('app.teacher.total_exceeds_max') }}
            </p>
            <p x-show="hasQuestionErrors() && !isOverTotal()" x-cloak class="mt-1 font-medium">
                {{ __('app.teacher.question_exceeds_max', ['max' => number_format($maxPerQuestion, 2)]) }}
            </p>
        </div>

        @foreach ($sortedAnswers as $answer)
            @php
                $question = $answer->question;
                $isRecording = $question->question_type === \App\Enums\QuestionType::Recording;
            @endphp
            <div class="ds-card p-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <p class="font-medium">{{ $question->question_text }}</p>
                    <span class="question-type-tag {{ $question->question_type->tagClass() }}">
                        <span aria-hidden="true">{{ $question->question_type->icon() }}</span>
                        {{ $question->question_type->label() }}
                    </span>
                </div>

                @if ($isRecording)
                    <p class="mt-2 text-xs font-semibold text-[#1a7a2e]">{{ __('app.teacher.speaking_grade_hint', ['max' => number_format($maxPerQuestion, 2)]) }}</p>
                @endif

                @if ($answer->audio_path)
                    <audio controls class="mt-3 w-full rounded-lg" src="{{ asset('storage/'.$answer->audio_path) }}"></audio>
                @elseif ($isRecording)
                    <p class="mt-2 text-sm text-amber-700">{{ __('app.teacher.no_recording') }}</p>
                @endif

                @if ($question->question_type === \App\Enums\QuestionType::MultipleChoice)
                    <div class="ds-text-muted mt-3 space-y-1 text-sm">
                        @foreach ($question->choices() as $index => $choice)
                            @php
                                $selected = in_array($index, $answer->selected_options ?? [], true);
                                $correct = in_array($index, $question->correctOptionIndexes(), true);
                            @endphp
                            <p @class([
                                'rounded px-2 py-1',
                                'bg-[#e8f5e9] font-medium text-[#0d5c1a]' => $selected && $correct,
                                'bg-red-50 font-medium text-red-800' => $selected && ! $correct,
                                'ds-text-subtle' => ! $selected,
                            ])>
                                {{ $choice }}
                                @if ($selected) {{ __('app.teacher.student_choice') }} @endif
                                @if ($correct) {{ __('app.teacher.correct_mark') }} @endif
                            </p>
                        @endforeach
                    </div>
                @elseif ($answer->selected_options)
                    <p class="ds-text-muted mt-2 text-sm">{{ __('app.teacher.selected') }} {{ implode(', ', $answer->selected_options) }}</p>
                @endif

                @if ($answer->is_auto_correct !== null)
                    <p class="ds-text-subtle mt-2 text-xs">
                        {{ __('app.teacher.auto_grade') }} {{ $answer->is_auto_correct ? __('app.teacher.auto_correct') : __('app.teacher.auto_incorrect') }}
                        @if ($answer->mark !== null)
                            {{ __('app.teacher.previous_mark', ['mark' => $answer->mark]) }}
                        @endif
                    </p>
                @endif

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="ds-label">
                            {{ __('app.teacher.mark') }}
                            <span class="font-normal ds-text-subtle">{{ __('app.teacher.mark_max', ['max' => number_format($maxPerQuestion, 2)]) }}</span>
                        </label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            :max="maxPerQuestion"
                            name="answers[{{ $answer->id }}][mark]"
                            value="{{ old('answers.'.$answer->id.'.mark', $answer->mark ?? 0) }}"
                            @input="onMarkInput({{ $answer->id }}, $event)"
                            @class([
                                'ds-input mt-1',
                                '!border-red-400' => $errors->has('answers.'.$answer->id.'.mark'),
                            ])
                        >
                        <p
                            x-show="questionMarkError({{ $answer->id }})"
                            x-cloak
                            x-text="questionMarkError({{ $answer->id }})"
                            class="mt-1 text-xs text-red-600"
                        ></p>
                        @error('answers.'.$answer->id.'.mark')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="ds-label">{{ __('app.teacher.feedback_question') }}</label>
                        <textarea name="answers[{{ $answer->id }}][teacher_feedback]" rows="2" class="ds-input mt-1">{{ old('answers.'.$answer->id.'.teacher_feedback', $answer->teacher_feedback) }}</textarea>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="ds-card p-4">
            <label class="ds-label">{{ __('app.teacher.feedback_overall') }}</label>
            <textarea name="teacher_feedback" rows="3" class="ds-input mt-1">{{ old('teacher_feedback', $submission->teacher_feedback) }}</textarea>
        </div>

        @error('total_mark')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

        <button
            type="submit"
            class="ds-btn-primary disabled:cursor-not-allowed disabled:opacity-50"
            :disabled="!canSubmit()"
        >
            {{ __('app.teacher.save_grading') }}
        </button>
    </form>
@endsection
