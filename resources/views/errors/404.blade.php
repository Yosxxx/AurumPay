<x-layout.message title="Page not found" heading="There’s nothing at this address" icon="map">
    The link may be wrong, or the page isn’t yours to see.
    <x-slot:action>
        <x-ui.button variant="ink" :href="route('home')">
            {{ auth()->check() ? 'Go to Home' : 'Go to the first page' }}
        </x-ui.button>
    </x-slot:action>
</x-layout.message>
