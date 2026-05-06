import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

// Only initialize Echo if Pusher key is configured
if (import.meta.env.VITE_PUSHER_APP_KEY) {
    window.Echo = new Echo({
        broadcaster: "pusher",
        key: import.meta.env.VITE_PUSHER_APP_KEY,
        cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
        forceTLS: import.meta.env.VITE_PUSHER_APP_SSL,
        authEndpoint: "/broadcasting/auth",
        auth: {
            headers: {
                "X-CSRF-TOKEN": document
                    .querySelector("meta[name=csrf-token]")
                    .getAttribute("content"),
            },
        },
    });
}
