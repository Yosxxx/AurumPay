@props(['currency', 'amount' => null])

<x-pocket.flag :$currency class="size-10.5" />
<span class="flex min-w-0 grow flex-col gap-px pl-1">
    <span class="truncate font-medium">{{ $currency->label() }}</span>
    <span class="text-small text-sheet-muted-foreground">{{ $currency->value }}</span>
</span>
@if ($amount !== null)
    <span class="font-medium">{{ $currency->format($amount) }}</span>
@endif
