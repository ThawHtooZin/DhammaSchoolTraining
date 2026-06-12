@extends('layouts.staff')

@section('title', 'Edit quiz — '.config('app.name'))

@section('content')
    <x-staff-nav-trail
        class="mb-4"
        :items="[
            ['label' => 'Quizzes', 'url' => route('manage.quizzes.index')],
            ['label' => $quiz->title],
        ]"
        title="Edit quiz"
    />
    <form method="POST" action="{{ route('manage.quizzes.update', $quiz) }}" class="ds-card p-6">
        @csrf
        @method('PUT')
        @include('admin.quizzes._form', ['quiz' => $quiz])
    </form>
@endsection
