const SECONDS = 4;

// The short message after an action. It waits while the pointer is on it.
export function toast() {
    let timer = null;

    return {
        open: true,

        init() {
            this.leaveSoon();
        },

        leaveSoon() {
            timer = setTimeout(() => (this.open = false), SECONDS * 1000);
        },

        stay() {
            clearTimeout(timer);
        },
    };
}
