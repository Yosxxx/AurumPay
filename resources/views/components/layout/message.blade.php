{{-- A page with only a message: something went wrong, and here is the way on. --}}
@props(['title', 'heading', 'icon'])

<x-layout.page :$title :back="route('home')" :menu="auth()->check()" glow="min-h-51 [--d:61%] lg:min-h-65 lg:[--d:71%]">
    <x-slot:top>
        <h1 class="mt-6 text-title font-semibold lg:mt-13 lg:text-amount-m">{{ $title }}</h1>
    </x-slot:top>
    <x-ui.empty :title="$heading" :$icon class="pt-15 lg:pt-32">
        {{ $slot }}
        <x-slot:action>{{ $action ?? '' }}</x-slot:action>
    </x-ui.empty>
</x-layout.page>
