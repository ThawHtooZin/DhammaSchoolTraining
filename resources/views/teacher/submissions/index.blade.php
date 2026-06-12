@extends('layouts.staff')

@section('title', 'Submissions — '.config('app.name'))

@section('content')
    <h1 class="ds-text-heading mb-4 text-xl font-semibold">Submissions</h1>

    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        @foreach (['ready' => 'Ready to grade', 'in_progress' => 'In progress', 'graded' => 'Graded', 'all' => 'All'] as $key => $label)
            <a
                href="{{ route('teacher.submissions.index', ['filter' => $key]) }}"
                class="ds-filter-pill {{ $filter === $key ? 'ds-filter-pill--active' : 'ds-filter-pill--inactive' }}"
            >{{ $label }}</a>
        @endforeach
    </div>

    <div class="ds-table-wrap">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Quiz</th>
                    <th>Status</th>
                    <th class="text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($submissions as $submission)
                    <tr>
                        <td>{{ $submission->user->username }}</td>
                        <td>{{ $submission->quiz->title }}</td>
                        <td>
                            @if ($submission->isInProgress())
                                In progress
                            @elseif ($submission->isGraded())
                                Graded
                            @else
                                Pending
                            @endif
                        </td>
                        <td class="text-right">
                            @if (! $submission->isInProgress())
                                <a href="{{ route('teacher.submissions.show', $submission) }}" class="font-medium text-[#1a7a2e] hover:underline">Grade</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="ds-text-subtle px-4 py-6 text-center">No submissions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $submissions->links() }}</div>
@endsection
