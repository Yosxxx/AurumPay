{{-- glides: the parts of the page move to their new place on the way to another page. Only for pages after login. --}}
@props(['title', 'glides' => false])

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0c0a08">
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
    @endif
    {{ $slot }}
    {{-- Early, so the first words already have the right letters. --}}
    <link rel="preload"
        href="{{ Vite::asset('node_modules/@fontsource-variable/instrument-sans/files/instrument-sans-latin-wght-normal.woff2') }}"
        as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
