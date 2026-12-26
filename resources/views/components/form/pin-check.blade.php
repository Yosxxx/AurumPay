{{--
    The PIN of a payment, or the message that it is locked.

    outcome  what did not happen, for that message: "Nothing was sent."
    mine     false when an error on the page belongs to another form
--}}
@props(['outcome', 'id' => 'pin', 'hint' => null, 'mine' => true])

@if ($mine && $errors->has('pin_locked'))
    <x-ui.notice :title="$errors->first('pin_locked')">
        Five wrong tries. {{ $outcome }}
    </x-ui.notice>
@else
    <x-form.pin :$id :$hint :error="$mine ? $errors->first('pin') : ''" {{ $attributes }} />
@endif
