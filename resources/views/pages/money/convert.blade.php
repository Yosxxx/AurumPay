@php
    use App\Enums\Currency;
    use App\Support\FormOptions;

    $user = auth()->user();
    $pockets = $user->sortedPockets();
    $currencies = collect(Currency::cases());
    $isLocked = $errors->has('pin_locked');

    // What was chosen before an error, unless both sides would then be the same.
    $start = Currency::from(FormOptions::oldPocket($user, 'from', $from));
    $goal = Currency::tryFrom(FormOptions::oldText('to')) ?? $to;
    if ($goal === $start) {
        $goal = $to !== $start ? $to : $from;
    }

    $options = [
        'rates' => $rates,
        'pockets' => FormOptions::pockets($user),
        'currencies' => $currencies->mapWithKeys(fn($currency) => [$currency->value => $currency->forScript()]),
        'currency' => $start->value,
        'to' => $goal->value,
        'amount' => FormOptions::oldText('amount'),
    ];
    $goalPocket = $user->pocket($goal);
@endphp

<x-layout.page title="Convert" heading="Convert" :back="route('dashboard.overview')"
    glow="min-h-71 [--d:71%] lg:min-h-87 lg:[--d:76%]" x-data="convertForm({{ Js::from($options) }})">
    <x-slot:top>
        <h1 class="sr-only">Convert</h1>
        <div class="mt-8.5 text-center lg:mt-16 lg:text-left">
            @if ($rates)
                <p x-text="resultText" x-bind:class="resultSize" class="text-amount-l lg:text-amount-xl!">
                    {{ $goal->format(0) }}
                </p>
                <p x-text="`for ${total}`" class="mt-0.5 text-lead font-medium lg:mt-2.5 lg:text-subtitle">
                    for {{ $start->format(0) }}
                </p>
            @else
                <p x-text="total" x-bind:class="size" class="text-amount-l lg:text-amount-xl!">
                    {{ $start->format(0) }}
                </p>
                <p x-text="`to ${target.plural}`" class="mt-0.5 text-lead font-medium lg:mt-2.5 lg:text-subtitle">
                    to {{ $goal->plural() }}
                </p>
            @endif
        </div>
    </x-slot:top>

    <div class="lg:grid lg:grid-cols-[minmax(0,600px)_minmax(0,480px)] lg:justify-between lg:gap-12 lg:pt-4">
        <form action="{{ route('convert.post') }}" method="POST" novalidate x-on:submit="submit($event)">
            @csrf
            <x-form.key />
            <input type="hidden" name="from" x-bind:value="currency">
            <input type="hidden" name="to" x-bind:value="to">
            <input type="hidden" name="amount" x-bind:value="amount">
            <input type="hidden" name="rate" x-bind:value="rate">

            @include('pages.money.convert.currencies')

            @if ($rates)
                @include('pages.money.convert.confirm')
            @else
                <x-ui.notice title="No exchange rate right now" class="mt-3.5">
                    Our rates are too old. Try again later.
                </x-ui.notice>
                <x-ui.button variant="ink" :href="route('convert.view')" class="mt-4 w-full lg:w-60">Try again</x-ui.button>
            @endif
        </form>

        <section aria-labelledby="pockets" class="hidden lg:block">
            <h2 id="pockets" class="mb-2 text-heading font-semibold">Your pockets</h2>
            <ul class="group-list">
                @foreach ($pockets as $pocket)
                    <li class="flex h-17 items-center gap-3">
                        <x-pocket.row :currency="$pocket->currency" :amount="$pocket->balance" />
                    </li>
                @endforeach
            </ul>
            <x-ui.button variant="outline" :href="route('pockets.index')" class="mt-4 w-full">Open a pocket</x-ui.button>
        </section>
    </div>

    <x-pocket.picker id="convert-from" title="Convert from" :currencies="$pockets->pluck('currency')"
        pick="chooseFrom(code)" chosen="currency" />
    <x-pocket.picker id="convert-to" title="Convert to" :$currencies pick="chooseTo(code)" chosen="to" />
</x-layout.page>
