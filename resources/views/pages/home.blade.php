@php
    $user = auth()->user();
    $currency = $pocket->currency;
    $here = ['pocket' => $currency->value];

    // Home has two forms in windows. An error opens the one it belongs to.
    $failedForm = $errors->any() ? old('type') : null;
@endphp

<x-layout.page title="Home" menu fade glow="min-h-92.5 [--d:59%] lg:min-h-115 lg:[--d:60%]">
    <x-slot:left>
        <a href="{{ route('dashboard.overview') }}" aria-label="AurumPay, home" class="-m-2.5 rounded-lg p-2.5">
            <x-ui.logo class="h-5.75 text-primary" />
        </a>
    </x-slot:left>

    <x-slot:right>
        <a href="{{ route('activity.index', ['find' => 1]) }}" aria-label="Search your history"
            class="inline-flex size-11 items-center justify-center rounded-full border border-foreground/18 bg-foreground/6">
            <x-heroicon-o-magnifying-glass class="size-5" />
        </a>
        <x-layout.account-button :href="route('dashboard.more')" />
    </x-slot:right>

    <x-slot:top>
        <h1 class="sr-only">Home</h1>
        <x-pocket.tabs :pockets="$user->sortedPockets()" :active="$pocket" class="mt-5 lg:mt-9 lg:max-w-[calc(100%-336px)]" />
        @include('pages.home.balance')
        @include('pages.home.actions')
    </x-slot:top>

    <div class="lg:grid lg:grid-cols-[minmax(0,760px)_288px] lg:justify-between lg:gap-12">
        @include('pages.home.latest')
        @include('pages.home.your-card')
    </div>

    @include('pages.home.more-window')

    <x-ui.window id="deposit" title="Add money" :open="$failedForm === 'deposit'">
        <x-money.funds-form type="deposit" :$currency in-window />
    </x-ui.window>

    <x-ui.window id="withdraw" title="Withdraw" :open="$failedForm === 'withdraw'">
        <x-money.funds-form type="withdraw" :$currency in-window />
    </x-ui.window>
</x-layout.page>
