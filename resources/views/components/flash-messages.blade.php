@if ($errors->any())
    <div class="ds-flash-error mb-4">
        <p class="font-semibold">{{ __('app.common.fix_errors') }}</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success') || session('error'))
    <div class="mb-4 space-y-2">
        @if (session('success'))
            <div class="ds-flash-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="ds-flash-error">
                {{ session('error') }}
            </div>
        @endif
    </div>
@endif
