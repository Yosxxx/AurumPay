{{-- Every open pocket, to switch between them on Home. --}}
@props(['pockets', 'active'])

<nav aria-label="Pockets"
    {{ $attributes->class('-mx-5 flex gap-4 overflow-x-auto px-5 [scrollbar-width:none] lg:mx-0 lg:gap-8 lg:px-0') }}>
    @foreach ($pockets as $pocket)
        @php
            $currency = $pocket->currency;
            $isActive = $pocket->is($active);
            $isBase = $currency === App\Enums\Currency::BASE;
        @endphp

        <a href="{{ route('dashboard.overview', $isBase ? [] : ['pocket' => $currency->value]) }}"
            @if ($isActive) aria-current="true" @endif
            @class([
                'flex h-11.5 shrink-0 items-center gap-2 border-b-[1.5px] pb-2 font-semibold',
                'transition-colors duration-150 focus-visible:-outline-offset-2',
                $isActive ? 'border-foreground' : 'border-transparent text-foreground/80 hover:text-foreground',
            ])>
            <x-pocket.flag :$currency class="size-7.5" />
            <span class="flex flex-col">
                <span class="text-label">{{ $currency->value }}</span>
                {{ $currency->number($pocket->balance) }}
            </span>
        </a>
    @endforeach
</nav>
