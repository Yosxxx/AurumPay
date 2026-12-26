import { findAccount, groupAccount, isAccountNumber, readAccount } from '../shared/account-number';

// Looks up the owner once the account number is complete, and suggests their name for the list.
export function recipientForm({ lookup, account, name, error }) {
    return {
        account,
        name,
        owner: '',
        error: error ?? '',

        init() {
            if (!this.error && isAccountNumber(this.account)) {
                this.check();
            }
        },

        get accountText() {
            return groupAccount(this.account);
        },

        type(event) {
            this.account = readAccount(event.target);
            this.owner = '';
            this.error = '';

            if (isAccountNumber(this.account)) {
                this.check();
            }
        },

        async check() {
            const number = this.account;

            try {
                const owner = await findAccount(lookup, number);

                if (this.account === number) {
                    this.owner = owner;
                    this.name ||= owner;
                }
            } catch (error) {
                if (this.account === number) this.error = error.message;
            }
        },
    };
}
