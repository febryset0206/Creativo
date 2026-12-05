import Echo from 'laravel-echo';

import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Detect the active Creativo hostname automatically.
const isSecure = window.location.protocol === 'https:';

const currentPort = window.location.port
    ? Number(window.location.port)
    : (isSecure ? 443 : 80);

window.Echo = new Echo({
    broadcaster: 'reverb',

    key: import.meta.env.VITE_REVERB_APP_KEY,

    // Use the same host as the current Creativo page.
    wsHost: window.location.hostname,

    // Local Caddy uses its current port.
    // Cloudflared uses standard HTTPS/WSS port 443.
    wsPort: currentPort,
    wssPort: currentPort,

    forceTLS: isSecure,

    enabledTransports: ['ws', 'wss'],
});
