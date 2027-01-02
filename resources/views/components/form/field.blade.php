{{--
    A label, an input, and the hint or error below it.
    problem  the name of a value in the page script with an error that shows up without a reload
--}}
@props([
    'name',
    'label',
    'id' => null,
    'type' => 'text',
    'hint' => null,
    'value' => null,
    'error' => null,
    'problem' => null,
    'send' => true,
])

@php
    $id ??= $name;
    $error ??= $errors->first($name);
    // Passwords and PINs are never sent back to the page.
    $value = $type === 'password' ? null : old($name, $value);
    $wrong = 'border-[1.5px] border-sheet-destructive pr-11';
@endphp

<div>
    <label for="{{ $id }}" class="mb-2 block text-small font-medium">{{ $label }}</label>
    <div class="relative">
        <input id="{{ $id }}" type="{{ $type }}"
            @if ($send) name="{{ $name }}" @endif
            @if ($value !== null && !$attributes->has('x-model')) value="{{ $value }}" @endif
            @if ($error) aria-invalid="true" @endif
            @if ($problem || $error || $hint || isset($help)) aria-describedby="{{ $id }}-help" @endif
            @if ($problem) x-bind:class="{{ $problem }} && '{{ $wrong }}'" x-bind:aria-invalid="!!{{ $problem }}" @endif
            {{ $attributes->class(['h-13 w-full min-w-0 rounded-md bg-sheet-field px-4 text-input outline-hidden placeholder:text-sheet-muted-foreground', $wrong => $error]) }}>
        @if ($problem || $error)
            <span aria-hidden="true" @if ($problem) x-show="{{ $problem }}" x-cloak @endif
                class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-sheet-destructive">
                <x-heroicon-o-exclamation-circle class="size-5" />
            </span>
        @endif
    </div>
    @if ($problem || $error || $hint || isset($help))
        <p id="{{ $id }}-help" class="mt-2 text-small text-sheet-muted-foreground">
            @if ($problem)
                <span x-show="{{ $problem }}" x-text="{{ $problem }}" x-cloak
                    class="text-sheet-destructive"></span>
                <span x-show="!{{ $problem }}">{{ $help ?? $hint }}</span>
            @elseif ($error)
                <span class="text-sheet-destructive">{{ $error }}</span>
            @else
                {{ $help ?? $hint }}
            @endif
        </p>
    @endif
</div>
