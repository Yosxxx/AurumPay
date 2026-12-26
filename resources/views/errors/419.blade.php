<x-layout.message title="Page expired" heading="This page was open too long" icon="clock">
    Nothing was sent. Go back, load the page again, and try once more.
    <x-slot:action>
        <x-ui.button variant="ink" :href="url()->previous()">Load it again</x-ui.button>
    </x-slot:action>
</x-layout.message>
