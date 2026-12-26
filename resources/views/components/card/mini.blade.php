@props(['style', 'number'])

<span aria-hidden="true" data-style="{{ $style }}"
    {{ $attributes->class('account-card relative block h-9.5 w-14.5 shrink-0 rounded-sm text-label font-medium') }}>
    <x-ui.logo class="absolute right-1.5 top-1 h-2.5 text-(--mark)" />
    <span class="absolute bottom-1 left-1.5">{{ $number }}</span>
</span>
