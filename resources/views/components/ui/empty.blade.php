@props(['title', 'icon'])

<div {{ $attributes->class('flex flex-col items-center text-center') }}>
    <span aria-hidden="true" class="mb-4 inline-flex size-16 items-center justify-center rounded-full bg-sheet-muted">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="size-7" />
    </span>
    <h2 class="text-heading font-semibold">{{ $title }}</h2>
    <p class="mt-1 max-w-75 text-sheet-muted-foreground">{{ $slot }}</p>
    @isset($action)
        <div class="mt-5 [&>*]:w-60">{{ $action }}</div>
    @endisset
</div>
