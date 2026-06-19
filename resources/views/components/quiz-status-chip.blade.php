@props(['status'])

@php
    $statusKey = match ($status) {
        'in_progress', 'In progress' => 'in_progress',
        'pending', 'Pending' => 'pending',
        'graded', 'Graded' => 'graded',
        default => null,
    };

    $classes = match ($statusKey) {
        'in_progress' => 'bg-[#fff9e6] text-[#785900] border-[#ffc107]',
        'pending' => 'bg-[#e8f5e9] text-[#0d5c1a] border-[#c8e6c9]',
        'graded' => 'bg-[#c8e6c9] text-[#0d5c1a] border-[#1a7a2e]',
        default => 'bg-[#f5faf6] text-[#3d5c42] border-[#c8e6c9]',
    };

    $label = $statusKey ? __('app.status.'.$statusKey) : $status;
@endphp

<span {{ $attributes->merge(['class' => "inline-flex shrink-0 rounded-full border-2 px-3 py-1 text-sm font-bold $classes"]) }}>
    {{ $label }}
</span>
