@php($user = auth()->user())

<x-layout.page title="Card style" heading="Card style" :back="route('dashboard.card')" glow="keeps-height min-h-74 [--d:58%] lg:min-h-87"
    x-data="{ style: '{{ $user->card_style->value }}' }">
    <x-slot:top>
        <h1 class="sr-only">Card style</h1>
    </x-slot:top>

    <div class="lg:grid lg:grid-cols-[608px_minmax(0,500px)] lg:justify-between lg:gap-10">
        <div class="-mt-52 flex justify-center gap-8 lg:-mt-56 lg:justify-start">
            <x-card.account :$user x-bind:data-style="style" />
            <x-card.qr :$user class="max-lg:hidden" />
        </div>

        <form action="{{ route('card.update') }}" method="POST" class="lg:pt-8">
            @csrf
            <h2 class="hidden text-subtitle font-semibold lg:block">Card style</h2>
            <p class="mb-5 mt-10 text-center text-sheet-muted-foreground lg:mb-6 lg:mt-1 lg:text-left">
                You can change it whenever you like.
            </p>
            <x-card.style-picker />
            <div class="mt-7 grid gap-3 lg:mt-8 lg:grid-cols-2">
                <x-ui.button type="submit">Use this card</x-ui.button>
                <x-ui.button variant="outline" :href="route('dashboard.card')" class="max-lg:hidden">Cancel</x-ui.button>
            </div>
        </form>
    </div>
</x-layout.page>
