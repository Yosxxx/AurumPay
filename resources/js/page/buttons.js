const BIG_SCREEN = window.matchMedia('(min-width: 1024px)');

// Buttons that work the same on every page:
// data-open     opens a window
// data-window   a link to a page, that opens a window instead on a big screen
// data-close    closes the window it is in
// data-copy     copies its text
export function startPageButtons() {
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-open], [data-window], [data-close], [data-copy]');

        if (button?.dataset.open) {
            document.getElementById(button.dataset.open).showModal();
        } else if (button?.dataset.window) {
            const other = document.getElementById(button.dataset.window);

            if (other && BIG_SCREEN.matches && !event.ctrlKey && !event.metaKey && !event.shiftKey) {
                event.preventDefault();
                other.showModal();
            }
        } else if (button?.dataset.copy) {
            copy(button);
        } else if (button) {
            button.closest('dialog').close();
        } else if (event.target instanceof HTMLDialogElement && isOutside(event)) {
            event.target.close();
        }
    });

    // The server marks a window when its form came back with an error.
    document.querySelector('dialog[data-open-now]')?.showModal();
}

function isOutside(event) {
    const box = event.target.getBoundingClientRect();

    return event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom;
}

async function copy(button) {
    const label = button.querySelector('[data-label]');

    try {
        await navigator.clipboard.writeText(button.dataset.copy);
    } catch {
        if (label) flash(label, 'Could not copy');
        return;
    }

    if (label) {
        flash(label, 'Copied');
        return;
    }

    const icons = [button.querySelector('[data-before]'), button.querySelector('[data-after]')];
    const toggle = () => icons.forEach((icon) => icon.classList.toggle('hidden'));

    if (icons[1].classList.contains('hidden')) {
        toggle();
        setTimeout(toggle, 2000);
    }
}

function flash(label, text) {
    label.dataset.text ??= label.textContent;
    label.textContent = text;
    clearTimeout(label.timer);
    label.timer = setTimeout(() => (label.textContent = label.dataset.text), 2000);
}

// Going back can show a page exactly as it was left, with old balances and a used form. Load it again instead.
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});
