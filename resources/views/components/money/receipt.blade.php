{{-- What happened with one amount: a payment, demo money, or a conversion. --}}
@props(['title', 'amount', 'meaning'])

<x-layout.page :$title :back="route('activity.index')" glow="min-h-90 [--d:70%] lg:min-h-87 lg:[--d:82%]">
    <x-slot:top>
        <div class="mt-6 text-center lg:mt-9 lg:text-left">
            <span aria-hidden="true"
                class="no-print inline-flex size-13 items-center justify-center rounded-full bg-primary text-primary-foreground lg:size-14">
                <x-heroicon-o-check class="size-6.5 lg:size-7" />
            </span>
            <h1>
                <span @class([
                    'mt-3.5 block break-words lg:mt-3',
                    mb_strlen($amount) > 14
                        ? 'text-title lg:text-amount-m'
                        : (mb_strlen($amount) > 11
                            ? 'text-amount-s lg:text-amount-l'
                            : 'text-amount-m lg:text-amount-l'),
                ])>{{ $amount }}</span>
                <span
                    class="mt-1.5 block truncate text-lead font-medium lg:mt-1 lg:text-subtitle">
                        {{ $meaning }}
                    </span>
            </h1>
        </div>
    </x-slot:top>

    <div class="lg:grid lg:grid-cols-[minmax(0,620px)_280px] lg:justify-between lg:gap-12 lg:pt-4">
        <dl class="group-list self-start">{{ $slot }}</dl>
        <div class="no-print mt-6 grid grid-cols-2 gap-x-3 gap-y-2.5 lg:mt-0 lg:grid-cols-1 lg:content-start lg:gap-3">
            {{ $actions }}
            <x-ui.button variant="outline" :href="route('activity.index')" class="max-lg:hidden">All transactions</x-ui.button>
            <x-ui.button variant="ink" :href="route('dashboard.overview')" class="order-4 col-span-2 lg:hidden">Done</x-ui.button>
        </div>
    </div>
</x-layout.page>
