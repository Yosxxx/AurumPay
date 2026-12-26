@props(['id' => 'pin', 'name' => 'pin', 'label' => 'PIN', 'hint' => null, 'error' => null])

<x-form.field :$id :$name :$label :$hint :$error type="password" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
    title="6 digits" autocomplete="off" required {{ $attributes }} />
