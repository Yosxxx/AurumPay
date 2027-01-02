{{-- What the More tile opens on a phone. --}}
<x-ui.window id="more">
    <ul class="group-list">
        <x-ui.menu-link label="Receive" detail="Show your QR code" icon="qr-code" :href="route('dashboard.card') . '#code'" />
        <x-ui.menu-link label="Withdraw" detail="Take money out of a pocket" icon="arrow-down" :href="route('funds.withdraw', $here)" />
        <x-ui.menu-link label="Pockets" detail="Open or see your currencies" icon="wallet" :href="route('pockets.index')" />
        <x-ui.menu-link label="People" detail="Save and pay the people you know" icon="users" :href="route('recipients.index')" />
    </ul>

    <x-ui.button variant="outline" data-close class="mt-4 w-full">Close</x-ui.button>
</x-ui.window>
