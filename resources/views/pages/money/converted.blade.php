@php
    use App\Enums\Currency;
    use App\Support\LocalTime;

    $from = $conversion->from_currency;
    $to = $conversion->to_currency;
    // "Rupiah" reads better than "Indonesian rupiah" in this narrow column.
    $name = fn(Currency $currency) => $currency === Currency::IDR ? 'Rupiah' : $currency->label();
@endphp

<x-money.receipt title="Money converted" :amount="$to->format($conversion->to_amount)" :meaning="'added to your ' . $to->word() . ' pocket'">
    <x-ui.info-row label="From">{{ $from->format($conversion->from_amount) }}</x-ui.info-row>
    <x-ui.info-row label="Rate">{{ $conversion->rateText() }}</x-ui.info-row>
    <x-ui.info-row label="Date">{{ LocalTime::format($paid->created_at, 'j F Y, H:i') }}</x-ui.info-row>
    <x-ui.info-row :label="$name($from)">{{ $from->format($paid->balance_after) }}</x-ui.info-row>
    <x-ui.info-row :label="$name($to)">{{ $to->format($received->balance_after) }}</x-ui.info-row>
    <x-ui.info-row label="Reference" :copy="$conversion->reference">{{ $conversion->reference }}</x-ui.info-row>

    <x-slot:actions>
        <x-ui.button :href="route('convert.view', ['pocket' => $from->value])" class="max-lg:order-2">Convert again</x-ui.button>
        <x-ui.button variant="outline" onclick="window.print()" class="max-lg:order-1">Print</x-ui.button>
    </x-slot:actions>
</x-money.receipt>
