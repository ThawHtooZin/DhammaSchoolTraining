@extends('layouts.staff')

@section('title', 'Grade submission — '.config('app.name'))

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
                    ['label' => 'Grade', 'url' => route('teacher.submissions.index')],
                    ['label' => $submission->user->username],
                    ['label' => $quiz->title],
                ]"
                title="Grade submission"
            />
            <p class="ds-text-muted mt-2 text-sm">
                Student: {{ $submission->user->username }} ·
                Started: {{ $submission->started_at?->format('M j, g:i A') }}
                @if ($submission->completed_at)
                    · Completed: {{ $submission->completed_at->format('M j, g:i A') }}
                    · Duration: {{ $submission->duration_seconds }}s
                @endif
            </p>
        </div>
        <span class="ds-chip ds-chip-gold">
            Quiz total: {{ $quiz->total_marks }} marks
        </span>
    </div>

    <div class="ds-panel mb-6">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-[#1a7a2e]">Quiz details (read-only)</h2>
        <p class="ds-text-subtle mt-2 text-xs">Teachers grade submissions only — quiz content is managed by admins.</p>

        <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <dt class="ds-text-subtle font-medium">Total marks</dt>
                <dd class="ds-text-heading mt-0.5 text-lg font-bold">{{ $quiz->total_marks }}</dd>
            </div>
            <div>
                <dt class="ds-text-subtle font-medium">Mark per question (max)</dt>
                <dd class="ds-text-heading mt-0.5 text-lg font-bold">{{ number_format($maxPerQuestion, 2) }}</dd>
            </div>
            <div>
                <dt class="ds-text-subtle font-medium">Questions</dt>
                <dd class="mt-0.5 font-semibold">{{ $quiz->questions->count() }}</dd>
            </div>
            @if ($quiz->time_limit_seconds)
                <div>
                    <dt class="ds-text-subtle font-medium">Time limit</dt>
                    <dd class="mt-0.5 font-semibold">{{ gmdate('i:s', $quiz->time_limit_seconds) }}</dd>
                </div>
            @endif
            @if ($quiz->week)
                <div>
                    <dt class="ds-text-subtle font-medium">Week</dt>
                    <dd class="mt-0.5 font-semibold">Week {{ $quiz->week->week_number }} — {{ $quiz->week->title }}</dd>
                </div>
            @endif
            <div>
                <dt class="ds-text-subtle font-medium">Question types</dt>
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
                    Running total:
                    <strong x-text="formatMark(runningTotal)"></strong>
                    /
                    <span>{{ $quiz->total_marks }}</span>
                </span>
                <span x-show="!isOverTotal() && !hasQuestionErrors()" x-cloak>
                    Remaining: <strong x-text="formatMark(remainingTotal())"></strong>
                </span>
            </div>
            <p x-show="isOverTotal()" x-cloak class="mt-1 font-medium">
                Total exceeds the quiz maximum. Lower one or more marks before saving.
            </p>
            <p x-show="hasQuestionErrors() && !isOverTotal()" x-cloak class="mt-1 font-medium">
                One or more questions exceed the per-question maximum of {{ number_format($maxPerQuestion, 2) }}.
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
                    <p class="mt-2 text-xs font-semibold text-[#1a7a2e]">Speaking answer — grade out of {{ number_format($maxPerQuestion, 2) }} marks max.</p>
                @endif

                @if ($answer->audio_path)
                    <audio controls class="mt-3 w-full rounded-lg" src="{{ asset('storage/'.$answer->audio_path) }}"></audio>
                @elseif ($isRecording)
                    <p class="mt-2 text-sm text-amber-700">No recording uploaded for this question.</p>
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
                                @if ($selected) (student choice) @endif
                                @if ($correct) ✓ correct @endif
                            </p>
                        @endforeach
                    </div>
                @elseif ($answer->selected_options)
                    <p class="ds-text-muted mt-2 text-sm">Selected: {{ implode(', ', $answer->selected_options) }}</p>
                @endif

                @if ($answer->is_auto_correct !== null)
                    <p class="ds-text-subtle mt-2 text-xs">
                        Auto-grade: {{ $answer->is_auto_correct ? 'Correct' : 'Incorrect' }}
                        @if ($answer->mark !== null)
                            · Previous mark: {{ $answer->mark }}
                        @endif
                    </p>
                @endif

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="ds-label">
                            Mark
                            <span class="font-normal ds-text-subtle">(max {{ number_format($maxPerQuestion, 2) }})</span>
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
                        <label class="ds-label">Feedback for this question</label>
                        <textarea name="answers[{{ $answer->id }}][teacher_feedback]" rows="2" class="ds-input mt-1">{{ old('answers.'.$answer->id.'.teacher_feedback', $answer->teacher_feedback) }}</textarea>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="ds-card p-4">
            <label class="ds-label">Overall teacher feedback</label>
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
            Save grading
        </button>
    </form>
@endsection
