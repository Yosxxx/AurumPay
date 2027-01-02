@php($user = auth()->user())

<x-layout.page title="More" :back="route('dashboard.overview')" menu glow="min-h-68 [--d:57%] lg:min-h-65 lg:[--d:71%]">
    <x-slot:top>
        <div class="mt-5 flex items-center gap-4 lg:mt-12">
            <span aria-hidden="true"
                class="inline-flex size-16 shrink-0 items-center justify-center rounded-full bg-foreground/16 text-heading font-semibold text-foreground">
                {{ App\Support\Text::initials($user->name) }}
            </span>
            <div class="min-w-0">
                <h1 class="truncate text-subtitle font-semibold">{{ $user->name }}</h1>
                <p class="truncate text-foreground/80">{{ $user->email }}</p>
            </div>
        </div>
    </x-slot:top>

    <ul class="group-list lg:max-w-120">
        <x-ui.menu-link label="Pockets" icon="wallet" :href="route('pockets.index')" />
        <x-ui.menu-link label="People" icon="users" :href="route('recipients.index')" />
        <x-ui.menu-link label="Appearance" icon="swatch" :href="route('appearance.view')" />
        <x-ui.menu-link label="Your account" icon="user" :href="route('profile.view')" />
        <li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="row h-16.5">
                    <span aria-hidden="true" class="square">
                        <x-heroicon-o-arrow-right-start-on-rectangle class="size-5" />
                    </span>
                    <span class="pl-1 text-input font-medium">Log out</span>
                </button>
            </form>
        </li>
        <li>
            <a href="{{ route('account.delete') }}" data-window="delete-account" class="row h-16.5 text-sheet-destructive">
                <span aria-hidden="true" class="square text-sheet-destructive">
                    <x-heroicon-o-trash class="size-5" />
                </span>
                <span class="pl-1 text-input font-medium">Delete account</span>
            </a>
        </li>
    </ul>

    <x-ui.window id="delete-account" title="Delete your account?" :open="$errors->deletion->any()">
        <x-account.delete-form in-window />
    </x-ui.window>
</x-layout.page>
