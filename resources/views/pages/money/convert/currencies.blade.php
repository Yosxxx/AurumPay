{{-- The two halves of the converter, with the button that swaps them in between. --}}
<div class="relative space-y-2">
    <x-pocket.choice label="From" window="convert-from" value="currency" :currencies="$pockets->pluck('currency')"
        :selected="$start">
        <input inputmode="decimal" autocomplete="off" aria-label="Amount to convert" placeholder="0"
            x-on:input="type($event)" x-effect="show($el)"
            class="h-7.5 w-full bg-transparent text-right text-subtitle outline-none placeholder:text-sheet-muted-foreground">
        <span class="text-small text-sheet-muted-foreground" x-text="`You have ${have}`">
            You have {{ $user->pocket($start)->formatted() }}
        </span>
    </x-pocket.choice>

    <button type="button" aria-label="Swap the two currencies" x-on:click="swap()" x-bind:disabled="!canSwap"
        class="absolute left-1/2 top-1/2 z-10 inline-flex size-11 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border-3 border-sheet bg-sheet-foreground text-sheet">
        <x-heroicon-o-arrows-up-down class="size-4.5 stroke-2" />
    </button>

    <x-pocket.choice label="To" window="convert-to" value="to" :$currencies :selected="$goal">
        <output class="max-w-full truncate text-subtitle" x-text="rate ? resultNumber : '–'">
            {{ $rates ? $goal->number(0) : '–' }}
        </output>
        <span class="text-small text-sheet-muted-foreground" x-text="targetHave">
            {{ $goalPocket ? 'You have ' . $goalPocket->formatted() : 'Opens a new pocket' }}
        </span>
    </x-pocket.choice>
</div>
