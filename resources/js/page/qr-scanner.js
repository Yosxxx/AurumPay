import { isAccountNumber } from '../shared/account-number';

// Reads an AurumPay code with the camera. States: ready, starting, on, blocked, wrong.
export function scanner({ sendUrl }) {
    let stream = null;
    let readCode = null;
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d', { willReadFrequently: true });

    return {
        state: 'ready',

        get isLive() {
            return this.state === 'on';
        },

        get button() {
            if (this.isLive) return 'Stop camera';

            return this.state === 'blocked' || this.state === 'wrong' ? 'Try again' : 'Start camera';
        },

        async start() {
            this.state = 'starting';

            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                // Loaded only here, because no other page needs it.
                readCode = (await import('jsqr')).default;
                this.$refs.video.srcObject = stream;
                await this.$refs.video.play();
                this.state = 'on';
                requestAnimationFrame(() => this.scan());
            } catch {
                this.stop('blocked');
            }
        },

        stop(state = 'ready') {
            stream?.getTracks().forEach((track) => track.stop());
            stream = null;
            this.$refs.video.srcObject = null;
            this.state = state;
        },

        destroy() {
            this.stop();
        },

        scan() {
            if (!stream) {
                return;
            }

            const video = this.$refs.video;

            if (video.readyState === video.HAVE_ENOUGH_DATA) {
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0);

                const image = context.getImageData(0, 0, canvas.width, canvas.height);
                const code = readCode(image.data, image.width, image.height, { inversionAttempts: 'dontInvert' });

                if (code && isAccountNumber(code.data)) {
                    this.stop('starting');
                    window.location.href = `${sendUrl}?account_number=${code.data}`;
                    return;
                }

                if (code?.data) {
                    this.stop('wrong');
                    return;
                }
            }

            requestAnimationFrame(() => this.scan());
        },
    };
}
