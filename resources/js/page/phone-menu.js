// Moves the phone menu away while you scroll down, and back when you scroll up.
// Only when that was chosen, or when a phone lies on its side and the menu would cover too much.
export function startPhoneMenu() {
    const menu = document.querySelector('[data-phone-menu]');

    if (!menu) {
        return;
    }

    let before = window.scrollY;

    window.addEventListener(
        'scroll',
        () => {
            const now = window.scrollY;
            const isAtEnd = now + window.innerHeight >= document.documentElement.scrollHeight - 8;

            if (Math.abs(now - before) < 8) {
                return;
            }

            const hides = 'hides' in menu.dataset || window.innerHeight <= 480;
            menu.toggleAttribute('data-away', hides && now > before && now > 80 && !isAtEnd);
            before = now;
        },
        { passive: true },
    );
}
