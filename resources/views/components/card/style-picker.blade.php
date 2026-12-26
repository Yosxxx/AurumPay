{{-- The four card styles. Needs a page script value named `style`. --}}
<fieldset class="flex justify-between lg:justify-start lg:gap-3 xl:gap-6">
    <legend class="sr-only">Card style</legend>
    @foreach (App\Enums\CardStyle::cases() as $style)
        <label
            class="group flex w-16.5 cursor-pointer flex-col items-center gap-2 text-small text-sheet-muted-foreground has-checked:font-semibold has-checked:text-sheet-foreground">
            <input type="radio" name="card_style" value="{{ $style->value }}" x-model="style" class="peer sr-only"
                @checked(auth()->user()->card_style === $style)>
            <span
                class="rounded-md border-2 border-transparent p-0.5 outline-offset-2 peer-checked:border-primary peer-focus-visible:outline-2">
                <x-card.mini :style="$style->value" :number="substr(auth()->user()->account_number, -4)" />
            </span>
            {{ $style->name }}
        </label>
    @endforeach
</fieldset>
