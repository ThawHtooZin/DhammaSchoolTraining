@extends('layouts.staff')

@section('title', 'Create user — '.config('app.name'))

@section('content')
    <x-staff-nav-trail :items="[
        ['label' => 'Users', 'url' => route('admin.users.index')],
        ['label' => 'Create user'],
    ]" />

    <form method="POST" action="{{ route('admin.users.store') }}" class="ds-card max-w-lg p-6">
        @csrf
        @include('admin.users._form')
        <button type="submit" class="ds-btn-primary mt-6">Save</button>
    </form>
@endsection
