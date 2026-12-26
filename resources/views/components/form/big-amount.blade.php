{{-- The amount as the big number on the glow of a phone. It sits outside the form, so it names the form. --}}
@props(['form', 'label' => 'Amount'])

<label for="big-amount" class="sr-only">{{ $label }}</label>

<input id="big-amount" form="{{ $form }}" inputmode="decimal" autocomplete="off"
    x-on:input="type($event, true)" x-effect="show($el, true)"
    x-bind:class="size" x-bind:placeholder="pocket.symbol + '0'"
    {{ $attributes->class('w-full bg-transparent text-center outline-none placeholder:text-foreground/50') }}>
