@error('rate')
    <x-ui.notice kind="info" title="The rate has just changed" class="mt-3.5">{{ $message }}</x-ui.notice>
@enderror

<x-money.not-enough class="mt-3.5" />

@error('amount')
    <x-form.error class="mt-3.5" x-show="!missing">{{ $message }}</x-form.error>
@enderror

<dl class="group-list mt-3.5">
    <x-ui.info-row label="Rate">
        <span x-text="rateText">{{ App\Support\Money::rate($rates[$start->value][$goal->value], $start, $goal) }}</span>
    </x-ui.info-row>
    <x-ui.info-row label="Rate from">ECB, {{ $publishedOn->format('j F') }}</x-ui.info-row>
    <x-ui.info-row label="Fee">None</x-ui.info-row>
</dl>

<div class="mt-4 lg:grid lg:grid-cols-[268px_1fr] lg:items-start lg:gap-4">
    <div @class(['lg:col-span-2' => $isLocked])>
        <x-form.pin-check outcome="Nothing was converted." />
    </div>
    <x-ui.button type="submit" class="mt-5 w-full lg:mt-6.5"
        x-bind:disabled="busy || !canSend || {{ Js::from($isLocked) }}">
        <span x-text="hasAmount ? `Convert ${total}` : 'Convert'">Convert</span>
    </x-ui.button>
</div>
