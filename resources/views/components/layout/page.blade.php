{{--
    Every page after login: the glow on top, the sheet below, and the menus around them.

    heading  the small title in the middle of the phone header
    back     where the arrow in the phone header goes
    menu     shows the phone menu
    fade     lets a long list fade out behind that menu
    glow     classes for the top half: its height, and where the bronze sits (--d)
    bare     no menus at all: for a page before Home, or for a visitor
    tall     on a phone the glow fills the whole screen
--}}
@props([
    'title',
    'heading' => null,
    'back' => null,
    'menu' => false,
    'fade' => false,
    'glow' => '',
    'glowBind' => null,
    'bare' => false,
    'tall' => false,
])

@php($bare = $bare || !auth()->check())
<!DOCTYPE html>
<html lang="en" data-theme="{{ App\Support\Appearance::theme() }}">
<x-layout.head :$title glides />

<body>
    <a href="#content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-card focus:px-5 focus:py-3 focus:text-foreground">
        Skip to content
    </a>

    <div
        {{ $attributes->class([
            'flex min-h-svh flex-col',
            'max-lg:glow-tall max-lg:[--deep:76%] max-lg:[--gold-at:91%] max-lg:[--shine:0%]' => $tall,
        ]) }}>
        {{-- Every part has a name, so it can move by itself on the way to another page (see page-transitions.css). --}}
        <div @if ($glowBind) x-bind:class="{{ $glowBind }}" @endif
            @class(['glow-box relative flex flex-col text-foreground', $glow])>
            <div aria-hidden="true" @class([
                $tall ? 'lg:glow' : 'glow',
                'absolute inset-0 [view-transition-class:solid] [view-transition-name:glow]',
            ])></div>
            <div class="column relative flex grow flex-col pb-10 pt-4 lg:pt-6">
                <x-layout.header :$bare />
                <x-layout.phone-header :$heading :$back>
                    @isset($left)
                        <x-slot:left>{{ $left }}</x-slot:left>
                    @endisset
                    {{ $right ?? '' }}
                </x-layout.phone-header>

                <div class="flex grow flex-col [view-transition-name:top]">{{ $top ?? '' }}</div>
            </div>
        </div>

        <main id="content" tabindex="-1" @class([
            'relative -mt-7 flex grow flex-col outline-none',
            'max-lg:text-foreground' => $tall,
        ])>
            <div aria-hidden="true" @class([
                $tall ? 'lg:sheet' : 'sheet',
                'absolute inset-0 [view-transition-class:solid] [view-transition-name:sheet]',
            ])></div>
            <div @class([
                'column relative grow pt-6 [view-transition-name:words] lg:pb-16',
                'pb-36' => $menu,
                'pb-10' => !$menu,
            ])>
                {{ $slot }}
            </div>
        </main>
    </div>

    @if ($menu && !$bare)
        <x-layout.phone-menu :$fade />
    @endif
    <x-layout.toast :above="$menu" />
</body>

</html>
