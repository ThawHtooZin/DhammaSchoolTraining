@extends('layouts.staff')

@section('title', __('app.admin.quizzes_title', ['app' => config('app.name')]))

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="ds-text-heading text-xl font-semibold">{{ __('app.admin.quizzes') }}</h1>
        <a href="{{ route('manage.quizzes.create') }}" class="ds-btn-primary">{{ __('app.admin.create_quiz') }}</a>
    </div>

    <div class="ds-table-wrap">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>{{ __('app.common.title') }}</th>
                    <th>{{ __('app.admin.week_column') }}</th>
                    <th>{{ __('app.admin.questions_heading') }}</th>
                    <th>{{ __('app.common.active') }}</th>
                    <th class="text-right">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($quizzes as $quiz)
                    <tr>
                        <td class="font-medium">{{ $quiz->title }}</td>
                        <td>
                            @if ($quiz->week)
                                {{ __('app.admin.week_number_short', ['number' => $quiz->week->week_number]) }}
                            @else
                                {{ __('app.common.dash') }}
                            @endif
                        </td>
                        <td>{{ $quiz->questions_count }}</td>
                        <td>{{ $quiz->is_active ? __('app.common.yes') : __('app.common.no') }}</td>
                        <td class="space-x-2 text-right">
                            <a href="{{ route('manage.quizzes.edit', $quiz) }}" class="font-medium text-[#1a7a2e] hover:underline">{{ __('app.common.edit') }}</a>
                            <form method="POST" action="{{ route('manage.quizzes.destroy', $quiz) }}" class="inline" onsubmit="return confirm(@js(__('app.admin.delete_quiz_confirm')))">
                                @csrf @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">{{ __('app.common.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $quizzes->links() }}</div>
@endsection
