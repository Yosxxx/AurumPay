<x-layout.message title="Too many tries" heading="Take a short break" icon="clock">
    That was a lot of tries in a row. Wait a minute, then try again.
    <x-slot:action>
        <x-ui.button variant="ink" :href="url()->previous()">Go back</x-ui.button>
    </x-slot:action>
</x-layout.message>
