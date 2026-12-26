@props(['title' => null, 'kind' => 'problem'])

<div role="{{ $kind === 'problem' ? 'alert' : 'status' }}"
    {{ $attributes->class('flex gap-3 rounded-lg bg-sheet-muted px-4 py-4') }}>
    @if ($kind === 'problem')
        <x-heroicon-o-exclamation-triangle class="size-6 shrink-0 text-sheet-destructive" />
    @else
        <x-heroicon-o-information-circle class="size-6 shrink-0" />
    @endif
    <div class="min-w-0 pt-px">
        <p class="font-semibold">{{ $title }}</p>
        <p class="mt-1 text-sheet-muted-foreground">{{ $slot }}</p>
    </div>
</div>
