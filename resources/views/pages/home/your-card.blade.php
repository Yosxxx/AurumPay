{{-- Only on a big screen. The card reaches up into the glow. --}}
<aside aria-label="Your card" class="hidden lg:-mt-83 lg:block">
    <a href="{{ route('dashboard.card') }}" class="block rounded-xl"
        aria-label="Your card, account ending in {{ substr($user->account_number, -4) }}">
        <x-card.account :$user />
    </a>

    <p class="mt-6 text-center text-lead font-medium">
        {{ App\Support\Money::account($user->account_number) }}
    </p>
    <x-ui.button variant="outline" :href="route('dashboard.card')" class="mt-3 w-full">Show my QR code</x-ui.button>

    <h2 class="mb-3 mt-8 text-input font-semibold">Send again</h2>
    <ul class="flex gap-3">
        @foreach ($people as $person)
            <li>
                <a href="{{ route('transfer.view', ['account_number' => $person->recipient_account_number]) }}"
                    title="{{ $person->recipient_name }}" aria-label="Send to {{ $person->recipient_name }}"
                    class="square size-12 text-body transition-colors duration-150 hover:bg-sheet-border">
                    {{ App\Support\Text::initials($person->recipient_name) }}
                </a>
            </li>
        @endforeach
        <li>
            <a href="{{ route('recipients.create') }}" title="Add a person" aria-label="Add a person"
                class="square size-12 border border-sheet-border bg-transparent transition-colors duration-150 hover:bg-sheet-muted">
                <x-heroicon-o-plus class="size-4.5" />
            </a>
        </li>
    </ul>
</aside>
