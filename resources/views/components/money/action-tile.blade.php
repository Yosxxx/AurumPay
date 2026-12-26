{{-- One of the tiles below the balance. A link, or a button when it opens a window. --}}
@props(['label', 'icon', 'href' => null])

@php
    $tile = [
        'flex h-21 w-25 shrink-0 flex-col justify-between rounded-md bg-tile p-3 lg:h-24 lg:w-full',
        'text-left text-label font-semibold uppercase text-tile-foreground',
        'transition-opacity duration-150 hover:opacity-85',
    ];
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @else type="button" @endif {{ $attributes->class($tile) }}>
    <span aria-hidden="true"
        class="inline-flex size-6 items-center justify-center rounded-sm bg-tile-icon text-tile-icon-foreground">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="size-4 stroke-2" />
    </span>
    {{ $label }}
</{{ $tag }}>
