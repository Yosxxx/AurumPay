@if ($paginator->hasPages())
    <nav aria-label="Pages" class="flex items-center justify-between gap-4">
        <p class="text-small text-sheet-muted-foreground">{{ $paginator->firstItem() }} to {{ $paginator->lastItem() }}
            of {{ $paginator->total() }}</p>

        <div class="flex gap-2">
            @unless ($paginator->onFirstPage())
                <x-ui.button variant="outline" size="sm" :href="$paginator->previousPageUrl()" rel="prev">Previous</x-ui.button>
            @endunless
            @if ($paginator->hasMorePages())
                <x-ui.button variant="outline" size="sm" :href="$paginator->nextPageUrl()" rel="next">Next</x-ui.button>
            @endif
        </div>
    </nav>
@endif
