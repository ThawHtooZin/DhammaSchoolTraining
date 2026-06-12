@extends('layouts.staff')

@section('title', 'By student — '.config('app.name'))

@section('content')
    <x-staff-nav-trail
        class="mb-4"
        :items="[
            ['label' => 'Students'],
        ]"
        title="Submissions by student"
    />

    <div class="space-y-6">
        @forelse ($students as $student)
            <section class="ds-card p-4">
                <h2 class="ds-text-heading font-semibold">{{ $student->username }}</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($student->submissions as $submission)
                        <li class="ds-card-muted flex items-center justify-between px-3 py-2">
                            <span>{{ $submission->quiz->title }} — {{ $submission->created_at->format('M j, Y') }}</span>
                            <a href="{{ route('teacher.submissions.show', $submission) }}" class="font-medium text-[#1a7a2e] hover:underline">View</a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <p class="ds-text-muted text-sm">No student submissions yet.</p>
        @endforelse
    </div>
@endsection
