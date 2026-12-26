{{-- The top of every page on a phone: a way back, a small title, and up to two buttons. --}}
@props(['heading' => null, 'back' => null])

<header
    class="no-print grid h-11 shrink-0 grid-cols-[1fr_auto_1fr] items-center gap-3 [view-transition-name:phone-header] lg:hidden">
    <div class="flex">
        @isset($left)
            {{ $left }}
        @elseif ($back)
            <a href="{{ $back }}" aria-label="Back"
                class="-ml-3 inline-flex size-11 items-center justify-center rounded-full">
                <x-heroicon-o-arrow-left class="size-5.5" />
            </a>
        @endisset
    </div>
    <span class="text-input font-semibold">{{ $heading }}</span>
    <div class="flex items-center justify-end gap-3">{{ $slot }}</div>
</header>
