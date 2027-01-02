@php
    use App\Support\Appearance;

    $user = auth()->user();
    $option =
        'group flex cursor-pointer flex-col items-center gap-2 text-sheet-muted-foreground has-checked:font-semibold has-checked:text-sheet-foreground';
    $picture =
        'flex h-30 w-full items-center justify-center rounded-lg border-2 border-transparent bg-sheet-muted outline-offset-2 peer-checked:border-primary peer-focus-visible:outline-2';
@endphp

<x-layout.page title="Appearance" :back="route('dashboard.more')" menu glow="min-h-47 [--d:62%] lg:min-h-65 lg:[--d:71%]">
    <x-slot:top>
        <h1 class="mt-4 text-title font-semibold lg:mt-13 lg:text-amount-m">Appearance</h1>
    </x-slot:top>

    <div class="lg:grid lg:grid-cols-[480px_minmax(0,640px)] lg:gap-20 lg:pt-2">
        <form action="{{ route('appearance.update') }}" method="POST" x-data="appearanceForm" x-on:change="save()"
            data-menu="{{ Appearance::menu() }}" @if (Appearance::hidesMenu()) data-hides @endif>
            @csrf
            <fieldset>
                <legend class="mb-3 text-input font-semibold">Theme</legend>
                <div class="grid grid-cols-3 gap-3">
                    @foreach (['dark' => 'Dark', 'light' => 'Light', 'auto' => 'Automatic'] as $value => $label)
                        <label class="{{ $option }}">
                            <input type="radio" name="theme" value="{{ $value }}" class="peer sr-only"
                                @checked(Appearance::theme() === $value)>
                            <span class="{{ $picture }}">
                                <x-account.tiny-screen :theme="$value" />
                            </span>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="mt-8 lg:hidden">
                <legend class="mb-3 text-input font-semibold">Menu</legend>
                <div class="grid grid-cols-2 gap-3">
                    @foreach (['floating' => 'Floating', 'docked' => 'Docked'] as $value => $label)
                        <label class="{{ $option }}">
                            <input type="radio" name="menu" value="{{ $value }}" class="peer sr-only"
                                @checked(Appearance::menu() === $value)>
                            <span class="{{ $picture }}">
                                <x-account.tiny-screen theme="dark" :menu="$value" />
                            </span>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <label class="mt-8 flex cursor-pointer items-center justify-between gap-4 lg:hidden">
                <span>
                    <span class="block text-input font-medium">Hide while scrolling</span>
                    <span class="block text-small text-sheet-muted-foreground">It comes back when you scroll up</span>
                </span>
                <input type="checkbox" role="switch" name="hide_menu" value="1" class="peer sr-only"
                    @checked(Appearance::hidesMenu())>
                <span aria-hidden="true"
                    class="h-8 w-13 shrink-0 rounded-full bg-sheet-border p-1 outline-offset-2 transition-colors duration-150 peer-checked:bg-primary peer-focus-visible:outline-2 peer-checked:*:translate-x-5">
                        <span class="block size-6 rounded-full bg-white transition-transform duration-150"></span>
                    </span>
            </label>

            <noscript>
                <x-ui.button type="submit" class="mt-6">Save</x-ui.button>
            </noscript>
        </form>

        <section aria-labelledby="style" class="max-lg:hidden">
            <h2 id="style" class="mb-3 text-input font-semibold">Card style</h2>
            <div class="flex items-center gap-4">
                <x-card.mini :style="$user->card_style->value" :number="substr($user->account_number, -4)" />
                <p>
                    <span class="block font-medium">{{ $user->card_style->name }}</span>
                    <span class="block text-small text-sheet-muted-foreground">You can change it whenever you like.</span>
                </p>
                <x-ui.button variant="outline" size="sm" :href="route('card.style')" class="ml-3">Change</x-ui.button>
            </div>
        </section>
    </div>
</x-layout.page>
