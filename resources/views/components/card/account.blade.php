{{-- A picture of the account. It has only real details: AurumPay has no debit cards. --}}
@props(['user', 'style' => null])

<div data-style="{{ $style ?? $user->card_style->value }}"
    {{ $attributes->class('account-card relative flex h-86 w-60 shrink-0 flex-col justify-between rounded-2xl px-5 py-4.5 font-medium shadow-floating sm:h-103 sm:w-72 sm:rounded-xl sm:px-6 sm:py-5.5') }}>
    <span class="flex items-center gap-2">
        <span aria-hidden="true" class="text-small leading-none">••••</span>
        <span class="sr-only">Account ending in</span>
        {{ substr($user->account_number, -4) }}
    </span>
    <x-ui.logo class="absolute left-1/2 top-[37%] h-23.5 -translate-x-1/2 text-(--mark) sm:h-28" />
    <span class="flex items-baseline justify-between gap-3">
        <span class="truncate">{{ $user->name }}</span>
        <span class="text-small font-normal text-(--quiet)">AurumPay</span>
    </span>
</div>
