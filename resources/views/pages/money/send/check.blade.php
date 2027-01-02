<dl class="group-list">
    {{-- On a phone the name and the amount are in the headline. --}}
    <x-ui.info-row label="Account number" class="lg:hidden">
        <span x-text="accountText"></span>
    </x-ui.info-row>
    <x-ui.info-row label="Note" class="lg:hidden">
        <span x-text="notes || 'None'"></span>
    </x-ui.info-row>
    <x-ui.info-row label="To" class="max-lg:hidden lg:after:hidden">
        <span x-text="name ? `${name}, ${accountText}` : '–'">–</span>
    </x-ui.info-row>
    <x-ui.info-row label="You keep">
        <span x-text="keep">{{ $balance }}</span>
    </x-ui.info-row>
</dl>

<div class="mt-3.5">
    <x-form.pin-check data-focus="3" hint="You can’t take the money back once it’s sent" outcome="Nothing was sent." />
</div>

<x-ui.button type="submit" class="mt-6 w-full"
    x-bind:disabled="busy || missing > 0 || {{ Js::from($isLocked) }}">
    <span x-text="hasAmount ? `Send ${total}` : 'Send'">Send</span>
</x-ui.button>
