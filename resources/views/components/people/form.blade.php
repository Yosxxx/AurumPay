@props(['inWindow' => false])

@php
    use App\Support\FormOptions;

    $prefix = $inWindow ? 'window-' : '';
    $options = [
        'lookup' => ['url' => route('recipients.verify'), 'token' => csrf_token()],
        'account' => preg_replace('/\D/', '', FormOptions::oldText('account_number')),
        'name' => FormOptions::oldText('name'),
        'error' => $errors->first('account_number'),
    ];
@endphp

<form action="{{ route('recipients.store') }}" method="POST" x-data="recipientForm({{ Js::from($options) }})" class="space-y-4">
    @csrf
    <input type="hidden" name="account_number" x-bind:value="account">
    <div>
        <x-form.field name="account_number" :id="$prefix . 'account'" :send="false" label="Account number"
            x-bind:value="accountText" x-on:input="type($event)" inputmode="numeric" autocomplete="off"
            placeholder="0000 000 000" hint="10 digits" problem="error" required autofocus />
        <p role="status" x-show="owner" x-cloak
            class="mt-1 flex items-center gap-2 text-small font-medium text-sheet-success">
                <x-heroicon-o-check-circle class="size-4.5 shrink-0" />
                <span>This account belongs to <span x-text="owner"></span></span>
            </p>
    </div>
    <x-form.field name="name" :id="$prefix . 'name'" label="Name for your list" x-model="name" maxlength="255"
        autocomplete="off" required hint="Only you see this name" />
    <x-ui.button type="submit" class="mt-2 w-full">Save person</x-ui.button>
</form>
