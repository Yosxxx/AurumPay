{{-- A new key for every form shown, so pressing Send twice cannot move money twice. --}}
<input type="hidden" name="idempotency_key" value="{{ Str::uuid() }}">
