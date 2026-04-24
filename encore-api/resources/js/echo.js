// resources/js/echo.js

import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

// Dynamically determine WebSocket host based on current URL
// If accessing via IP (192.168.x.x), use that IP for WebSocket
// If accessing via localhost, use localhost
const getWebSocketHost = () => {
    const hostname = window.location.hostname;

    // If accessing via IP address, use that IP for WebSocket
    if (hostname.match(/^\d+\.\d+\.\d+\.\d+$/)) {
        return hostname;
    }

    // Otherwise use the configured host from env
    return import.meta.env.VITE_REVERB_HOST || 'localhost';
};

window.Echo = new Echo({
    broadcaster: "reverb",
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: getWebSocketHost(),
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? "https") === "https",
    enabledTransports: ["ws", "wss"],
    auth: {
        headers: {
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content"),
        },
    },
});

export default window.Echo;
