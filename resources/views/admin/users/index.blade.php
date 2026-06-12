@extends('layouts.staff')

@section('title', 'Users — '.config('app.name'))

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="ds-text-heading text-xl font-semibold">Users</h1>
        <a href="{{ route('admin.users.create') }}" class="ds-btn-primary">Create user</a>
    </div>

    <div class="ds-table-wrap">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->username }}</td>
                        <td class="capitalize">{{ $user->role->value }}</td>
                        <td class="space-x-2 text-right">
                            <a href="{{ route('admin.users.edit', $user) }}" class="font-medium text-[#1a7a2e] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Delete this user?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
