@php
    use App\Enums\Currency;
    use App\Support\FormOptions;

    $user = auth()->user();
    $canPick = $user->pockets->count() > 1;
    $isLocked = $errors->has('pin_locked');

    // After an error, start on the step that has it.
    $step = match (true) {
        $errors->has('account_number') => 1,
        $errors->hasAny(['amount', 'notes']) => 2,
        $errors->any() => 3,
        default => null,
    };

    $options = [
        'lookup' => ['url' => route('recipients.verify'), 'token' => csrf_token()],
        'people' => $people->map->forScript(),
        'pockets' => FormOptions::pockets($user),
        'currency' => FormOptions::oldPocket($user, 'currency', $currency),
        'account' => preg_replace('/\D/', '', FormOptions::oldText('account_number', $account)),
        'amount' => FormOptions::oldText('amount'),
        'notes' => FormOptions::oldText('notes'),
        'step' => $step,
    ];

    // The same words the scripts write later, so nothing moves while the page loads.
    $start = Currency::from($options['currency']);
    $balance = $user->pocket($start)->formatted();
@endphp

{{-- The same form in two shapes: three steps on a phone, everything at once on a big screen. --}}
<x-layout.page title="Send money" heading="Send money" x-data="sendForm({{ Js::from($options) }})"
    glow="min-h-51 [--d:61%] lg:min-h-87 lg:[--d:76%]" glow-bind="{ 'max-lg:min-h-90': step !== 1 }">
    <x-slot:left>
        <button type="button" aria-label="Back" x-on:click="back(@js(route('dashboard.overview')))"
            class="-ml-3 inline-flex size-11 items-center justify-center rounded-full">
            <x-heroicon-o-arrow-left class="size-5.5" />
        </button>
    </x-slot:left>

    <x-slot:right>
        <span class="text-small text-foreground/80" aria-live="polite"><span x-text="step">1</span> of 3</span>
    </x-slot:right>

    <x-slot:top>
        @include('pages.money.send.headline')
    </x-slot:top>

    <form id="send" action="{{ route('transfer.post') }}" method="POST" novalidate x-on:submit="submit($event)"
        class="lg:grid lg:grid-cols-[minmax(0,480px)_minmax(0,600px)] lg:justify-between lg:gap-12 lg:pt-4">
        @csrf
        <x-form.key />
        <input type="hidden" name="account_number" x-bind:value="account">
        <input type="hidden" name="currency" x-bind:value="currency">
        <input type="hidden" name="amount" x-bind:value="amount">

        <section aria-label="Who is it for?" x-bind:class="{ 'max-lg:hidden': step !== 1 }">
            @include('pages.money.send.who')
        </section>

        <section aria-label="How much?" class="max-lg:hidden" x-bind:class="{ 'max-lg:hidden': step === 1 }">
            <h2 class="mb-4 hidden text-heading font-semibold lg:block">How much?</h2>

            <div x-bind:class="{ 'max-lg:hidden': step !== 2 }">
                <x-money.not-enough class="mb-3" />
            </div>
            @error('amount')
                <x-form.error class="mb-4" x-show="!missing">{{ $message }}</x-form.error>
            @enderror
            @error('idempotency_key')
                <x-form.error class="mb-4">Something went wrong with this form. Try again.</x-form.error>
            @enderror

            <div x-bind:class="{ 'max-lg:hidden': step !== 2 }">
                @include('pages.money.send.how-much')
            </div>
            <div class="max-lg:hidden lg:mt-5 lg:border-t lg:pt-3" x-bind:class="{ 'max-lg:hidden': step !== 3 }">
                @include('pages.money.send.check')
            </div>
        </section>
    </form>

    <x-pocket.picker id="send-pocket" title="Send from" :currencies="$user->sortedPockets()->pluck('currency')"
        pick="currency = code; amount = ''" chosen="currency" />
</x-layout.page>
