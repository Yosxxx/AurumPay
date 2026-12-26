{{-- A small picture of the app, for the choices on the Appearance page. --}}
@props(['theme', 'menu' => null])

@php($bar = 'absolute left-2.5 h-1 w-11 rounded-full')

<span aria-hidden="true" class="relative block h-23 w-16 overflow-hidden rounded-sm">
    <span
        class="absolute inset-x-0 top-0 h-7.5 bg-linear-to-b from-(--glow-ink) via-(--bronze-deep) to-(--glow-gold)"></span>
    <span @class([
        'absolute inset-x-0 bottom-0 top-7.5',
        'bg-[#e9e9eb]' => $theme === 'light',
        'bg-[#141518]' => $theme === 'dark',
        'bg-linear-to-r from-[#141518] from-50% to-[#e9e9eb] to-50%' =>
            $theme === 'auto',
    ])></span>
    @foreach (['top-10', 'top-12.75', 'top-15.5'] as $top)
        <span @class([
            $bar,
            $top,
            'bg-[#c3c3c8]' => $theme === 'light',
            'bg-[#4a4a50]' => $theme === 'dark',
            'bg-[#8b8b91]' => $theme === 'auto',
        ])></span>
    @endforeach
    @if ($menu === 'floating')
        <span class="absolute bottom-1 left-1/2 h-2.75 w-9.5 -translate-x-1/2 rounded-full bg-[#6b6c74]"></span>
    @elseif ($menu === 'docked')
        <span class="absolute inset-x-0 bottom-0 h-3.5 rounded-t-md bg-[#6b6c74]"></span>
        <span class="absolute bottom-2 left-1/2 size-2.5 -translate-x-1/2 rotate-45 rounded-[2px] bg-primary"></span>
    @endif
</span>
