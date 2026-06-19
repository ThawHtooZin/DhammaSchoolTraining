<div class="space-y-4">
    <div>
        <label class="ds-label">{{ __('app.auth.username') }}</label>
        <input name="username" value="{{ old('username', $user->username ?? '') }}" required class="ds-input mt-1">
        @error('username')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="ds-label">{{ __('app.auth.password') }}</label>
        <input type="password" name="password" {{ isset($user) ? '' : 'required' }} class="ds-input mt-1">
        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="ds-label">{{ __('app.admin.confirm_password') }}</label>
        <input type="password" name="password_confirmation" class="ds-input mt-1">
    </div>
    <div>
        <label class="ds-label">{{ __('app.admin.role') }}</label>
        <select name="role" class="ds-input mt-1">
            @foreach (\App\Enums\UserRole::cases() as $role)
                <option value="{{ $role->value }}" @selected(old('role', $user->role->value ?? '') === $role->value)>{{ __('app.enums.role_'.$role->value) }}</option>
            @endforeach
        </select>
    </div>
</div>
