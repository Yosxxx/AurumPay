{{--
    One half of the converter: which currency on the left, how much on the right.

    window    the window to pick another currency in
    value     the name of the script value that holds the chosen code
    selected  the currency that is chosen when the page loads
--}}
@props(['label', 'window', 'value', 'currencies', 'selected'])

<div class="flex h-23 items-center gap-3 rounded-xl bg-sheet-card px-4">
    <div class="flex flex-col gap-1">
        <span class="text-small text-sheet-muted-foreground">{{ $label }}</span>

        <button type="button" data-open="{{ $window }}"
            class="-mx-2 -my-1 inline-flex h-11 items-center gap-2 rounded-full px-2 text-input font-semibold">
            @foreach ($currencies as $currency)
                <x-pocket.flag :$currency class="size-6.5" x-show="{{ $value }} === '{{ $currency->value }}'"
                    :x-cloak="$currency !== $selected" />
            @endforeach
            <span x-text="{{ $value }}">{{ $selected->value }}</span>
            <x-heroicon-o-chevron-down class="size-4 stroke-2" />
        </button>
    </div>

    <div class="flex min-w-0 grow flex-col items-end gap-1">
        {{ $slot }}
    </div>
</div>
