@props(['label', 'copy' => null])

<div {{ $attributes->class('flex min-h-11 items-center gap-4') }}>
    <dt class="w-31 shrink-0 text-sheet-muted-foreground">{{ $label }}</dt>
    <dd class="flex min-w-0 items-center gap-3 font-medium">
        <span class="min-w-0 break-words">{{ $slot }}</span>
        @if ($copy)
            <button type="button" data-copy="{{ $copy }}" aria-label="Copy {{ Str::lower($label) }}"
                class="-my-1 inline-flex size-11 shrink-0 items-center justify-center rounded-full transition-colors duration-150 hover:bg-sheet-muted">
                <x-heroicon-o-clipboard-document class="size-4.5" data-before />
                <x-heroicon-o-check class="hidden size-4.5 text-sheet-success" data-after />
            </button>
        @endif
    </dd>
</div>
