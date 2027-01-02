{{-- A list of payments, with a heading for each day. --}}
@props(['transactions'])

@php
    $days = $transactions->groupBy(fn($tx) => App\Support\LocalTime::day($tx->created_at));
    $icons = ['deposit' => 'plus', 'withdraw' => 'arrow-down', 'conversion' => 'arrows-up-down'];
@endphp

<div>
    @foreach ($days as $day => $items)
        <h3 class="px-4 pb-1.5 pt-5 text-small text-sheet-muted-foreground first:pt-0">{{ $day }}</h3>
        <ul class="group-list">
            @foreach ($items as $tx)
                <li>
                    <a href="{{ route('activity.show', $tx) }}" class="row h-15">
                        <span aria-hidden="true" class="square">
                            @isset($icons[$tx->type])
                                <x-dynamic-component :component="'heroicon-o-' . $icons[$tx->type]" class="size-4.5" />
                            @else
                                {{ App\Support\Text::initials($tx->title()) }}
                            @endisset
                        </span>
                        <span class="flex min-w-0 grow flex-col gap-px">
                            <span class="truncate font-medium">{{ $tx->title() }}</span>
                            <span class="truncate text-small text-sheet-muted-foreground">{{ $tx->detail() }}</span>
                        </span>
                        <span class="flex shrink-0 flex-col items-end gap-px">
                            <span @class(['font-medium', 'text-sheet-success' => !$tx->isOut()])>
                                {{ $tx->currency->signed($tx->amount) }}
                            </span>
                            @if ($tx->type === 'conversion' && $tx->isOut())
                                <span class="text-small text-sheet-success">
                                    {{ $tx->conversion->to_currency->signed($tx->conversion->to_amount) }}
                                </span>
                            @else
                                <span class="text-small text-sheet-muted-foreground">
                                    <span class="sr-only">Balance after:</span>
                                    {{ $tx->currency->format($tx->balance_after) }}
                                </span>
                            @endif
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endforeach
</div>
