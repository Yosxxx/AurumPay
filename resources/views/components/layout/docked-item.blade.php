{{-- An icon with its name in the docked phone menu. Scan is a gold diamond that stands out above the bar. --}}
@props(['label', 'icon', 'href', 'isActive', 'isScan'])

<a href="{{ $href }}" @if ($isActive) aria-current="page" @endif
    @class([
        'relative flex h-14 max-w-20 grow basis-0 flex-col items-center justify-between rounded-lg pb-1 pt-0.5 text-label',
        $isActive || $isScan
            ? 'font-semibold text-sheet-foreground'
            : 'font-medium text-sheet-muted-foreground',
    ])>
    @if ($isScan)
        <span class="absolute -top-9 flex size-14.5 items-center justify-center text-primary-foreground">
            <svg viewBox="0 0 57 57" aria-hidden="true"
                class="absolute inset-0 size-full fill-primary drop-shadow-[0_6px_8px_rgb(0_0_0/0.25)]">
                <path
                    d="m41.5 6.5 9 9c8.667 8.667 8.667 17.333 0 26l-9 9c-8.667 8.667-17.333 8.667-26 0l-9-9c-8.667-8.667-8.667-17.333 0-26l9-9c8.667-8.667 17.333-8.667 26 0" />
            </svg>
            <x-heroicon-o-viewfinder-circle class="relative size-7" />
        </span>
        <span class="size-6"></span>
    @else
        <x-dynamic-component :component="($isActive ? 'heroicon-s-' : 'heroicon-o-') . $icon" class="size-6" />
    @endif
    {{ $label }}
</a>
