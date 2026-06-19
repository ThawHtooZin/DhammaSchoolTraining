@extends('layouts.staff')

@section('title', __('app.admin.edit_quiz_title', ['app' => config('app.name')]))

@section('content')
    <x-staff-nav-trail
        class="mb-4"
        :items="[
            ['label' => __('app.admin.quizzes'), 'url' => route('manage.quizzes.index')],
            ['label' => $quiz->title],
        ]"
        :title="__('app.admin.edit_quiz')"
    />
    <form method="POST" action="{{ route('manage.quizzes.update', $quiz) }}" class="ds-card p-6">
        @csrf
        @method('PUT')
        @include('admin.quizzes._form', ['quiz' => $quiz])
    </form>
@endsection
