<section aria-labelledby="latest" class="min-w-0 lg:pt-1">
    <div class="mb-3 flex items-center justify-between">
        <h2 id="latest" class="text-heading font-semibold lg:text-subtitle">Transactions</h2>

        @if ($recent->isNotEmpty())
            <a href="{{ route('activity.index') }}"
                class="-my-2 -mr-2 inline-flex h-11 items-center rounded-sm px-2 text-sheet-muted-foreground hover:text-sheet-foreground">
                View all
            </a>
        @endif
    </div>

    @if ($recent->isNotEmpty())
        <x-money.transactions :transactions="$recent" />
    @else
        <x-ui.empty title="No transactions yet" icon="clock" class="pt-2 lg:pt-5">
            Add money to get started.
            <x-slot:action>
                <x-ui.button :href="route('funds.add', $here)" data-window="deposit">Add money</x-ui.button>
            </x-slot:action>
        </x-ui.empty>
    @endif
</section>
