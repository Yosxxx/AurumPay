{{-- Phone: who it goes to. A tap goes back to the first step. --}}
<button type="button" x-on:click="go(1)" class="row mb-3 h-16 lg:hidden">
    <span aria-hidden="true" class="square" x-text="initials"></span>
    <span class="flex min-w-0 grow flex-col gap-px">
        <span class="truncate font-medium" x-text="name"></span>
        <span class="text-small text-sheet-muted-foreground" x-text="accountText"></span>
    </span>
    <x-heroicon-o-chevron-right class="size-4.5 text-sheet-muted-foreground" />
</button>

<div class="grid items-start gap-4 lg:grid-cols-2">
    <div class="hidden lg:block">
        <x-form.amount id="amount" :currency="$start">
            <button type="button" data-open="send-pocket" @disabled(!$canPick)
                class="inline-flex items-center gap-1 rounded-sm">
                <span x-text="`You have ${have}`">You have {{ $balance }}</span>
                @if ($canPick)
                    <x-heroicon-o-chevron-down class="size-3.5" />
                @endif
            </button>
        </x-form.amount>
    </div>

    <x-form.field name="notes" label="Note, if you like" x-model="notes" maxlength="255">
        <x-slot:help>
            <span x-text="name ? `${name} sees it too` : 'The other person sees it too'">
                The other person sees it too
            </span>
        </x-slot:help>
    </x-form.field>
</div>

<x-form.error x-show="amountError" x-cloak x-text="amountError" class="mt-3" />

<div class="mt-6 grid gap-2.5 lg:hidden">
    <x-ui.button type="submit" x-bind:disabled="missing > 0">Continue</x-ui.button>
    <div x-show="missing > 0" x-cloak class="grid">
        <x-ui.button variant="outline" :href="route('funds.add', ['pocket' => $currency->value])">Add money</x-ui.button>
    </div>
</div>
