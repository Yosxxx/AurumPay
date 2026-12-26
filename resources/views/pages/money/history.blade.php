@php
    $tabs = [['', 'All', '='], ['in', 'In', '+'], ['out', 'Out', '−']];
@endphp

<x-layout.page title="History" heading="History" :back="route('dashboard.overview')" menu :fade="$transactions->isNotEmpty()"
    glow="min-h-68 [--d:78%] lg:min-h-65">
    <x-slot:top>
        <h1 class="sr-only">History</h1>
        <form action="{{ route('activity.index') }}" method="GET" role="search" class="mt-2.5 lg:hidden">
            @if ($direction !== '')
                <input type="hidden" name="direction" value="{{ $direction }}">
            @endif
            <x-form.search label="Name or note" :value="$search" :autofocus="request()->boolean('find')" />
        </form>

        <nav aria-label="Show" class="mt-6 flex gap-5 lg:mt-15 lg:gap-8">
            @foreach ($tabs as [$value, $label, $sign])
                @php($isActive = $direction === $value || ($value === '' && !in_array($direction, ['in', 'out'])))
                <a href="{{ route('activity.index', array_filter(['direction' => $value, 'search' => $search])) }}"
                    @if ($isActive) aria-current="true" @endif @class([
                        'flex h-12 items-center gap-3 border-b-[1.5px] pb-2 font-semibold transition-colors duration-150',
                        $isActive
                            ? 'border-foreground'
                            : 'border-transparent text-foreground/80 hover:text-foreground',
                    ])>
                    <span aria-hidden="true" @class([
                        'inline-flex size-8 items-center justify-center rounded-full',
                        $isActive
                            ? 'bg-primary text-primary-foreground'
                            : 'bg-muted text-foreground',
                    ])>{{ $sign }}</span>
                    <span class="flex flex-col">
                        <span class="text-label uppercase">{{ $label }}</span>
                        {{ number_format($counts[$value]) }}
                    </span>
                </a>
            @endforeach
        </nav>
    </x-slot:top>

    <div class="lg:pt-4">
        @if ($transactions->isNotEmpty())
            <x-money.transactions :$transactions />
            <div class="mt-6">{{ $transactions->links() }}</div>
        @elseif ($search !== '')
            <x-ui.empty title="No results for “{{ $search }}”" icon="magnifying-glass" class="pt-11 lg:pt-15">
                Check the spelling, or try a note.
                <x-slot:action>
                    <x-ui.button variant="outline" :href="route('activity.index', array_filter(['direction' => $direction]))">
                        Clear search
                    </x-ui.button>
                </x-slot:action>
            </x-ui.empty>
        @else
            <x-ui.empty title="No transactions yet" icon="clock" class="pt-11 lg:pt-15">
                Payments will show up here.
            </x-ui.empty>
        @endif
    </div>
</x-layout.page>
