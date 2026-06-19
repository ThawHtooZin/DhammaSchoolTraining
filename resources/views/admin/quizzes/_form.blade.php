@php
    $defaultQuestion = [
        'question_text' => '',
        'question_type' => 'recording',
        'choices' => ['', ''],
        'correct_option_indexes' => [],
    ];

    $initialQuestions = old('questions', isset($quiz) ? $quiz->questions->map(fn ($q) => [
        'question_text' => $q->question_text,
        'question_type' => $q->question_type->value,
        'choices' => $q->choices() ?: ['', ''],
        'correct_option_indexes' => $q->correctOptionIndexes(),
    ])->values()->all() : [$defaultQuestion]);

    $initialQuestions = collect($initialQuestions)->map(fn ($q) => array_merge($defaultQuestion, $q))->values()->all();
@endphp

<div data-quiz-form>
    <div class="space-y-4">
        <div>
            <label class="ds-label">{{ __('app.common.title') }}</label>
            <input name="title" value="{{ old('title', $quiz->title ?? '') }}" required class="ds-input mt-1">
            @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="ds-label">{{ __('app.common.description') }}</label>
            <textarea name="description" rows="3" class="ds-input mt-1">{{ old('description', $quiz->description ?? '') }}</textarea>
            @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="ds-label">{{ __('app.admin.total_marks') }}</label>
                <input type="number" name="total_marks" value="{{ old('total_marks', $quiz->total_marks ?? 10) }}" min="1" required class="ds-input mt-1">
                @error('total_marks')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="ds-label">{{ __('app.admin.mark_per_question') }}</label>
                <input type="number" step="0.01" name="mark_per_question" value="{{ old('mark_per_question', $quiz->mark_per_question ?? '') }}" class="ds-input mt-1">
                @error('mark_per_question')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="ds-label">{{ __('app.admin.time_limit_seconds') }}</label>
            <input type="number" name="time_limit_seconds" value="{{ old('time_limit_seconds', $quiz->time_limit_seconds ?? '') }}" min="1" placeholder="{{ __('app.admin.time_limit_placeholder') }}" class="ds-input mt-1 max-w-xs">
            <p class="ds-text-subtle mt-1 text-xs">{!! __('app.admin.time_limit_hint') !!}</p>
            @error('time_limit_seconds')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-[#3d5c42]">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $quiz->is_active ?? true)) class="rounded border-[#c8e6c9] text-[#1a7a2e] focus:ring-[#ffc107]">
            {{ __('app.admin.active_for_students') }}
        </label>
    </div>

    <div class="mt-8">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="ds-text-heading font-semibold">{{ __('app.admin.questions_heading') }}</h2>
            <button type="button" data-add-question class="text-sm font-medium text-[#1a7a2e] hover:underline">{{ __('app.admin.add_question') }}</button>
        </div>

        @error('questions')<p class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror

        <div data-questions-list>
            @foreach ($initialQuestions as $qi => $question)
                @include('admin.quizzes._question', [
                    'qi' => $qi,
                    'question' => $question,
                    'hideRemove' => count($initialQuestions) <= 1,
                ])
            @endforeach
        </div>

        <template data-question-template>
            @include('admin.quizzes._question', ['qi' => '__INDEX__', 'question' => $defaultQuestion])
        </template>
    </div>

    <button type="submit" class="ds-btn-primary mt-6">{{ __('app.admin.save_quiz') }}</button>
</div>
