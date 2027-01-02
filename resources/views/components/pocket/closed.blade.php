@props(['currencies'])

<ul class="group-list">
    @foreach ($currencies as $currency)
        <li class="flex h-17 items-center gap-3">
            <x-pocket.row :$currency />
            <form action="{{ route('pockets.store') }}" method="POST">
                @csrf
                <input type="hidden" name="currency" value="{{ $currency->value }}">
                <x-ui.button type="submit" variant="outline" size="sm"
                    aria-label="Open a {{ $currency->word() }} pocket">Open</x-ui.button>
            </form>
        </li>
    @endforeach
</ul>
