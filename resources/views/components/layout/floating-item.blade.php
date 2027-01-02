{{-- An icon in the floating phone menu. --}}
@props(['label', 'icon', 'href', 'isActive', 'isScan'])

@php
    // The active icon is filled. The filled clock and dots look wrong at this size: the clock gets thicker lines.
    $isFilled = $isActive && !in_array($icon, ['ellipsis-horizontal', 'clock']);
    $isThick = $isActive && $icon === 'clock';
@endphp

<a href="{{ $href }}" aria-label="{{ $label }}" @if ($isActive) aria-current="page" @endif
    @class([
        'flex h-12 w-13 items-center justify-center rounded-full transition-colors duration-150',
        match (true) {
            $isScan => 'bg-primary text-primary-foreground',
            $isActive => 'bg-sheet-foreground/14 text-sheet-foreground',
            default => 'text-sheet-muted-foreground hover:text-sheet-foreground',
        },
    ])>
    <x-dynamic-component :component="($isFilled ? 'heroicon-s-' : 'heroicon-o-') . $icon" @class(['size-6', 'stroke-[2.2]' => $isThick]) />
</a>
