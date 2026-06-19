@extends('layouts.staff')

@section('title', __('app.admin.edit_week_title', ['app' => config('app.name')]))

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <x-staff-nav-trail
                :items="[
                    ['label' => __('app.admin.weeks'), 'url' => route('admin.weeks.index')],
                    ['label' => $week->title],
                ]"
                :title="__('app.admin.edit_week')"
            />
            <p class="ds-text-muted mt-1 text-sm">{{ trans_choice('app.admin.quizzes_assigned', $weekQuizzes->count(), ['count' => $weekQuizzes->count()]) }}</p>
        </div>
        <a href="{{ route('manage.quizzes.create') }}" class="ds-btn-secondary">
            {{ __('app.admin.create_new_quiz') }}
        </a>
    </div>

    <div class="grid gap-6 xl:grid-cols-12">
        <div class="xl:col-span-4">
            <form method="POST" action="{{ route('admin.weeks.update', $week) }}" class="ds-card p-6 xl:sticky xl:top-24">
                @csrf
                @method('PUT')
                @include('admin.weeks._form')
                <button type="submit" class="ds-btn-primary mt-6 w-full">
                    {{ __('app.admin.save_week_details') }}
                </button>
            </form>
        </div>

        <div
            class="xl:col-span-8"
            x-data="weekQuizManager({
                quizzes: @js($weekQuizzes),
                availableQuizzes: @js($availableQuizzes),
                assignUrl: @js(route('admin.weeks.quizzes.store', $week)),
                reorderUrl: @js(route('admin.weeks.quizzes.reorder', $week)),
                removeUrlTemplate: @js(route('admin.weeks.quizzes.destroy', [$week, '__QUIZ__'])),
            })"
        >
            <div class="ds-card p-4 sm:p-6">
                <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="ds-text-heading text-lg font-semibold">{{ __('app.admin.quizzes_in_week') }}</h2>
                        <p class="ds-text-muted mt-1 text-sm">{{ __('app.admin.quizzes_in_week_help') }}</p>
                    </div>
                    <span
                        x-show="saving"
                        x-cloak
                        class="ds-chip ds-chip-green text-xs"
                    >{{ __('app.admin.saving_order') }}</span>
                </div>

                <div
                    x-show="feedback"
                    x-cloak
                    x-text="feedback"
                    class="mb-4 rounded-lg px-3 py-2 text-sm"
                    :class="feedbackType === 'error' ? 'ds-flash-error' : 'ds-flash-success'"
                ></div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <select
                        x-model="selectedQuizId"
                        class="ds-input min-h-11 flex-1"
                    >
                        <option value="">{{ __('app.admin.choose_quiz_to_add') }}</option>
                        <template x-for="quiz in availableQuizzes" :key="quiz.id">
                            <option :value="quiz.id" x-text="quiz.title"></option>
                        </template>
                    </select>
                    <button
                        type="button"
                        @click="addQuiz()"
                        :disabled="!selectedQuizId"
                        class="ds-btn-primary disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{ __('app.admin.add_to_week') }}
                    </button>
                </div>

                <p x-show="availableQuizzes.length === 0 && quizzes.length > 0" x-cloak class="ds-text-subtle mt-2 text-xs">
                    {{ __('app.admin.all_quizzes_assigned') }}
                </p>

                <div class="mt-6">
                    @if ($weekQuizzes->isNotEmpty())
                        <ul class="space-y-2" x-show="!initialized">
                            @foreach ($weekQuizzes as $index => $quiz)
                                <li class="ds-card-muted flex items-center gap-3 px-3 py-3 sm:px-4">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#1a7a2e] text-sm font-semibold text-[#ffc107] shadow-sm">{{ $index + 1 }}</span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-medium">{{ $quiz['title'] }}</p>
                                        <p class="ds-text-subtle text-xs">
                                            {{ trans_choice('app.student.questions_meta', $quiz['questions_count'], ['count' => $quiz['questions_count']]) }}
                                            {{ __('app.admin.time_limit') }}
                                            @if ($quiz['time_limit_seconds'])
                                                {{ gmdate('i:s', $quiz['time_limit_seconds']) }}
                                            @else
                                                {{ __('app.common.dash') }}
                                            @endif
                                        </p>
                                    </div>
                                    <a href="{{ $quiz['edit_url'] }}" class="text-sm font-medium text-[#1a7a2e] hover:underline">{{ __('app.common.edit') }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="rounded-xl border-2 border-dashed border-[#c8e6c9] bg-[#f5faf6] p-8 text-center text-sm ds-text-subtle" x-show="!initialized">
                            {{ __('app.admin.no_quizzes_yet') }}
                        </div>
                    @endif

                    <div x-show="initialized" x-cloak>
                        <template x-if="quizzes.length === 0">
                            <div class="rounded-xl border-2 border-dashed border-[#c8e6c9] bg-[#f5faf6] p-8 text-center text-sm ds-text-subtle">
                                {{ __('app.admin.no_quizzes_yet') }}
                            </div>
                        </template>

                        <ul class="space-y-2" x-show="quizzes.length > 0">
                            <template x-for="(quiz, index) in quizzes" :key="quiz.id">
                                <li
                                    draggable="true"
                                    @dragstart="dragStart(index)"
                                    @dragover="dragOver($event, index)"
                                    @dragend="dragEnd()"
                                    class="ds-card-muted flex cursor-grab items-center gap-3 px-3 py-3 active:cursor-grabbing sm:px-4"
                                    :class="{ 'opacity-60 ring-2 ring-[#1a7a2e]': dragIndex === index }"
                                >
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#1a7a2e] text-sm font-semibold text-[#ffc107] shadow-sm" x-text="index + 1"></span>

                                    <span class="hidden shrink-0 text-[#c8e6c9] sm:block" aria-hidden="true">
                                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-8a2 2 0 1 0-.001-4.001A2 2 0 0 0 13 6zm0 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"/></svg>
                                    </span>

                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-medium" x-text="quiz.title"></p>
                                        <p class="ds-text-subtle text-xs">
                                            <span x-text="formatQuestionsCount(quiz.questions_count)"></span>
                                            · {{ __('app.admin.time_limit') }} <span x-text="formatTime(quiz.time_limit_seconds)"></span>
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-1 sm:hidden">
                                        <button type="button" @click="moveUp(index)" :disabled="index === 0" class="rounded p-1 text-[#1a7a2e] disabled:opacity-30" aria-label="{{ __('app.admin.move_up') }}">↑</button>
                                        <button type="button" @click="moveDown(index)" :disabled="index === quizzes.length - 1" class="rounded p-1 text-[#1a7a2e] disabled:opacity-30" aria-label="{{ __('app.admin.move_down') }}">↓</button>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-2">
                                        <a :href="quiz.edit_url" class="hidden text-sm font-medium text-[#1a7a2e] hover:underline sm:inline">{{ __('app.common.edit') }}</a>
                                        <button
                                            type="button"
                                            @click="removeQuiz(quiz.id)"
                                            class="text-sm font-medium text-red-600 hover:underline"
                                        >
                                            {{ __('app.common.remove') }}
                                        </button>
                                    </div>
                                </li>
                            </template>
                        </ul>

                        <p x-show="quizzes.length > 0" class="ds-text-subtle mt-3 text-xs">
                            {{ __('app.admin.drag_to_reorder') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
