@props(['href' => null])

<a href="{{ $href ?? route('home') }}"
    {{ $attributes->class('inline-flex shrink-0 items-center gap-3 rounded-sm py-2 text-lead font-semibold text-foreground') }}>
    <x-ui.logo class="h-4.5 text-primary" /> AurumPay
</a>
