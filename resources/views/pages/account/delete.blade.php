<x-layout.page title="Delete your account" :back="route('dashboard.more')" glow="min-h-51 [--d:61%] lg:min-h-65 lg:[--d:71%]">
    <x-slot:top>
        <h1 class="mt-6 text-title font-semibold lg:mt-13 lg:text-amount-m">Delete account</h1>
    </x-slot:top>
    <div class="lg:max-w-120">
        <x-account.delete-form />
    </div>
</x-layout.page>
