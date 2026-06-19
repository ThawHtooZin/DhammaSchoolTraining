@extends('layouts.staff')

@section('title', __('app.admin.users_title', ['app' => config('app.name')]))

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="ds-text-heading text-xl font-semibold">{{ __('app.admin.users') }}</h1>
        <a href="{{ route('admin.users.create') }}" class="ds-btn-primary">{{ __('app.admin.create_user') }}</a>
    </div>

    <div class="ds-table-wrap">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>{{ __('app.auth.username') }}</th>
                    <th>{{ __('app.admin.role') }}</th>
                    <th class="text-right">{{ __('app.common.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->username }}</td>
                        <td>{{ __('app.enums.role_'.$user->role->value) }}</td>
                        <td class="space-x-2 text-right">
                            <a href="{{ route('admin.users.edit', $user) }}" class="font-medium text-[#1a7a2e] hover:underline">{{ __('app.common.edit') }}</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm(@js(__('app.admin.delete_user_confirm')))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">{{ __('app.common.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
