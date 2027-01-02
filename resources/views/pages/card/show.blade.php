@php
    use App\Enums\Currency;
    use App\Support\LocalTime;
    use App\Support\Money;

    $user = auth()->user();
@endphp

<x-layout.page title="Your card" :back="route('dashboard.overview')" menu glow="keeps-height min-h-74 [--d:58%] lg:min-h-87">
    <x-slot:right>
        <a href="{{ route('card.style') }}" aria-label="Change card style"
            class="-mr-3 inline-flex size-11 items-center justify-center rounded-full">
            <x-heroicon-o-swatch class="size-5.5" />
        </a>
    </x-slot:right>
    <x-slot:top>
        <h1 class="sr-only">Your card</h1>
    </x-slot:top>

    {{-- A phone swipes between the two cards. A tablet shows a grid of 2 by 2, and a big screen puts the details on the right. --}}
    <div class="lg:grid lg:grid-cols-[608px_minmax(0,500px)] lg:justify-between lg:gap-10">
        <div class="-mt-52 lg:-mt-56">
            <ul data-cards tabindex="0" aria-label="Your card and your QR code"
                class="flex gap-6.5 max-sm:-mx-5 max-sm:-mb-7 max-sm:snap-x max-sm:snap-mandatory max-sm:overflow-x-auto max-sm:px-[calc(50%-6.25rem)] max-sm:pb-10 [scrollbar-width:none] sm:grid sm:grid-cols-2 sm:gap-6 lg:flex lg:gap-8">
                <li class="shrink-0 snap-center">
                    <x-card.account :$user />
                </li>
                <li id="code" class="shrink-0 snap-center">
                    <x-card.qr :$user />
                </li>
            </ul>
            <div aria-hidden="true" class="flex items-center justify-center gap-2 sm:hidden">
                @foreach (['card', 'code'] as $one)
                    <span data-for-card="{{ $one }}"
                        class="h-1.5 w-5.5 rounded-full bg-sheet-foreground transition-all duration-200 data-off:w-1.5 data-off:bg-sheet-border"></span>
                @endforeach
            </div>
            <p class="mt-5 hidden text-sheet-muted-foreground lg:block">Let someone scan the code to pay you.</p>
        </div>

        <div class="max-sm:grid sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-6 lg:mt-0 lg:block">
            <div data-for-card="card"
                class="transition-opacity duration-200 max-sm:col-start-1 max-sm:row-start-1 max-sm:data-off:invisible max-sm:data-off:opacity-0 lg:pt-7">
                <p class="mt-5 text-center text-title sm:mt-0 sm:text-left lg:text-amount-m">
                    {{ $user->pocket(Currency::BASE)->formatted() }}
                    </p>
                <h2 class="mt-4 font-semibold lg:mt-6 lg:text-lead">Account info</h2>
                <dl class="group-list mt-2">
                    <x-ui.info-row label="Name">{{ $user->name }}</x-ui.info-row>
                    <x-ui.info-row label="Account number" :copy="$user->account_number">
                        {{ Money::account($user->account_number) }}
                    </x-ui.info-row>
                    <x-ui.info-row label="Member since">{{ LocalTime::format($user->created_at, 'F Y') }}</x-ui.info-row>
                </dl>
                <div class="mt-6 hidden gap-3 lg:grid xl:grid-cols-2">
                    <x-ui.button variant="ink" data-copy="{{ $user->account_number }}">
                        <span data-label aria-live="polite">Copy account number</span>
                    </x-ui.button>
                    <x-ui.button variant="outline" :href="route('dashboard.qrscan')">Scan a code</x-ui.button>
                    <x-ui.button variant="outline" :href="route('card.style')" class="xl:col-span-2">
                        Change card style
                    </x-ui.button>
                </div>
            </div>
            <div data-for-card="code" data-off
                class="text-center transition-opacity duration-200 max-sm:col-start-1 max-sm:row-start-1 max-sm:data-off:invisible max-sm:data-off:opacity-0 sm:text-left lg:hidden">
                <p class="mt-6 text-lead font-semibold sm:mt-2">Let someone scan this to pay you</p>
                <p class="mt-1 text-sheet-muted-foreground">It holds your account number and nothing else.</p>
                <x-ui.button variant="ink" data-copy="{{ $user->account_number }}" class="mt-5 w-full">
                    <span data-label aria-live="polite">Copy account number</span>
                </x-ui.button>
            </div>
        </div>
    </div>
</x-layout.page>
