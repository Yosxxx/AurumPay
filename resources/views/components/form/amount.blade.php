{{-- The amount as a normal field. Needs a form script that has `pocket`, `type` and `show`. --}}
@props(['id', 'currency'])

<div>
    <label for="{{ $id }}" class="mb-2 block text-small font-medium">
        Amount in <span x-text="pocket.plural">{{ $currency->plural() }}</span>
    </label>

    <input id="{{ $id }}" inputmode="decimal" autocomplete="off" placeholder="0" aria-describedby="{{ $id }}-help"
        x-on:input="type($event)" x-effect="show($el)"
        class="h-13 w-full rounded-md bg-sheet-muted px-4 text-input outline-hidden placeholder:text-sheet-muted-foreground">

    <div id="{{ $id }}-help" class="mt-2 text-small text-sheet-muted-foreground">
        {{ $slot }}
    </div>
</div>
