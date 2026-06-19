@extends('layouts.staff')

@section('title', __('app.admin.create_week_title', ['app' => config('app.name')]))

@section('content')
    <x-staff-nav-trail :items="[
        ['label' => __('app.admin.weeks'), 'url' => route('admin.weeks.index')],
        ['label' => __('app.admin.create_week')],
    ]" />

    <form method="POST" action="{{ route('admin.weeks.store') }}" class="ds-card max-w-2xl p-6">
        @csrf
        @include('admin.weeks._form')
        <button type="submit" class="ds-btn-primary mt-6">{{ __('app.admin.save_week') }}</button>
    </form>
@endsection
