@props(['status'])

@php
    $classes = match ($status) {
        'In progress' => 'bg-[#fff9e6] text-[#785900] border-[#ffc107]',
        'Pending' => 'bg-[#e8f5e9] text-[#0d5c1a] border-[#c8e6c9]',
        'Graded' => 'bg-[#c8e6c9] text-[#0d5c1a] border-[#1a7a2e]',
        default => 'bg-[#f5faf6] text-[#3d5c42] border-[#c8e6c9]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex shrink-0 rounded-full border-2 px-3 py-1 text-sm font-bold $classes"]) }}>
    {{ $status }}
</span>
