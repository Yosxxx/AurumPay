<!DOCTYPE html>
<html lang="en" data-theme="{{ App\Support\Appearance::theme() }}">
<x-layout.head title="A demo wallet">
    <meta name="description"
        content="AurumPay is a demo wallet: send money, scan a QR code, and see your balance after every payment.">
</x-layout.head>

{{-- On a short phone the words sit higher, so the light starts higher too. --}}

<body class="glow-tall max-lg:[@media(max-height:700px)]:[--deep:40%] max-lg:[@media(max-height:700px)]:[--gold-at:54%]">
    <div
        class="column flex min-h-svh overflow-x-clip flex-col lg:grid lg:min-h-[max(100svh,600px)] lg:grid-cols-[1fr_320px] lg:grid-rows-[auto_1fr_auto]">
        <header class="flex h-19 shrink-0 items-center lg:col-span-2 lg:h-25">
            <x-layout.brand :href="route('home')" />
        </header>

        {{-- The picture is there at once. The 3D model takes its place when it is ready. --}}
        <div class="flex grow items-center justify-center py-4 lg:col-span-2 lg:min-h-0 lg:py-0">
            <div data-card-3d
                class="relative aspect-[1300/1660] h-[clamp(11rem,100svh-26rem,26rem)] drop-shadow-[0_22px_26px_rgb(0_0_0/0.4)] lg:h-[min(56svh,36rem)]">
                <img src="{{ Vite::asset('resources/images/black-card.webp') }}"
                    alt="A black AurumPay card with a gold edge and a gold logo" width="1300" height="1660"
                    fetchpriority="high" class="size-full">
            </div>
        </div>

        <main class="contents text-background">
            <div class="text-background lg:self-end lg:pb-17">
                <h1
                    class="text-title font-semibold uppercase leading-[35px] max-[359px]:text-[28px] max-[359px]:leading-8 lg:text-amount-m lg:leading-14 xl:text-amount-l xl:leading-[72px]">
                        Know where<br>your money went
                    </h1>
                <p class="mt-3 max-w-130 lg:mt-4 lg:text-lead">
                    Send with an account number or a QR code. Every payment shows the balance it left behind.
                </p>
            </div>
            <div class="flex flex-col items-stretch pb-7 pt-7 text-center text-background lg:self-end lg:pb-17 lg:pt-0">
                <x-ui.button :href="route('signup')" class="bg-background! text-foreground! hover:bg-background/85!">
                    Create an account
                </x-ui.button>
                <x-ui.button variant="dark" :href="route('login')"
                    class="mt-1 max-lg:h-12 max-lg:border-transparent max-lg:font-medium lg:mt-3">
                        I already have an account
                    </x-ui.button>
            </div>
        </main>
    </div>

    <x-layout.toast />
</body>

</html>
