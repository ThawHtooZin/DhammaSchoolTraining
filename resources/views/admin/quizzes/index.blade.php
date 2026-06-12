@extends('layouts.staff')

@section('title', 'Quizzes — '.config('app.name'))

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="ds-text-heading text-xl font-semibold">Quizzes</h1>
        <a href="{{ route('manage.quizzes.create') }}" class="ds-btn-primary">Create quiz</a>
    </div>

    <div class="ds-table-wrap">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Week</th>
                    <th>Questions</th>
                    <th>Active</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($quizzes as $quiz)
                    <tr>
                        <td class="font-medium">{{ $quiz->title }}</td>
                        <td>
                            @if ($quiz->week)
                                Week {{ $quiz->week->week_number }}
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $quiz->questions_count }}</td>
                        <td>{{ $quiz->is_active ? 'Yes' : 'No' }}</td>
                        <td class="space-x-2 text-right">
                            <a href="{{ route('manage.quizzes.edit', $quiz) }}" class="font-medium text-[#1a7a2e] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('manage.quizzes.destroy', $quiz) }}" class="inline" onsubmit="return confirm('Delete quiz?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $quizzes->links() }}</div>
@endsection
