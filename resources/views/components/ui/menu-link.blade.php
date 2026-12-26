{{-- A row in a list that leads to another page: an icon, a name and an arrow. --}}
@props(['label', 'icon', 'detail' => null])

<li>
    <a {{ $attributes->class('row h-16.5') }}>
        <span aria-hidden="true" class="square">
            <x-dynamic-component :component="'heroicon-o-' . $icon" class="size-5" />
        </span>

        <span class="flex min-w-0 grow flex-col gap-px pl-1">
            <span @class(['font-medium', 'text-input' => !$detail])>{{ $label }}</span>
            @if ($detail)
                <span class="text-small text-sheet-muted-foreground">{{ $detail }}</span>
            @endif
        </span>

        <x-heroicon-o-chevron-right class="size-4.5 text-sheet-muted-foreground" />
    </a>
</li>
