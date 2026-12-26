import { findAccount, groupAccount, isAccountNumber, readAccount } from '../shared/account-number';
import { combine, pocketAmount } from '../shared/pocket-amount';

const BIG_SCREEN = window.matchMedia('(min-width: 1024px)');

// Sending money. On a phone it takes three steps: 1 who, 2 how much, 3 check and PIN.
// A big screen shows all of them at once.
export function sendForm({ lookup, people, account, notes, step, ...options }) {
    return combine(pocketAmount(options), {
        step: 1,
        account,
        notes,
        name: '',
        accountError: '',
        amountError: '',
        checking: null,
        busy: false,

        async init() {
            this.$watch('amount', () => (this.amountError = ''));

            // The account is already known after a QR code, a tap on a person, or an error on a later step.
            if (this.account && step !== 1 && (await this.findName())) {
                this.step = step ?? 2;
            }
        },

        get accountText() {
            return groupAccount(this.account);
        },

        get initials() {
            const words = this.name.split(' ').slice(0, 2);

            return words.map((word) => word.charAt(0).toUpperCase()).join('');
        },

        typeAccount(event) {
            const input = event.target;
            this.account = readAccount(input);
            this.name = '';
            this.accountError = '';

            if (isAccountNumber(this.account)) {
                this.findName();
            }
        },

        go(step) {
            this.step = step;
            // Alpine shows the step a moment later, and a hidden field cannot take the focus.
            setTimeout(() => {
                window.scrollTo(0, 0);
                this.$root.querySelector(`[data-focus="${step}"]`)?.focus();
            }, 50);
        },

        // The arrow in the header: one step back, then out of the form.
        back(home) {
            if (this.step > 1) {
                this.go(this.step - 1);
            } else if (history.length > 1) {
                history.back();
            } else {
                location.assign(home);
            }
        },

        choose(person) {
            this.account = person.account;
            this.name = person.name;
            this.accountError = '';

            if (!BIG_SCREEN.matches) {
                this.go(2);
            }
        },

        // Asks the server only once for the same number, also when Continue comes right after the last digit.
        findName() {
            const number = this.account;
            const saved = people.find((person) => person.account === number);

            if (saved) {
                this.name = saved.name;
            }

            if (this.name) {
                return Promise.resolve(true);
            }

            if (this.checking?.number !== number) {
                this.checking = { number, answer: this.askServer(number) };
            }

            return this.checking.answer;
        },

        async askServer(number) {
            // Someone can type another number while the answer is on its way.
            const isStillWanted = () => this.account === number;

            try {
                const name = await findAccount(lookup, number);
                if (isStillWanted()) this.name = name;

                return true;
            } catch (error) {
                if (isStillWanted()) this.accountError = error.message;

                return false;
            } finally {
                if (this.checking?.number === number) this.checking = null;
            }
        },

        async next() {
            if (this.step === 1) {
                if (await this.findName()) this.go(2);
            } else if (this.checkAmount()) {
                this.go(3);
            }
        },

        checkAmount() {
            this.amountError = this.hasAmount ? '' : `Enter at least ${this.pocket.symbol}1`;

            return this.hasAmount && !this.missing;
        },

        // Enter and the main button do the same on every step. Only the last one sends the form.
        async submit(event) {
            if (this.busy) {
                event.preventDefault();
                return;
            }

            if (!BIG_SCREEN.matches && this.step < 3) {
                event.preventDefault();
                this.next();
                return;
            }

            if (this.name && this.checkAmount()) {
                this.busy = true;
                return;
            }

            event.preventDefault();
            await this.findName();
        },
    });
}
