{{-- Log in and Create an account: a glow above the form on a phone, beside it on a big screen. --}}
@props(['title', 'glow' => ''])

<!DOCTYPE html>
<html lang="en" data-theme="{{ App\Support\Appearance::theme() }}">
<x-layout.head :$title />

<body>
    <div class="flex min-h-svh flex-col lg:grid lg:grid-cols-[4fr_5fr] lg:p-4">
        <div
            class="hidden flex-col justify-between rounded-xl px-10 pb-11 pt-13 glow-tall [--deep:67%] [--gold-at:85%] lg:flex">
            <a href="{{ route('home') }}" aria-label="AurumPay, first page"
                class="mx-auto mt-[18.5svh] rounded-sm">
                    <x-ui.logo class="h-37.5 text-primary" />
                </a>
            <p
                class="text-[36px] font-semibold uppercase leading-9 tracking-[-0.03em] xl:text-amount-s xl:leading-[42px] text-background">
                    Know where<br>your money went
                </p>
        </div>

        <div class="glow flex flex-col lg:hidden {{ $glow }}">
            <div class="column flex grow flex-col pb-10 pt-4">{{ $top }}</div>
        </div>

        <main class="max-lg:sheet relative flex max-lg:-mt-7 grow flex-col lg:justify-center">
            <div class="mx-auto w-full max-w-[640px] px-5 pb-10 pt-6 lg:max-w-none lg:px-10 lg:py-10">
                {{ $slot }}
                </div>
        </main>
    </div>
</body>

</html>
