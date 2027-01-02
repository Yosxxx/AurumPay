@php($base = App\Enums\Currency::BASE)

<x-layout.page title="Pockets" heading="Pockets" :back="route('dashboard.more')" menu glow="min-h-62 [--d:65%] lg:min-h-87 lg:[--d:76%]">
    <x-slot:top>
        <h1 class="sr-only">Pockets</h1>
        @if ($total !== null)
            <div class="mt-6 flex flex-col lg:mt-16 lg:flex-col-reverse">
                <p class="text-foreground/80 lg:mt-2.5 lg:text-subtitle lg:font-medium lg:text-foreground">
                    <span class="lg:hidden">All pockets, in {{ $base->plural() }}</span>
                    <span class="hidden lg:inline">in all your pockets</span>
                </p>
                @php($text = $base->format($total))
                <p class="{{ mb_strlen($text) > 14 ? 'text-title lg:text-amount-m' : 'text-amount-s lg:text-amount-xl' }}">
                    {{ $text }}
                </p>
            </div>
        @else
            <p class="mt-6 text-title font-semibold lg:mt-15 lg:text-amount-m">Your money</p>
            <p class="mt-1 text-foreground/80">No total right now, because there’s no recent exchange rate.</p>
        @endif
    </x-slot:top>

    <div class="lg:grid lg:grid-cols-[minmax(0,600px)_minmax(0,480px)] lg:justify-between lg:gap-12 lg:pt-4">
        <section aria-label="Your pockets">
            <h2 class="mb-2 hidden text-heading font-semibold lg:block">Your pockets</h2>
            <ul class="group-list">
                @foreach ($pockets as $pocket)
                    <li>
                        <a href="{{ route('dashboard.overview', ['pocket' => $pocket->currency->value]) }}" class="row h-17">
                            <x-pocket.row :currency="$pocket->currency" :amount="$pocket->balance" />
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-3.5 grid gap-2.5">
                <x-ui.button variant="ink" :href="route('convert.view')" class="lg:w-70">Convert</x-ui.button>
                @if ($closed->isNotEmpty())
                    <x-ui.button variant="outline" :href="route('pockets.create')" class="lg:hidden">Open a pocket</x-ui.button>
                @endif
            </div>
        </section>

        @if ($closed->isNotEmpty())
            <section aria-labelledby="open" class="hidden lg:block">
                <h2 id="open" class="mb-2 text-heading font-semibold">Open a pocket</h2>
                <x-pocket.closed :currencies="$closed" />
            </section>
        @endif
    </div>
</x-layout.page>
