{{-- A small picture of the app, for the choices on the Appearance page. --}}
@props(['theme', 'menu' => null])

@php($bar = 'absolute left-2.5 h-1 w-11 rounded-full')

<span aria-hidden="true" class="relative block h-23 w-16 overflow-hidden rounded-sm">
    <span
        class="absolute inset-x-0 top-0 h-7.5 bg-linear-to-b from-(--glow-ink) via-(--bronze-deep) to-(--glow-gold)"></span>
    <span @class([
        'absolute inset-x-0 bottom-0 top-7.5',
        'bg-[#f2f2f7]' => $theme === 'light',
        'bg-[#111113]' => $theme === 'dark',
        'bg-linear-to-r from-[#111113] from-50% to-[#f2f2f7] to-50%' =>
            $theme === 'auto',
    ])></span>
    @foreach (['top-10', 'top-12.75', 'top-15.5'] as $top)
        <span @class([
            $bar,
            $top,
            'bg-[#d2d2d7]' => $theme === 'light',
            'bg-[#424245]' => $theme === 'dark',
            'bg-[#86868b]' => $theme === 'auto',
        ])></span>
    @endforeach
    @if ($menu === 'floating')
        <span class="absolute bottom-1 left-1/2 h-2.75 w-9.5 -translate-x-1/2 rounded-full bg-[#6e6e73]"></span>
    @elseif ($menu === 'docked')
        <span class="absolute inset-x-0 bottom-0 h-3.5 rounded-t-md bg-[#6e6e73]"></span>
        <span class="absolute bottom-2 left-1/2 size-2.5 -translate-x-1/2 rotate-45 rounded-[2px] bg-primary"></span>
    @endif
</span>
