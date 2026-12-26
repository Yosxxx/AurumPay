import { amountSize, format, multiply, number, rateText } from '../shared/money';
import { combine, pocketAmount } from '../shared/pocket-amount';

export function convertForm({ rates, currencies, to, ...options }) {
    return combine(pocketAmount(options), {
        to,
        busy: false,

        get target() {
            return this.pockets[this.to] ?? currencies[this.to];
        },

        // The exact rate goes back with the form, so the server can tell when it has changed.
        get rate() {
            return rates?.[this.currency][this.to] ?? '';
        },

        get rateText() {
            return this.rate ? rateText(this.rate, this.pocket, this.target) : '';
        },

        get result() {
            return this.rate ? multiply(this.amount, this.rate, this.target.decimals) : '0';
        },

        get resultText() {
            return format(this.result, this.target);
        },

        get resultNumber() {
            return number(this.result, this.target);
        },

        get resultSize() {
            return amountSize(this.resultText);
        },

        get targetHave() {
            return this.pockets[this.to] ? `You have ${format(this.target.balance, this.target)}` : 'Opens a new pocket';
        },

        get canSend() {
            return this.hasAmount && !this.missing && Number(this.result) > 0;
        },

        get canSwap() {
            return this.to in this.pockets;
        },

        // Picking the currency of the other side swaps the two.
        chooseFrom(code) {
            if (code === this.to) {
                this.to = this.currency;
            }

            this.currency = code;
        },

        chooseTo(code) {
            if (code === this.currency) {
                this.swap();
            } else {
                this.to = code;
            }
        },

        // The amount that came out becomes the amount that goes in.
        swap() {
            if (!this.canSwap) {
                return;
            }

            const result = this.result;
            [this.currency, this.to] = [this.to, this.currency];
            this.amount = Number(result) > 0 ? result : '';
        },

        submit(event) {
            if (this.busy || !this.canSend) {
                event.preventDefault();
                return;
            }

            this.busy = true;
        },
    });
}
