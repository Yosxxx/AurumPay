<x-layout.page title="Open a pocket" :back="route('pockets.index')" glow="min-h-51 [--d:61%] lg:min-h-65 lg:[--d:71%]">
    <x-slot:top>
        <h1 class="mt-6 text-title font-semibold lg:mt-13 lg:text-amount-m">Open a pocket</h1>
    </x-slot:top>

    <div class="lg:max-w-120">
        @if ($closed->isNotEmpty())
            <x-pocket.closed :currencies="$closed" />
        @else
            <x-ui.empty title="Every pocket is open" icon="wallet" class="pt-15">
                You have a pocket for each currency.
                <x-slot:action>
                    <x-ui.button variant="ink" :href="route('pockets.index')">See your pockets</x-ui.button>
                </x-slot:action>
            </x-ui.empty>
        @endif
    </div>
</x-layout.page>
