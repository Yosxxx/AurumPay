{{-- gold: the main action. ink: the strongest neutral one. outline: a quiet grey one, beside another button. dark: the same on the gold part of the glow. danger: something that cannot be undone. --}}
@props(['variant' => 'gold', 'size' => 'md', 'href' => null, 'type' => 'button'])

@php
    $classes = [
        'inline-flex shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-full text-body font-semibold transition-colors duration-150 disabled:opacity-40',
        $size === 'sm' ? 'h-11 px-5.5' : 'h-13 px-6',
        match ($variant) {
            'ink' => 'bg-sheet-foreground text-sheet hover:bg-sheet-foreground/85 disabled:hover:bg-sheet-foreground',
            'light' => 'bg-foreground text-background hover:bg-foreground/85',
            'outline' => 'bg-sheet-muted text-sheet-foreground hover:bg-sheet-raised-active',
            'danger' => 'bg-sheet-destructive text-sheet hover:bg-sheet-destructive/85',
            'dark' => 'bg-background/12 text-background hover:bg-background/20',
            default
                => 'bg-primary text-primary-foreground hover:bg-[color-mix(in_oklab,var(--primary)_88%,black)] disabled:hover:bg-primary',
        },
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
