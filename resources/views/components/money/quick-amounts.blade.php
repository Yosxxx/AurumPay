{{-- Three common amounts for the chosen currency. --}}
<div role="group" aria-label="Quick amounts" {{ $attributes->class('grid min-h-11 grid-cols-3 gap-2') }}>
    <template x-for="quick in pocket.quick" x-bind:key="quick">
        <button type="button" x-on:click="amount = String(quick)" x-bind:aria-pressed="amount === String(quick)"
            x-text="pocket.symbol + quick.toLocaleString('en-US')"
            class="h-11 rounded-full border-[1.5px] border-transparent bg-sheet-muted text-small font-semibold transition-colors duration-150 hover:bg-sheet-raised-active aria-pressed:border-primary"></button>
    </template>
</div>
