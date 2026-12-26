@php($amount = $pocket->formatted())

<p @class([
    'mt-5.5 lg:mt-6',
    mb_strlen($amount) > 14 ? 'text-title lg:text-amount-m' : 'text-amount-s lg:text-amount-xl',
])>
    {{-- The visible number rolls when it changes, so a screen reader gets one that stands still. --}}
    <span class="sr-only">Balance: {{ $amount }}</span>
    <span aria-hidden="true" data-balance="{{ $user->id }}-{{ $currency->value }}">{{ $amount }}</span>
</p>
