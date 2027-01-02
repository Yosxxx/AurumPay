{{-- The top of every page on a big screen: the name, the menu, the search field and the account. --}}
@props(['bare' => false])

@php
    // Label, route, and the routes for which it is the active one.
    $menu = [
        ['Home', 'dashboard.overview', ['dashboard.overview', 'funds.*']],
        ['Card', 'dashboard.card', ['dashboard.card', 'card.*']],
        ['Send', 'transfer.view', ['transfer.*', 'dashboard.qrscan']],
        ['Convert', 'convert.view', ['convert.*', 'pockets.*']],
        ['People', 'recipients.index', ['recipients.*']],
        ['History', 'activity.index', ['activity.*']],
    ];

    // History shows what was searched for. Anyone can send an array instead of a word.
    $search = request()->routeIs('activity.index') && is_string(request('search')) ? request('search') : '';
@endphp

<header
    class="no-print hidden h-11 shrink-0 items-center gap-6 [view-transition-class:solid] [view-transition-name:top-menu] lg:flex xl:gap-10">
    <x-layout.brand :href="$bare ? route('home') : route('dashboard.overview')" />

    @unless ($bare)
        <nav aria-label="Main" class="flex gap-1">
            @foreach ($menu as [$label, $route, $activeFor])
                @php($isActive = request()->routeIs($activeFor))
                <a href="{{ route($route) }}" @if ($isActive) aria-current="page" @endif
                    @class([
                        'relative flex h-11 items-center rounded-full px-4 font-medium transition-colors duration-150',
                        $isActive ? 'text-foreground' : 'text-foreground/70 hover:text-foreground',
                    ])>
                    <span class="relative">{{ $label }}</span>
                    @if ($isActive)
                        <span aria-hidden="true"
                            class="absolute inset-x-0 inset-y-1 rounded-full bg-foreground/14 [view-transition-class:solid] [view-transition-name:menu-line]"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="ml-auto flex items-center gap-3">
            <form action="{{ route('activity.index') }}" method="GET" role="search" class="w-44 xl:w-64">
                <x-form.search label="Search your history" placeholder="Search" :value="$search" />
            </form>
            <x-layout.account-button :href="route('dashboard.more')" />
        </div>
    @endunless
</header>
