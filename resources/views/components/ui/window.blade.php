{{-- The browser's own dialog: Escape closes it and the keyboard stays inside. --}}
@props(['id', 'title' => null, 'open' => false])

<dialog id="{{ $id }}" @if ($title) aria-labelledby="{{ $id }}-title" @endif
    @if ($open) data-open-now @endif {{ $attributes->class('window') }}>
    <div aria-hidden="true" class="mx-auto mb-4 h-1 w-10 rounded-full bg-sheet-border lg:hidden"></div>
    @if ($title)
        <div class="mb-3 flex items-center justify-between lg:mb-6">
            <h2 id="{{ $id }}-title" class="text-heading font-semibold lg:text-subtitle">{{ $title }}</h2>
            <button type="button" data-close aria-label="Close"
                class="hidden size-11 items-center justify-center rounded-full bg-sheet-muted transition-colors duration-150 hover:bg-sheet-raised-active lg:inline-flex">
                <x-heroicon-o-x-mark class="size-5" />
            </button>
        </div>
    @endif
    {{ $slot }}
</dialog>
