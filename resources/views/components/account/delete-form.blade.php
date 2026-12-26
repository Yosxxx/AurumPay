@props(['inWindow' => false])

@php
    $left = auth()->user()->sortedPockets()->filter(fn($pocket) => $pocket->balance > 0)->map->formatted();
@endphp

<form action="{{ route('account.destroy') }}" method="POST">
    @csrf
    <p>Your name, email, card, pockets and saved people are deleted. You can’t undo this.</p>
    <p class="mt-3 text-sheet-muted-foreground">People you paid keep the payment in their history, but without your name.</p>
    @if ($left->isNotEmpty())
        <x-ui.notice title="You still have money" class="mt-5">    You lose {{ $left->join(', ', ' and ') }}. It’s only demo money.
        </x-ui.notice>
    @endif
    <div class="mt-5">
        <x-form.field name="password" :id="$inWindow ? 'window-delete-password' : 'delete-password'" label="Your password" type="password"
            autocomplete="current-password" required :error="$errors->deletion->first('password')" />
    </div>
    <div class="mt-6 grid gap-2.5">
        <x-ui.button type="submit" variant="danger">Delete my account</x-ui.button>
        @if ($inWindow)
            <x-ui.button variant="outline" data-close>Keep my account</x-ui.button>
        @else
            <x-ui.button variant="outline" :href="route('dashboard.more')">Keep my account</x-ui.button>
        @endif
    </div>
</form>
