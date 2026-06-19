@extends('layouts.staff')

@section('title', __('app.admin.create_user_title', ['app' => config('app.name')]))

@section('content')
    <x-staff-nav-trail :items="[
        ['label' => __('app.admin.users'), 'url' => route('admin.users.index')],
        ['label' => __('app.admin.create_user')],
    ]" />

    <form method="POST" action="{{ route('admin.users.store') }}" class="ds-card max-w-lg p-6">
        @csrf
        @include('admin.users._form')
        <button type="submit" class="ds-btn-primary mt-6">{{ __('app.common.save') }}</button>
    </form>
@endsection
