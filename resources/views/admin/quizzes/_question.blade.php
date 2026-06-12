@php
    $qi = $qi ?? 0;
    $question = array_merge([
        'question_text' => '',
        'question_type' => 'recording',
        'choices' => ['', ''],
        'correct_option_indexes' => [],
    ], $question ?? []);
    $choices = $question['choices'] ?? ['', ''];
    if (count($choices) < 2) {
        $choices = array_pad($choices, 2, '');
    }
    $correctIndexes = $question['correct_option_indexes'] ?? [];
    $correctIndex = is_array($correctIndexes) && count($correctIndexes) > 0 ? (int) $correctIndexes[0] : null;
    $isMc = ($question['question_type'] ?? 'recording') === 'multiple_choice';
@endphp

<div data-question class="ds-card-muted mb-4 p-4">
    <div class="mb-2 flex justify-between">
        <span class="ds-label" data-question-label>Question {{ is_numeric($qi) ? (int) $qi + 1 : '' }}</span>
        <button type="button" data-remove-question class="text-sm text-red-600 {{ ($hideRemove ?? false) ? 'hidden' : '' }}">Remove</button>
    </div>

    <textarea
        name="questions[{{ $qi }}][question_text]"
        rows="2"
        required
        class="ds-input"
        placeholder="Question text"
    >{{ old("questions.$qi.question_text", $question['question_text'] ?? '') }}</textarea>
    @error("questions.$qi.question_text")
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

    <select
        name="questions[{{ $qi }}][question_type]"
        data-question-type
        class="ds-input mt-2"
    >
        <option value="recording" @selected(old("questions.$qi.question_type", $question['question_type'] ?? 'recording') === 'recording')>Recording (Speak)</option>
        <option value="multiple_choice" @selected(old("questions.$qi.question_type", $question['question_type'] ?? '') === 'multiple_choice')>Multiple choice (Choose)</option>
    </select>

    <div data-mc-section class="mt-3 {{ $isMc ? '' : 'hidden' }}">
        <div data-choices-list class="space-y-2">
            @foreach ($choices as $ci => $choice)
                <div data-choice class="flex items-center gap-2">
                    <input
                        type="text"
                        name="questions[{{ $qi }}][choices][{{ $ci }}]"
                        value="{{ old("questions.$qi.choices.$ci", $choice) }}"
                        class="ds-input flex-1"
                        placeholder="Choice"
                        @disabled(! $isMc)
                    >
                    <label class="flex items-center gap-1 text-xs whitespace-nowrap text-[#3d5c42]">
                        <input
                            type="radio"
                            name="questions[{{ $qi }}][correct_option_index]"
                            value="{{ $ci }}"
                            data-correct-option
                            class="text-[#1a7a2e] focus:ring-[#ffc107]"
                            @checked((string) old("questions.$qi.correct_option_index", $correctIndex) === (string) $ci)
                            @disabled(! $isMc)
                        >
                        Correct
                    </label>
                </div>
            @endforeach
        </div>
        <button type="button" data-add-choice class="mt-2 text-xs font-medium text-[#1a7a2e] hover:underline">+ Add choice</button>
        @error("questions.$qi.choices")
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
        @error("questions.$qi.correct_option_indexes")
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
