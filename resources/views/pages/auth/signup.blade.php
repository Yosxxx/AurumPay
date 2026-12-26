<x-layout.auth title="Create an account" glow="min-h-51">
    <x-slot:top>
        <a href="{{ route('home') }}" aria-label="Back"
            class="-ml-3 inline-flex size-11 items-center justify-center rounded-full">
            <x-heroicon-o-arrow-left class="size-5.5" />
        </a>
        <h1 class="mt-6 text-title font-semibold">Create an account</h1>
    </x-slot:top>

    <div class="mx-auto lg:max-w-135">
        <h1 class="mb-6 hidden text-amount-s font-semibold lg:block">Create an account</h1>

        <form action="{{ route('signup.post') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 items-start gap-3 lg:gap-4">
                <x-form.field name="first_name" label="First name" autocomplete="given-name" maxlength="100" required />
                <x-form.field name="last_name" label="Last name" autocomplete="family-name" maxlength="100" required />
            </div>
            <x-form.field name="email" label="Email" type="email" autocomplete="email" required />
            <div class="grid items-start gap-4 lg:grid-cols-2">
                <x-form.field name="password" label="Password" type="password" autocomplete="new-password"
                    minlength="8" required hint="At least 8 characters" />
                <x-form.field name="password_confirmation" label="Repeat password" type="password"
                    autocomplete="new-password" required />
            </div>
            <div class="grid grid-cols-2 items-start gap-3 lg:gap-4">
                <x-form.pin label="New PIN" hint="6 digits, for each payment" />
                <x-form.pin id="pin_confirmation" name="pin_confirmation" label="Repeat PIN" />
            </div>
            <x-ui.button type="submit" class="mt-2 w-full">Create account</x-ui.button>
        </form>

        <p class="mt-2 text-center">
            <a href="{{ route('login') }}" class="inline-flex h-11 items-center rounded-sm px-2 font-medium">
                <span class="font-normal text-sheet-muted-foreground">Already have an account?</span>&nbsp;Log in
            </a>
        </p>
    </div>
</x-layout.auth>
