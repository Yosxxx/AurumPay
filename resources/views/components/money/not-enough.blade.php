{{-- Shows up while typing, as soon as the amount is more than the pocket holds. --}}
<div x-show="missing > 0" x-cloak {{ $attributes }}>
    <x-ui.notice title="Not enough money">
        <span x-text="missingText"></span>
    </x-ui.notice>
</div>
