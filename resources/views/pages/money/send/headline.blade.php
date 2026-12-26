{{-- Phone: one headline for each step --}}
<div class="lg:hidden">
    <h1 x-show="step === 1" class="mt-6 text-title font-semibold">Who is it for?</h1>

    <div x-show="step === 2" x-cloak class="mt-13 text-center">
        <x-form.big-amount form="send" label="How much?" data-focus="2" />
        <button type="button" data-open="send-pocket" @disabled(!$canPick)
            class="-mt-1 inline-flex min-h-11 items-center gap-1.5 rounded-full px-3">
            <span x-text="`You have ${have}`">You have {{ $balance }}</span>
            @if ($canPick)
                <x-heroicon-o-chevron-down class="size-4" />
            @endif
        </button>
    </div>

    <div x-show="step === 3" x-cloak class="mt-13 text-center">
        <p x-text="total" x-bind:class="size"></p>
        <p class="mt-2 truncate text-lead font-medium" x-text="`to ${name}`"></p>
    </div>
</div>

{{-- Big screens --}}
<div class="mt-16 hidden lg:block">
    <h1 class="sr-only">Send money</h1>
    <p class="truncate text-amount-xl" x-text="total">{{ $start->format(0) }}</p>
    <p class="mt-2.5 truncate text-subtitle font-medium" x-text="name ? `to ${name}` : 'Pick someone below'">
        Pick someone below
    </p>
</div>
