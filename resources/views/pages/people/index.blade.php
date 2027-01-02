<x-layout.page title="People" :back="route('dashboard.more')" menu glow="min-h-51 [--d:61%] lg:min-h-65 lg:[--d:71%]">
    <x-slot:top>
        <div class="mt-6 flex items-center justify-between lg:mt-13">
            <h1 class="text-title font-semibold lg:text-amount-m">People</h1>
            @if ($recipients->isNotEmpty())
                <x-ui.button :href="route('recipients.create')" data-window="add-person" class="px-12 max-lg:hidden">
                    Add person
                </x-ui.button>
            @endif
        </div>
    </x-slot:top>

    @if ($recipients->isNotEmpty())
        <ul class="group-list in-pairs lg:grid lg:grid-cols-2 lg:gap-x-8">
            @foreach ($recipients as $person)
                <li>
                    <a href="{{ route('transfer.view', ['account_number' => $person->recipient_account_number]) }}"
                        aria-label="Send to {{ $person->recipient_name }}" class="row h-16">
                        <x-people.row :name="$person->recipient_name" :account="$person->recipient_account_number" />
                    </a>
                </li>
            @endforeach
        </ul>
        <x-ui.button variant="ink" :href="route('recipients.create')" class="mt-4.5 w-full lg:hidden">Add person</x-ui.button>
        <div class="mt-6">{{ $recipients->links() }}</div>
    @else
        <x-ui.empty title="Nobody saved yet" icon="users" class="pt-15">
            Save someone once and you won’t have to type their number again.
            <x-slot:action>
                <x-ui.button variant="ink" :href="route('recipients.create')" data-window="add-person">Add person</x-ui.button>
            </x-slot:action>
        </x-ui.empty>
    @endif

    <x-ui.window id="add-person" title="Add person" :open="$errors->any()">
        <x-people.form in-window />
    </x-ui.window>
</x-layout.page>
