{{-- The service worker shows its own copy of this page, so everything it needs is inside. --}}
@php($isBuilt = !Vite::isRunningHot() && file_exists(public_path('build/manifest.json')))
<!DOCTYPE html>
<html lang="en" data-theme="{{ App\Support\Appearance::theme() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0b0b0d">
    <title>No connection | AurumPay</title>
    @if ($isBuilt)
        <style>
            {!! Vite::content('resources/css/app.css') !!}
        </style>
    @else
        @vite('resources/css/app.css')
    @endif
</head>

<body>
    <div class="glow min-h-51 [--d:61%] lg:min-h-65 lg:[--d:71%]">
        <div class="column pt-21 lg:pt-31">
            <h1 class="text-title font-semibold lg:text-amount-m">No connection</h1>
        </div>
    </div>
    <main class="sheet relative -mt-7">
        <div class="column pb-16 pt-6">
            <x-ui.empty title="Check your internet" icon="signal-slash" class="pt-15 lg:pt-32">
                AurumPay works again once you’re online.
                <x-slot:action>
                    <x-ui.button variant="ink" onclick="location.reload()">Try again</x-ui.button>
                </x-slot:action>
            </x-ui.empty>
        </div>
    </main>
</body>

</html>
