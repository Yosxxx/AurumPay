{{-- Add money and Withdraw. On its own phone page the big amount sits above the sheet, in a window it is a field. --}}
@props(['type', 'currency', 'inWindow' => false])

@php
    use App\Enums\Currency;
    use App\Support\FormOptions;

    $user = auth()->user();
    $pockets = $user->sortedPockets();
    $canPick = $pockets->count() > 1;
    $isOut = $type === 'withdraw';

    // Home has both forms, and an error belongs to only one of them.
    $mine = old('type') === $type;
    $isLocked = $mine && $errors->has('pin_locked');

    // The same words the scripts write later, so nothing moves while the page loads.
    $start = $mine ? Currency::from(FormOptions::oldPocket($user, 'currency', $currency)) : $currency;
    $have = $user->pocket($start)->formatted();
@endphp

{{-- On its own page, the page around the form holds the script, because the big amount is outside the form. --}}
<form id="{{ $type }}-form" action="{{ route('funds.update') }}" method="POST" x-on:submit="submit($event)"
    @if ($inWindow) x-data="{{ FormOptions::funds($user, $type, $currency) }}" @endif>
    @csrf
    <x-form.key />
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="currency" x-bind:value="currency">
    <input type="hidden" name="amount" x-bind:value="amount">

    <button type="button" data-open="{{ $type }}-pocket" class="row h-17" @disabled(!$canPick)>
        @foreach ($pockets as $pocket)
            <x-pocket.flag :currency="$pocket->currency" class="size-10.5"
                x-show="currency === '{{ $pocket->currency->value }}'" :x-cloak="$pocket->currency !== $start" />
        @endforeach
        <span class="flex min-w-0 grow flex-col gap-px pl-1">
            <span class="font-medium" x-text="pocket.label">{{ $start->label() }}</span>
            <span class="text-small text-sheet-muted-foreground">
                {{ $isOut ? 'Taken from this pocket' : 'Added to this pocket' }}
            </span>
        </span>
        @if ($canPick)
            <x-heroicon-o-chevron-down class="size-5" />
        @endif
    </button>

    <div @class(['mt-3', 'hidden lg:block' => !$inWindow])>
        <x-form.amount :id="$type . '-amount'" :currency="$start">
            <span x-text="`You have ${have}`">You have {{ $have }}</span>
        </x-form.amount>
    </div>

    @if ($isOut)
        <dl @class(['group-list mt-3', 'lg:hidden' => $inWindow])>
            <x-ui.info-row label="You keep">
                <span x-text="keep">{{ $have }}</span>
            </x-ui.info-row>
        </dl>

        <x-money.not-enough class="mt-4" />
    @else
        <x-money.quick-amounts class="mt-3" />
    @endif

    @if ($mine && $errors->has('amount'))
        <x-form.error class="mt-4">{{ $errors->first('amount') }}</x-form.error>
    @endif

    @if ($isOut)
        <div class="mt-4">
            <x-form.pin-check :id="$type . '-pin'" :$mine outcome="No money moved." />
        </div>
    @endif

    <x-ui.button type="submit" class="mt-6 w-full" x-bind:disabled="!canSend || busy || {{ Js::from($isLocked) }}">
        <span x-text="action">{{ $isOut ? 'Withdraw' : 'Add money' }}</span>
    </x-ui.button>

    @if (!$isOut && !$inWindow)
        <p class="mt-4 text-center text-small text-sheet-muted-foreground">
            This is demo money, for trying the app.
        </p>
    @endif

    <x-pocket.picker :id="$type . '-pocket'" :title="$isOut ? 'Withdraw from' : 'Add to'"
        :currencies="$pockets->pluck('currency')" pick="choose(code)" chosen="currency" />
</form>
