// Counts down after too many wrong passwords, and opens the button again at zero.
export function loginForm({ seconds }) {
    return {
        seconds,

        init() {
            if (!this.seconds) {
                return;
            }

            const end = Date.now() + this.seconds * 1000;
            const timer = setInterval(() => {
                this.seconds = Math.max(0, Math.ceil((end - Date.now()) / 1000));

                if (!this.seconds) clearInterval(timer);
            }, 500);
        },

        get wait() {
            return `You can log in again in ${this.seconds} ${this.seconds === 1 ? 'second' : 'seconds'}.`;
        },
    };
}
