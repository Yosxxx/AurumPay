@php
    use App\Support\LocalTime;
    use App\Support\Money;

    $otherName = match (true) {
        $other === null => 'someone',
        $other->trashed() => 'a deleted account',
        default => $other->name,
    };

    [$title, $meaning] = match (true) {
        $tx->type === 'deposit' => ['Money added', "added to your {$tx->currency->word()} pocket"],
        $tx->type === 'withdraw' => ['Withdrawal', "taken from your {$tx->currency->word()} pocket"],
        $tx->isOut() => ['Money sent', "sent to $otherName"],
        default => ['Money received', "from $otherName"],
    };

    // Someone who deleted their account can no longer be paid.
    $canPay = $other && !$other->trashed();
    $payAgainUrl = $canPay
        ? route('transfer.view', ['account_number' => $other->account_number, 'pocket' => $tx->currency->value])
        : null;
    $reference = $tx->transfer?->reference;
@endphp

<x-money.receipt :$title :amount="$tx->currency->format($tx->amount)" :$meaning>
    @if ($tx->type === 'transfer' && $tx->notes)
        <x-ui.info-row label="Note">{{ $tx->notes }}</x-ui.info-row>
    @endif
    @if ($canPay)
        <x-ui.info-row label="Account number">{{ Money::account($other->account_number) }}</x-ui.info-row>
    @endif
    <x-ui.info-row label="Date">{{ LocalTime::format($tx->created_at, 'j F Y, H:i') }}</x-ui.info-row>
    <x-ui.info-row label="Balance after">{{ $tx->currency->format($tx->balance_after) }}</x-ui.info-row>
    @if ($reference)
        <x-ui.info-row label="Reference" :copy="$reference">{{ $reference }}</x-ui.info-row>
    @endif

    <x-slot:actions>
        @if ($canPay)
            <x-ui.button :href="$payAgainUrl" class="max-lg:order-2">
                {{ $tx->isOut() ? 'Send again' : 'Send back' }}
            </x-ui.button>
        @endif
        <x-ui.button variant="outline" onclick="window.print()" @class(['max-lg:order-1', 'max-lg:col-span-2' => !$canPay])>
            Print
        </x-ui.button>
        @if ($canPay && !$isSaved)
            <form action="{{ route('recipients.store') }}" method="POST" class="max-lg:order-3 max-lg:col-span-2">
                @csrf
                <input type="hidden" name="account_number" value="{{ $other->account_number }}">
                <input type="hidden" name="name" value="{{ $other->name }}">
                <x-ui.button type="submit" variant="outline" class="w-full">Save this person</x-ui.button>
            </form>
        @endif
    </x-slot:actions>
</x-money.receipt>
