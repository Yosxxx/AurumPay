<a {{ $attributes->class('inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-primary text-small font-semibold text-primary-foreground transition-colors duration-150 hover:bg-primary/85') }}
    aria-label="Your account, {{ auth()->user()->name }}">
        {{ App\Support\Text::initials(auth()->user()->name) }}
    </a>
