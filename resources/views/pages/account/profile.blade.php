@php
    $user = auth()->user();
    [$firstName, $lastName] = array_pad(explode(' ', $user->name, 2), 2, '');
@endphp

<x-layout.page title="Your account" :back="route('dashboard.more')" glow="min-h-51 [--d:61%] lg:min-h-65 lg:[--d:71%]">
    <x-slot:top>
        <h1 class="mt-6 text-title font-semibold lg:mt-13 lg:text-amount-m">Your account</h1>
    </x-slot:top>

    <div class="lg:grid lg:grid-cols-[minmax(0,640px)_minmax(0,480px)] lg:justify-between lg:gap-12 lg:pt-1">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 items-start gap-3 lg:gap-4">
                <x-form.field name="first_name" label="First name" :value="$firstName" autocomplete="given-name"
                    maxlength="100" required />
                <x-form.field name="last_name" label="Last name" :value="$lastName" autocomplete="family-name"
                    maxlength="100" required />
            </div>
            <x-form.field name="email" label="Email" type="email" :value="$user->email" autocomplete="email"
                required />
            <div class="grid items-start gap-4 lg:grid-cols-2">
                <x-form.field name="password" label="New password" type="password" autocomplete="new-password"
                    minlength="8" hint="Leave empty to keep the old one" />
                <x-form.field name="password_confirmation" label="Repeat new password" type="password"
                    autocomplete="new-password" />
            </div>
            <x-form.field name="current_password" label="Current password" type="password"
                autocomplete="current-password" hint="Needed to change your email or password" />
            <x-ui.button type="submit" class="mt-2 w-full lg:w-70">Save changes</x-ui.button>
        </form>

        <section aria-labelledby="info" class="hidden lg:block">
            <h2 id="info" class="text-input font-semibold">Account info</h2>
            <dl class="group-list mt-2">
                <x-ui.info-row label="Account number" :copy="$user->account_number">
                    {{ App\Support\Money::account($user->account_number) }}
                </x-ui.info-row>
                <x-ui.info-row label="Member since">
                    {{ App\Support\LocalTime::format($user->created_at, 'F Y') }}
                </x-ui.info-row>
            </dl>
            <form action="{{ route('logout') }}" method="POST" class="mt-6">
                @csrf
                <x-ui.button type="submit" variant="outline" class="w-50">Log out</x-ui.button>
            </form>
        </section>
    </div>
</x-layout.page>
