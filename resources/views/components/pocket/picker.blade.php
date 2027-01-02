{{-- Picks a currency. Runs the script in `pick` with the code as `code`; `chosen` is the current one. --}}
@props(['id', 'title', 'currencies', 'pick', 'chosen'])

<x-ui.window :$id :$title>
    <ul class="group-list">
        @foreach ($currencies as $currency)
            <li>
                <button type="button" class="row h-17"
                    x-on:click="((code) => { {{ $pick }} })('{{ $currency->value }}')"
                    x-bind:aria-pressed="{{ $chosen }} === '{{ $currency->value }}'" data-close>
                    <x-pocket.row :$currency :amount="auth()->user()->pocket($currency)?->balance" />
                    <x-heroicon-o-check x-show="{{ $chosen }} === '{{ $currency->value }}'"
                        class="size-5 shrink-0" />
                </button>
            </li>
        @endforeach
    </ul>
    <x-ui.button variant="outline" data-close class="mt-3 w-full lg:hidden">Close</x-ui.button>
</x-ui.window>
