{{-- The menu at the bottom of a phone, in the form that was picked on the Appearance page. --}}
@props(['fade' => false])

@php
    use App\Support\Appearance;

    $isDocked = Appearance::menu() === 'docked';

    $items = [
        ['label' => 'Home', 'icon' => 'home', 'route' => 'dashboard.overview', 'activeFor' => ['dashboard.overview']],
        ['label' => 'History', 'icon' => 'clock', 'route' => 'activity.index', 'activeFor' => ['activity.*']],
        ['label' => 'Scan', 'icon' => 'viewfinder-circle', 'route' => 'dashboard.qrscan', 'activeFor' => []],
        ['label' => 'Card', 'icon' => 'credit-card', 'route' => 'dashboard.card', 'activeFor' => ['dashboard.card', 'card.*']],
        [
            'label' => 'More',
            'icon' => 'ellipsis-horizontal',
            'route' => 'dashboard.more',
            'activeFor' => ['dashboard.more', 'pockets.*', 'recipients.*', 'appearance.*', 'profile.*'],
        ],
    ];
@endphp

@if ($fade && !$isDocked)
    <div aria-hidden="true"
        class="no-print pointer-events-none fixed inset-x-0 bottom-0 h-40 bg-linear-to-b from-transparent via-sheet/90 via-50% to-sheet [view-transition-class:solid] [view-transition-name:menu-fade] short:hidden lg:hidden">
    </div>
@endif

<nav aria-label="Main" data-phone-menu @if (Appearance::hidesMenu()) data-hides @endif
    @class([
        'no-print fixed z-20 bg-sheet-raised lg:hidden',
        '[view-transition-class:solid] [view-transition-name:phone-menu]',
        'transition-transform duration-250 data-away:translate-y-[calc(100%+2.5rem)]',
        'inset-x-0 bottom-0 flex h-23 justify-center rounded-t-xl border-t border-sheet-raised-active px-1 pb-[env(safe-area-inset-bottom)] pt-3' => $isDocked,
        'bottom-[max(1.5rem,env(safe-area-inset-bottom))] short:bottom-2 left-1/2 flex -translate-x-1/2 gap-1 rounded-full p-1.5 shadow-floating' => !$isDocked,
    ])>
    @foreach ($items as $item)
        <x-dynamic-component :component="$isDocked ? 'layout.docked-item' : 'layout.floating-item'" :label="$item['label']"
            :icon="$item['icon']" :href="route($item['route'])" :is-scan="$item['label'] === 'Scan'"
            :is-active="$item['activeFor'] && request()->routeIs($item['activeFor'])" />
    @endforeach
</nav>
