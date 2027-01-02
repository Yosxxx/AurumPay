{{-- "Ayu Lestari is saved." It stays 4 seconds, and longer while the pointer is on it. --}}
@props(['above' => false])

@if (session('success'))
    <div role="status" x-data="toast" x-show="open" x-transition.opacity x-on:mouseenter="stay()" x-on:mouseleave="leaveSoon()"
        @class([
            'no-print glass fixed [view-transition-name:toast] inset-x-5 z-30 mx-auto flex max-w-100 items-center justify-between gap-4 rounded-xl py-2 pl-5 pr-2 font-medium lg:bottom-6 lg:left-auto lg:right-6 lg:mx-0',
            $above ? 'bottom-28' : 'bottom-6',
        ])>
        {{ session('success') }}
        <button type="button" aria-label="Close" x-on:click="open = false"
            class="inline-flex size-11 shrink-0 items-center justify-center rounded-full hover:bg-sheet-foreground/10">
            <x-heroicon-o-x-mark class="size-5" />
        </button>
    </div>
@endif
