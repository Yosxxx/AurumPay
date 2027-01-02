<h2 class="mb-4 hidden text-heading font-semibold lg:block">Who is it for?</h2>

<x-form.field name="account_number" :send="false" label="Account number" hint="10 digits" placeholder="0000 000 000"
    inputmode="numeric" autocomplete="off" data-focus="1" x-bind:value="accountText" x-on:input="typeAccount($event)"
    problem="accountError" x-init="accountError = {{ Js::from($errors->first('account_number')) }}" />

<div class="mt-3.5 grid grid-cols-2 gap-3 lg:hidden">
    <x-ui.button variant="outline" :href="route('dashboard.qrscan')">Scan a code</x-ui.button>
    <x-ui.button type="submit">Continue</x-ui.button>
</div>

@if ($people->isNotEmpty())
    <h2 class="mt-7 text-input font-semibold lg:sr-only">People you saved</h2>
    <ul class="group-list mt-2 lg:mt-4">
        @foreach ($people as $person)
            <li>
                <button type="button" x-on:click="choose({{ Js::from($person->forScript()) }})"
                    x-bind:aria-pressed="account === '{{ $person->recipient_account_number }}'"
                    class="row keeps-fill h-16 aria-pressed:before:bg-(--row-press)">
                    <x-people.row :name="$person->recipient_name" :account="$person->recipient_account_number" />
                </button>
            </li>
        @endforeach
    </ul>
@endif
