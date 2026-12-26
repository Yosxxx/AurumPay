@props(['name', 'account'])

<span aria-hidden="true" class="square">{{ App\Support\Text::initials($name) }}</span>
<span class="flex min-w-0 grow flex-col gap-px">
    <span class="truncate font-medium">{{ $name }}</span>
    <span class="text-small text-sheet-muted-foreground">{{ App\Support\Money::account($account) }}</span>
</span>
<x-heroicon-o-chevron-right class="size-4.5 shrink-0 text-sheet-muted-foreground" />
