<div class="space-y-4">
    <div>
        <label class="ds-label">{{ __('app.common.title') }}</label>
        <input name="title" value="{{ old('title', $week->title ?? '') }}" required class="ds-input mt-1">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="ds-label">{{ __('app.admin.week_number') }}</label>
            <input type="number" name="week_number" value="{{ old('week_number', $week->week_number ?? '') }}" min="1" required class="ds-input mt-1">
            <p class="ds-text-subtle mt-1 text-xs">{{ __('app.admin.week_number_hint') }}</p>
        </div>
        <div>
            <label class="ds-label">{{ __('app.admin.unlock_days') }}</label>
            <input type="number" name="unlock_after_days" value="{{ old('unlock_after_days', $week->unlock_after_days ?? 0) }}" min="0" required class="ds-input mt-1">
            <p class="ds-text-subtle mt-1 text-xs">{{ __('app.admin.unlock_days_hint') }}</p>
        </div>
    </div>
    <div>
        <label class="ds-label">{{ __('app.admin.sort_order') }}</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $week->sort_order ?? 0) }}" min="0" required class="ds-input mt-1">
        <p class="ds-text-subtle mt-1 text-xs">{{ __('app.admin.sort_order_hint') }}</p>
    </div>
    <div>
        <label class="ds-label">{{ __('app.common.description') }}</label>
        <textarea name="description" rows="3" class="ds-input mt-1">{{ old('description', $week->description ?? '') }}</textarea>
    </div>
    <label class="flex items-center gap-2 text-sm text-[#3d5c42]">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $week->is_active ?? true)) class="rounded border-[#c8e6c9] text-[#1a7a2e] focus:ring-[#ffc107]">
        {{ __('app.admin.active_on_journey') }}
    </label>
</div>
