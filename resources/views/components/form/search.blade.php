@props(['label', 'value' => '', 'placeholder' => null])

<div class="relative flex h-11 w-full items-center">
    <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-4 size-4.5 text-foreground/80" />
    {{-- It looks the same while someone types: the cursor is enough here. 16px text on touch screens, or iOS zooms in. --}}
    <input type="search" name="search" value="{{ $value }}" aria-label="{{ $label }}"
        placeholder="{{ $placeholder ?? $label }}" autocomplete="off" enterkeyhint="search" maxlength="100"
        {{ $attributes->class('scheme-dark h-full w-full rounded-full border border-foreground/18 bg-foreground/6 outline-hidden pl-11.5 pr-4 text-input text-foreground placeholder:text-foreground/80 lg:text-body') }}>
</div>
