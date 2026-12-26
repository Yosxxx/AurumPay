// The two dots under your card and your QR code. They follow the swipe.
export function startCards() {
    const list = document.querySelector('[data-cards]');

    if (!list) {
        return;
    }

    const parts = document.querySelectorAll('[data-for-card]');
    const update = () => {
        const isCode = list.scrollLeft > (list.scrollWidth - list.clientWidth) / 2;
        parts.forEach((part) => part.toggleAttribute('data-off', (part.dataset.forCard === 'code') !== isCode));
    };

    list.addEventListener('scroll', update, { passive: true });

    // "Show my QR code" comes here with #code.
    if (window.location.hash === '#code') {
        list.scrollLeft = list.scrollWidth;
    }

    update();
}
