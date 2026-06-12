@extends('layouts.staff')

@section('title', 'Create week — '.config('app.name'))

@section('content')
    <x-staff-nav-trail :items="[
        ['label' => 'Weeks', 'url' => route('admin.weeks.index')],
        ['label' => 'Create week'],
    ]" />

    <form method="POST" action="{{ route('admin.weeks.store') }}" class="ds-card max-w-2xl p-6">
        @csrf
        @include('admin.weeks._form')
        <button type="submit" class="ds-btn-primary mt-6">Save week</button>
    </form>
@endsection
