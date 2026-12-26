@php($user = auth()->user())

<x-layout.page title="Your card is ready" bare glow="keeps-height min-h-74 [--d:58%] lg:min-h-87" x-data="{ style: '{{ $user->card_style->value }}' }">
    <div class="lg:flex lg:justify-center lg:gap-24">
        <x-card.account :$user x-bind:data-style="style" class="mx-auto -mt-52 lg:mx-0 lg:-mt-56" />

        <form action="{{ route('card.update') }}" method="POST" class="lg:pt-8">
            @csrf
            <h1 class="mt-10.5 text-center text-subtitle font-semibold lg:mt-0 lg:text-left lg:text-title">
                Your card is ready
            </h1>
            <p class="mb-5 mt-1 text-center text-sheet-muted-foreground lg:mb-6 lg:text-left">
                Pick a style. You can change it later.
            </p>
            <x-card.style-picker />
            <x-ui.button type="submit" class="mt-7 w-full lg:mt-8 lg:w-70">Go to Home</x-ui.button>
        </form>
    </div>
</x-layout.page>
