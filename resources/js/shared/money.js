// A currency here is { code, symbol, decimals }, as Currency::forScript() sends it.
// An amount is plain text with a dot, such as "1250.50", so it never loses a cent to floating point.

const PLAIN = /^\d+(\.\d+)?$/;

export const isAmount = (amount) => PLAIN.test(amount) && Number(amount) > 0;

// "1250.5" becomes "1,250.50"
export function number(amount, currency) {
    return Number(amount || 0).toLocaleString('en-US', {
        minimumFractionDigits: currency.decimals,
        maximumFractionDigits: currency.decimals,
    });
}

export const format = (amount, currency) => currency.symbol + number(amount, currency);

// amount x rate, cut off after the last cent, exactly like the server does it.
export function multiply(amount, rate, decimals) {
    const [a, aSize] = toWhole(amount);
    const [b, bSize] = toWhole(rate);
    const extra = aSize + bSize - decimals;
    const product = a * b;
    const whole = extra >= 0 ? product / 10n ** BigInt(extra) : product * 10n ** BigInt(-extra);

    return fromWhole(whole, decimals);
}

function toWhole(text) {
    const [whole, part = ''] = String(text || '0').split('.');

    return [BigInt(whole + part), part.length];
}

function fromWhole(whole, decimals) {
    const digits = whole.toString().padStart(decimals + 1, '0');

    return decimals ? `${digits.slice(0, -decimals)}.${digits.slice(-decimals)}` : digits;
}

// Always from the stronger currency, because 1 IDR = $0.0001 says nothing. The server writes it the same way.
export function rateText(rate, from, to) {
    if (Number(rate) < 1) {
        return rateText(1 / Number(rate), to, from);
    }

    const digits = Number(rate) >= 100 ? 2 : 4;
    const text = Number(rate).toLocaleString('en-US', { minimumFractionDigits: digits, maximumFractionDigits: digits });

    return `1 ${from.code} = ${to.symbol}${text.replace(/\.00$/, '')}`;
}

// Smaller letters for longer amounts, so they fit a phone. Home and the receipts use the same limits.
export function amountSize(text) {
    if (text.length <= 8) return 'text-amount-l';
    if (text.length <= 11) return 'text-amount-m';
    if (text.length <= 14) return 'text-amount-s';

    return 'text-title';
}

// What someone typed, without the symbol and the commas.
function clean(text, currency) {
    const symbolless = text.replace(currency.symbol, '').replace(/[^\d.]/g, '');
    const [whole, ...parts] = symbolless.split('.');
    const digits = whole.replace(/^0+(?=\d)/, '').slice(0, 11);

    if (!currency.decimals || !parts.length) {
        return digits;
    }

    return `${digits || '0'}.${parts.join('').slice(0, currency.decimals)}`;
}

// Commas while typing, without filling in cents that are not there yet.
function grouped(amount, currency, withSymbol) {
    if (amount === '') {
        return '';
    }

    const [whole, part] = amount.split('.');
    const text = whole.replace(/\B(?=(\d{3})+$)/g, ',') + (part === undefined ? '' : `.${part}`);

    return withSymbol ? currency.symbol + text : text;
}

// Writes the commas while someone types and keeps the cursor where it was. Returns the plain amount.
export function typeAmount(event, currency, withSymbol = false) {
    const input = event.target;

    // A typed comma is a decimal point. The commas between thousands come from here, not from the keyboard.
    if (event.data === ',') {
        const at = input.selectionStart;
        input.value = `${input.value.slice(0, at - 1)}.${input.value.slice(at)}`;
        input.setSelectionRange(at, at);
    }

    const after = input.value.slice(input.selectionStart).replace(/[^\d.]/g, '').length;
    const amount = clean(input.value, currency);
    input.value = grouped(amount, currency, withSymbol);

    let at = input.value.length;

    for (let left = after; left > 0 && at > 0; at--) {
        if (/[\d.]/.test(input.value[at - 1])) left--;
    }

    input.setSelectionRange(at, at);

    return amount;
}

// Shows an amount that something else changed: a button, another field, or another currency.
export function showAmount(input, amount, currency, withSymbol = false) {
    const text = grouped(clean(amount, currency), currency, withSymbol);

    if (input.value !== text) {
        input.value = text;
    }
}
