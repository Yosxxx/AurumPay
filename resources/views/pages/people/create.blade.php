<x-layout.page title="Add person" :back="route('recipients.index')" glow="min-h-51 [--d:61%] lg:min-h-65 lg:[--d:71%]">
    <x-slot:top>
        <h1 class="mt-6 text-title font-semibold lg:mt-13 lg:text-amount-m">Add person</h1>
    </x-slot:top>
    <div class="lg:max-w-120">
        <x-people.form />
    </div>
</x-layout.page>
