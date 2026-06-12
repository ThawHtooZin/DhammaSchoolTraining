<div class="space-y-4">
    <div>
        <label class="ds-label">Title</label>
        <input name="title" value="{{ old('title', $week->title ?? '') }}" required class="ds-input mt-1">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="ds-label">Week number</label>
            <input type="number" name="week_number" value="{{ old('week_number', $week->week_number ?? '') }}" min="1" required class="ds-input mt-1">
            <p class="ds-text-subtle mt-1 text-xs">Unique. Used for unlock order (Week 1 = first week).</p>
        </div>
        <div>
            <label class="ds-label">Unlock after days</label>
            <input type="number" name="unlock_after_days" value="{{ old('unlock_after_days', $week->unlock_after_days ?? 0) }}" min="0" required class="ds-input mt-1">
            <p class="ds-text-subtle mt-1 text-xs">Days after student registration. Week 1 = 0, Week 2 = 7, etc.</p>
        </div>
    </div>
    <div>
        <label class="ds-label">Sort order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $week->sort_order ?? 0) }}" min="0" required class="ds-input mt-1">
        <p class="ds-text-subtle mt-1 text-xs">Display order on the student journey map.</p>
    </div>
    <div>
        <label class="ds-label">Description</label>
        <textarea name="description" rows="3" class="ds-input mt-1">{{ old('description', $week->description ?? '') }}</textarea>
    </div>
    <label class="flex items-center gap-2 text-sm text-[#3d5c42]">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $week->is_active ?? true)) class="rounded border-[#c8e6c9] text-[#1a7a2e] focus:ring-[#ffc107]">
        Active (visible on student journey)
    </label>
</div>
