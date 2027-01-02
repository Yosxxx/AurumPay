import Alpine from 'alpinejs';
import { recipientForm } from './forms/add-person';
import { appearanceForm } from './forms/appearance';
import { convertForm } from './forms/convert';
import { fundsForm } from './forms/funds';
import { loginForm } from './forms/login';
import { sendForm } from './forms/send';
import { startPageButtons } from './page/buttons';
import { startCards } from './page/card-swipe';
import { startPhoneMenu } from './page/phone-menu';
import { scanner } from './page/qr-scanner';
import { rollBalance } from './page/roll-balance';
import { toast } from './page/toast';

// The names that pages use in x-data.
Alpine.data('appearanceForm', appearanceForm);
Alpine.data('convertForm', convertForm);
Alpine.data('fundsForm', fundsForm);
Alpine.data('loginForm', loginForm);
Alpine.data('recipientForm', recipientForm);
Alpine.data('scanner', scanner);
Alpine.data('sendForm', sendForm);
Alpine.data('toast', toast);
Alpine.start();

rollBalance();
startCards();
startPageButtons();
startPhoneMenu();

// Bends the page at the edge of the glass phone menu.
if (document.querySelector('[data-refract]')) {
    import('./page/refraction').catch(() => {});
}

// Only the first page has the 3D card, so only that page loads the 3D code.
const card3d = document.querySelector('[data-card-3d]');

if (card3d) {
    import('./card-3d').then(({ startCard3d }) => startCard3d(card3d)).catch(() => {});
}

// Keeps a copy of the "No connection" page. Not while developing, where files change all the time.
if (import.meta.env.PROD && 'serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
}
