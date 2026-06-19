@extends('layouts.staff')

@section('title', __('app.admin.edit_user_title', ['app' => config('app.name')]))

@section('content')
    <x-staff-nav-trail :items="[
        ['label' => __('app.admin.users'), 'url' => route('admin.users.index')],
        ['label' => $user->username],
    ]" />

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="ds-card max-w-lg p-6">
        @csrf
        @method('PUT')
        @include('admin.users._form')
        <button type="submit" class="ds-btn-primary mt-6">{{ __('app.common.update') }}</button>
    </form>
@endsection
