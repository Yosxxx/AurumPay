<x-layout.page title="Scan a code" heading="Scan a code" :back="route('dashboard.overview')" tall glow="lg:min-h-65 lg:[--d:71%]"
    x-data="scanner({ sendUrl: '{{ route('transfer.view') }}' })">
    <x-slot:top>
        <h1 class="mt-13 text-amount-m font-semibold max-lg:hidden">Scan a code</h1>
    </x-slot:top>

    <div class="flex flex-col max-lg:pt-1.5 lg:grid lg:grid-cols-[460px_440px] lg:gap-20 lg:pt-2">
        <div
            class="relative mx-auto flex aspect-square w-full items-center max-lg:max-w-[max(14rem,52svh)] justify-center overflow-hidden rounded-xl border border-border bg-card text-muted-foreground lg:rounded-lg lg:border-0 lg:bg-sheet-muted lg:text-sheet-muted-foreground">
            <video x-ref="video" x-show="isLive" x-cloak muted playsinline aria-label="Camera"
                class="absolute inset-0 size-full object-cover"></video>
            <x-heroicon-o-viewfinder-circle x-show="state === 'ready' || state === 'starting'"
                class="size-14 stroke-1" />
            <x-heroicon-o-video-camera-slash x-show="state === 'blocked'" x-cloak class="size-14 stroke-1" />
            <x-heroicon-o-qr-code x-show="state === 'wrong'" x-cloak class="size-14 stroke-1" />
        </div>

        <div class="flex grow flex-col pt-6 text-center lg:pt-3 lg:text-left">
            <div role="status" class="mx-auto min-h-30 max-w-85 lg:mx-0 lg:min-h-0 lg:max-w-none">
                <div x-show="state === 'ready' || state === 'starting' || isLive">
                    <h2 class="text-subtitle font-semibold max-lg:hidden">Point the camera at an AurumPay code</h2>
                    <p class="lg:mt-2 lg:text-sheet-muted-foreground">
                        <span class="lg:hidden">Point the camera at an AurumPay code.</span>
                        The picture stays on your device.
                        <span class="max-lg:hidden">You can also type the account number yourself.</span>
                    </p>
                </div>
                <div x-show="state === 'blocked'" x-cloak>
                    <h2 class="text-heading font-semibold">The camera is blocked</h2>
                    <p class="mt-1 lg:text-sheet-muted-foreground">
                        Allow it in your browser’s settings, then try again. You can also type the number.
                    </p>
                </div>
                <div x-show="state === 'wrong'" x-cloak>
                    <h2 class="text-heading font-semibold">That isn’t an AurumPay code</h2>
                    <p class="mt-1 lg:text-sheet-muted-foreground">
                        Ask for the code on their Card page, or type their account number.
                    </p>
                </div>
            </div>

            <div class="mt-7.5 grid gap-2.5 lg:mt-7 lg:w-80">
                <button type="button" x-on:click="isLive ? stop() : start()" x-bind:disabled="state === 'starting'"
                    class="h-13 rounded-full bg-foreground font-semibold text-background transition-colors duration-150 hover:bg-foreground/85 disabled:opacity-60 lg:bg-sheet-foreground lg:text-sheet lg:hover:bg-sheet-foreground/85"
                    x-text="button">
                        Start camera
                    </button>
                <a href="{{ route('transfer.view') }}"
                    class="inline-flex h-13 items-center justify-center rounded-full border border-background font-semibold text-background transition-colors duration-150 hover:bg-background/10 lg:border-sheet-border lg:text-sheet-foreground lg:hover:bg-sheet-muted">
                        Type the number
                    </a>
            </div>
        </div>
    </div>
</x-layout.page>
