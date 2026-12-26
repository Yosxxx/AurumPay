@props(['user'])

{{-- Real white, not a token: cameras need the contrast, also around the code. --}}
<div
    {{ $attributes->class('flex h-86 w-60 shrink-0 flex-col justify-between rounded-2xl border border-black/15 bg-white px-5 py-4.5 font-medium text-background shadow-floating sm:h-103 sm:w-72 sm:rounded-xl sm:px-6 sm:py-5.5') }}>
    <span>Scan to pay me</span>
    <span class="mx-auto [&_svg]:size-47 sm:[&_svg]:size-57" role="img"
        aria-label="QR code with your account number">{{ app(App\Services\QrCodeService::class)->svg($user->account_number) }}</span>
    <span class="truncate">{{ $user->name }}</span>
</div>
