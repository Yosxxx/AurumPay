<x-layout.auth title="Log in" glow="min-h-82">
    <x-slot:top>
        <a href="{{ route('home') }}" aria-label="AurumPay, first page"
            class="mx-auto mt-29.5 short:mt-6 rounded-sm">
                <x-ui.logo class="h-18.5 text-primary" />
            </a>
    </x-slot:top>

    <div class="mx-auto lg:max-w-100" x-data="loginForm({ seconds: {{ (int) $errors->first('locked') }} })">
        <h1 class="text-subtitle font-semibold lg:text-amount-s">Log in</h1>

        @if ($errors->has('locked'))
            <div x-show="seconds" class="mt-5">
                <x-ui.notice title="Too many tries">
                    <span x-text="wait">You can log in again in {{ $errors->first('locked') }} seconds.</span>
                </x-ui.notice>
            </div>
        @endif

        {{-- The error is about both fields together, because saying which one is wrong would help a thief. --}}
        @php($wrong = $errors->has('email'))
        <form action="{{ route('login.post') }}" method="POST" class="mt-5 space-y-4 lg:mt-7">
            @csrf
            <div @class(['[&_p]:hidden' => $wrong && !$errors->has('password')])>
                <x-form.field name="email" label="Email" type="email" autocomplete="email" required />
            </div>
            <x-form.field name="password" label="Password" type="password" autocomplete="current-password" required
                :error="$errors->first('email')" />
            <x-ui.button type="submit" class="mt-2 w-full" x-bind:disabled="seconds > 0">Log in</x-ui.button>
        </form>

        <p class="mt-2 text-center">
            <a href="{{ route('signup') }}" class="inline-flex h-11 items-center rounded-sm px-2 font-medium">
                <span class="font-normal text-sheet-muted-foreground">New here?</span>&nbsp;Create an account
            </a>
        </p>
    </div>
</x-layout.auth>
