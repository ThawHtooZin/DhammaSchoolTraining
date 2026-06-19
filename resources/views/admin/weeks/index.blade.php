@extends('layouts.staff')

@section('title', __('app.admin.weeks_title', ['app' => config('app.name')]))

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="ds-text-heading text-xl font-semibold">{{ __('app.admin.weeks') }}</h1>
        <a href="{{ route('admin.weeks.create') }}" class="ds-btn-primary">{{ __('app.admin.create_week') }}</a>
    </div>

    <p class="ds-text-muted mb-4 text-sm">
        {{ __('app.admin.weeks_help') }}
    </p>

    <div class="ds-table-wrap">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>{{ __('app.common.title') }}</th>
                    <th>{{ __('app.admin.week_number') }}</th>
                    <th>{{ __('app.admin.unlock_days') }}</th>
                    <th>{{ __('app.admin.quizzes') }}</th>
                    <th>{{ __('app.common.active') }}</th>
                    <th class="text-right">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($weeks as $week)
                    <tr>
                        <td class="font-medium">{{ $week->title }}</td>
                        <td>{{ $week->week_number }}</td>
                        <td>{{ $week->unlock_after_days }}</td>
                        <td>{{ $week->quizzes_count }}</td>
                        <td>{{ $week->is_active ? __('app.common.yes') : __('app.common.no') }}</td>
                        <td class="space-x-2 text-right">
                            <a href="{{ route('admin.weeks.edit', $week) }}" class="font-medium text-[#1a7a2e] hover:underline">{{ __('app.common.edit') }}</a>
                            <form method="POST" action="{{ route('admin.weeks.destroy', $week) }}" class="inline" onsubmit="return confirm(@js(__('app.admin.delete_week_confirm')))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">{{ __('app.common.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="ds-text-subtle px-4 py-8 text-center">{{ __('app.admin.no_weeks_yet') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $weeks->links() }}</div>
@endsection
