{{-- Three common amounts for the chosen currency. --}}
<div role="group" aria-label="Quick amounts" {{ $attributes->class('grid min-h-10 grid-cols-3 gap-2') }}>
    <template x-for="quick in pocket.quick" x-bind:key="quick">
        <button type="button" x-on:click="amount = String(quick)" x-bind:aria-pressed="amount === String(quick)"
            x-text="pocket.symbol + quick.toLocaleString('en-US')"
            class="h-10 rounded-full border border-sheet-border text-small font-semibold transition-colors duration-150 hover:bg-sheet-muted aria-pressed:border-[1.5px] aria-pressed:border-primary"></button>
    </template>
</div>
