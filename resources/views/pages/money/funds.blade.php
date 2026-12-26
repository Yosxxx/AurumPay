@php
    $title = $type === 'withdraw' ? 'Withdraw' : 'Add money';
    $balance = auth()->user()->pocket($currency)->formatted();
@endphp

<x-layout.page :$title :heading="$title" :back="route('dashboard.overview', ['pocket' => $currency->value])"
    glow="min-h-90 [--d:62%] lg:min-h-65 lg:[--d:71%]"
    x-data="{{ App\Support\FormOptions::funds(auth()->user(), $type, $currency) }}">
    <x-slot:top>
        {{-- Phone --}}
        <div class="mt-13 text-center lg:hidden">
            <x-form.big-amount :form="$type . '-form'" autofocus class="text-amount-m" />
            <p class="mt-2" x-text="`You have ${have}`">You have {{ $balance }}</p>
        </div>

        {{-- Big screens --}}
        <h1 class="mt-14 hidden text-amount-m font-semibold lg:block">{{ $title }}</h1>
    </x-slot:top>

    <div class="lg:max-w-120">
        <x-money.funds-form :$type :$currency />
    </div>
</x-layout.page>
