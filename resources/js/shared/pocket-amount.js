import { amountSize, format, isAmount, showAmount, typeAmount } from './money';

// What every form with an amount shares: which pocket, how much, and what is left after it.
// Each pocket is a currency with its balance.
export function pocketAmount({ pockets, currency, amount }) {
    return {
        pockets,
        currency,
        amount: amount ?? '',

        get pocket() {
            return this.pockets[this.currency];
        },

        get hasAmount() {
            return isAmount(this.amount) && Number(this.amount) >= 1;
        },

        get total() {
            return format(this.amount, this.pocket);
        },

        get have() {
            return format(this.pocket.balance, this.pocket);
        },

        get missing() {
            return Math.max(0, Number(this.amount || 0) - Number(this.pocket.balance));
        },

        get missingText() {
            return `You need ${format(this.missing, this.pocket)} more.`;
        },

        get keep() {
            return format(Math.max(0, Number(this.pocket.balance) - Number(this.amount || 0)), this.pocket);
        },

        get size() {
            return amountSize(this.total);
        },

        type(event, withSymbol) {
            this.amount = typeAmount(event, this.pocket, withSymbol);
        },

        show(input, withSymbol) {
            showAmount(input, this.amount, this.pocket, withSymbol);
        },
    };
}

// Object spread would run the getters once and keep the answers. This keeps them as getters.
export function combine(...parts) {
    return Object.defineProperties({}, Object.assign({}, ...parts.map(Object.getOwnPropertyDescriptors)));
}
