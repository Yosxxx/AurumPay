// When the balance changed since you last saw it, only the digits that differ roll to their new value.
export function rollBalance() {
    const balance = document.querySelector('[data-balance]');

    if (!balance) {
        return;
    }

    const key = `balance:${balance.dataset.balance}`;
    const now = balance.textContent.trim();
    const before = sessionStorage.getItem(key);
    sessionStorage.setItem(key, now);

    if (!before || before === now || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // Lined up from the right, so cents roll to cents even when a digit is added.
    const old = before.padStart(now.length).slice(-now.length);
    const columns = [];

    const characters = [...now].map((character, index) => {
        const slot = document.createElement('span');

        if (character === old[index] || !/\d/.test(character)) {
            slot.textContent = character;
            return slot;
        }

        const column = document.createElement('span');
        slot.className = 'inline-block h-[1lh] overflow-hidden align-bottom';
        column.className = 'flex flex-col';
        column.append(...[old[index], character].map((text) => {
            const line = document.createElement('span');
            line.textContent = /\d/.test(text) ? text : '\u00a0';
            return line;
        }));
        slot.append(column);
        columns.push(column);
        return slot;
    });

    balance.replaceChildren(...characters);

    const rolls = columns.map((column, index) =>
        column.animate([{ transform: 'translateY(0)' }, { transform: 'translateY(-50%)' }], {
            duration: 600,
            delay: 250 + index * 60,
            easing: 'cubic-bezier(0.2, 0.8, 0.2, 1)',
            fill: 'both',
        }).finished,
    );

    Promise.all(rolls).then(() => (balance.textContent = now));
}
