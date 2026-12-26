@props(['currency'])

<svg viewBox="0 0 32 32" aria-hidden="true"
    {{ $attributes->class('shrink-0 rounded-full shadow-[inset_0_0_0_1px_rgb(0_0_0/0.12)]') }}>
    @switch($currency->value)
        @case('IDR')
            <path fill="#fff" d="M0 0h32v32H0z" />
            <path fill="#d7263d" d="M0 0h32v16H0z" />
        @break

        @case('USD')
            <path fill="#c8313e" d="M0 0h32v32H0z" />
            <path fill="#fff" d="M0 4h32v4H0zm0 8h32v4H0zm0 8h32v4H0zm0 8h32v4H0z" />
            <path fill="#26366f" d="M0 0h17v16H0z" />
            <g fill="#fff">
                <circle cx="5.9" cy="5.9" r=".9" />
                <circle cx="10.9" cy="5.9" r=".9" />
                <circle cx="8.4" cy="9.4" r=".9" />
                <circle cx="5.9" cy="12.9" r=".9" />
                <circle cx="10.9" cy="12.9" r=".9" />
            </g>
        @break

        @case('EUR')
            <path fill="#1d3f94" d="M0 0h32v32H0z" />
            <circle cx="16" cy="16" r="9.5" fill="none" stroke="#f7cf3c" stroke-width="2.4"
                stroke-linecap="round" stroke-dasharray=".01 4.964" />
        @break

        @case('JPY')
            <path fill="#fff" d="M0 0h32v32H0z" />
            <circle cx="16" cy="16" r="7.5" fill="#c8193c" />
        @break

        @case('GBP')
            <path fill="#1f3a7d" d="M0 0h32v32H0z" />
            <path stroke="#fff" stroke-width="7" d="m0 0 32 32M32 0 0 32" />
            <path stroke="#c8313e" stroke-width="2.8" d="m0 0 32 32M32 0 0 32" />
            <path stroke="#fff" stroke-width="11" d="M16 0v32M0 16h32" />
            <path stroke="#c8313e" stroke-width="6" d="M16 0v32M0 16h32" />
        @break

        @case('SGD')
            <path fill="#fff" d="M0 0h32v32H0z" />
            <path fill="#d7263d" d="M0 0h32v16H0z" />
            <circle cx="10.5" cy="8" r="4.5" fill="#fff" />
            <circle cx="13.1" cy="8" r="4.5" fill="#d7263d" />
            <g fill="#fff">
                <circle cx="17.6" cy="5.4" r=".8" />
                <circle cx="20.1" cy="7.2" r=".8" />
                <circle cx="19.1" cy="10.1" r=".8" />
                <circle cx="16.1" cy="10.1" r=".8" />
                <circle cx="15.1" cy="7.2" r=".8" />
            </g>
        @break
    @endswitch
</svg>
