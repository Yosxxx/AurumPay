<a {{ $attributes->class('inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-foreground/16 text-small font-semibold text-foreground transition-colors duration-150 hover:bg-foreground/24') }}
    aria-label="Your account, {{ auth()->user()->name }}">
        {{ App\Support\Text::initials(auth()->user()->name) }}
    </a>
