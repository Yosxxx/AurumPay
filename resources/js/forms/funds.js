import { combine, pocketAmount } from '../shared/pocket-amount';

// Add money and Withdraw.
export function fundsForm({ type, ...options }) {
    return combine(pocketAmount(options), {
        busy: false,

        get canSend() {
            return this.hasAmount && !(type === 'withdraw' && this.missing > 0);
        },

        get action() {
            if (type === 'withdraw') {
                return this.hasAmount ? `Withdraw ${this.total}` : 'Withdraw';
            }

            return this.hasAmount ? `Add ${this.total}` : 'Add money';
        },

        choose(currency) {
            this.currency = currency;
            this.amount = '';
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
