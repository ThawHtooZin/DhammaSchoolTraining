@extends('layouts.staff')

@section('title', __('app.admin.create_quiz_title', ['app' => config('app.name')]))

@section('content')
    <x-staff-nav-trail
        class="mb-4"
        :items="[
            ['label' => __('app.admin.quizzes'), 'url' => route('manage.quizzes.index')],
            ['label' => __('app.admin.create_quiz')],
        ]"
        :title="__('app.admin.create_quiz')"
    />
    <form method="POST" action="{{ route('manage.quizzes.store') }}" class="ds-card p-6">
        @csrf
        @include('admin.quizzes._form')
    </form>
@endsection
