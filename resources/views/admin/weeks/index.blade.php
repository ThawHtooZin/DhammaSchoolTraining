@extends('layouts.staff')

@section('title', 'Weeks — '.config('app.name'))

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="ds-text-heading text-xl font-semibold">Weeks</h1>
        <a href="{{ route('admin.weeks.create') }}" class="ds-btn-primary">Create week</a>
    </div>

    <p class="ds-text-muted mb-4 text-sm">
        Weeks control the student journey map. Open a week to add quizzes and drag to reorder.
    </p>

    <div class="ds-table-wrap">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Week #</th>
                    <th>Unlock (days)</th>
                    <th>Quizzes</th>
                    <th>Active</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($weeks as $week)
                    <tr>
                        <td class="font-medium">{{ $week->title }}</td>
                        <td>{{ $week->week_number }}</td>
                        <td>{{ $week->unlock_after_days }}</td>
                        <td>{{ $week->quizzes_count }}</td>
                        <td>{{ $week->is_active ? 'Yes' : 'No' }}</td>
                        <td class="space-x-2 text-right">
                            <a href="{{ route('admin.weeks.edit', $week) }}" class="font-medium text-[#1a7a2e] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.weeks.destroy', $week) }}" class="inline" onsubmit="return confirm('Delete this week? Linked quizzes will be unassigned.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="ds-text-subtle px-4 py-8 text-center">No weeks yet. Create one to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $weeks->links() }}</div>
@endsection
