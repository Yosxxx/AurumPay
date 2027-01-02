{{-- glides: the parts of the page move to their new place on the way to another page. Only for pages after login. --}}
@props(['title', 'glides' => false])

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0b0b0d">
    <title>{{ $title }} | AurumPay</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @if ($glides)
        {{-- Here and not in the stylesheet, because a browser decides about it before that file has arrived. --}}
        <style>
            @media (prefers-reduced-motion: no-preference) {
                @view-transition {
                    navigation: auto;
                }
            }
        </style>
        {{-- From one pocket to another on Home. Also early: the browser asks before the script file has arrived. --}}
        <script>
            for (const name of ['pageswap', 'pagereveal']) {
                addEventListener(name, (event) => {
                    const visit = event.activation ?? window.navigation?.activation;
                    const isHome = (page) => page?.url && new URL(page.url).pathname === @js(route('dashboard.overview', absolute: false));

                    if (isHome(visit?.from) && isHome(visit?.entry)) {
                        event.viewTransition?.types?.add('pocket');
                    }
                });
            }
        </script>
    @endif
    {{ $slot }}
    {{-- Early, so the first words already have the right letters. --}}
    <link rel="preload"
        href="{{ Vite::asset('node_modules/@fontsource-variable/instrument-sans/files/instrument-sans-latin-wght-normal.woff2') }}"
        as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
