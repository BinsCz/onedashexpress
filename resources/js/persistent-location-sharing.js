const STORAGE_KEY = 'onedashexpress.liveLocationSharing';
const UPDATE_INTERVAL_MS = 10000;

let watchId = null;
let intervalId = null;
let activeSession = null;
let callbacks = {};

function readSession() {
    try {
        const raw = window.localStorage.getItem(STORAGE_KEY);

        if (!raw) {
            return null;
        }

        const session = JSON.parse(raw);

        if (!session || !session.deliveryId || !session.updateUrl) {
            return null;
        }

        return session;
    } catch (error) {
        window.localStorage.removeItem(STORAGE_KEY);
        return null;
    }
}

function writeSession(session) {
    window.localStorage.setItem(STORAGE_KEY, JSON.stringify({
        ...session,
        startedAt: session.startedAt || new Date().toISOString(),
    }));
}

function notify(name, payload) {
    callbacks?.[name]?.(payload);
    window.dispatchEvent(new CustomEvent(`onedashexpress:live-location:${name}`, {
        detail: payload,
    }));
}

async function sendPosition(position) {
    if (!activeSession) {
        return;
    }

    const lat = position.coords.latitude;
    const lng = position.coords.longitude;
    const accuracy = position.coords.accuracy;

    notify('position', { lat, lng, accuracy, session: activeSession });

    const response = await fetch(activeSession.updateUrl, {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ lat, lng }),
    });

    const result = await response.json().catch(() => ({}));

    if (!response.ok || result.ok === false) {
        notify('error', {
            message: result.message || 'Location update failed.',
            status: response.status,
            session: activeSession,
        });

        if ([401, 403, 404, 410, 422].includes(response.status)) {
            cancel();
        }

        return;
    }

    notify('sent', { lat, lng, accuracy, result, session: activeSession });
}

function requestCurrentPosition() {
    navigator.geolocation.getCurrentPosition(
        (position) => {
            sendPosition(position).catch((error) => {
                notify('error', {
                    message: error.message || 'Unable to send location.',
                    session: activeSession,
                });
            });
        },
        (error) => {
            notify('error', {
                message: geolocationErrorMessage(error),
                code: error.code,
                session: activeSession,
            });
        },
        {
            enableHighAccuracy: true,
            maximumAge: 5000,
            timeout: 15000,
        }
    );
}

function geolocationErrorMessage(error) {
    if (error.code === error.PERMISSION_DENIED) {
        return 'Permission denied. Please allow location access.';
    }

    if (error.code === error.POSITION_UNAVAILABLE) {
        return 'Position unavailable. Check GPS or network.';
    }

    if (error.code === error.TIMEOUT) {
        return 'Location timeout. Retrying...';
    }

    return error.message || 'Unable to get location.';
}

function stopTimers() {
    if (watchId !== null) {
        navigator.geolocation.clearWatch(watchId);
        watchId = null;
    }

    if (intervalId !== null) {
        clearInterval(intervalId);
        intervalId = null;
    }
}

function start(session, nextCallbacks = {}) {
    if (!navigator.geolocation) {
        notify('error', {
            message: 'Geolocation is not supported by this browser.',
            session,
        });
        return false;
    }

    stopTimers();
    callbacks = nextCallbacks;
    activeSession = session;
    writeSession(session);

    notify('start', { session: activeSession });

    watchId = navigator.geolocation.watchPosition(
        (position) => {
            sendPosition(position).catch((error) => {
                notify('error', {
                    message: error.message || 'Unable to send location.',
                    session: activeSession,
                });
            });
        },
        (error) => {
            notify('error', {
                message: geolocationErrorMessage(error),
                code: error.code,
                session: activeSession,
            });
        },
        {
            enableHighAccuracy: true,
            maximumAge: 5000,
            timeout: 15000,
        }
    );

    requestCurrentPosition();
    intervalId = setInterval(requestCurrentPosition, UPDATE_INTERVAL_MS);

    return true;
}

function resume(nextCallbacks = {}) {
    const session = readSession();

    if (!session) {
        return false;
    }

    return start(session, nextCallbacks);
}

function cancel() {
    const cancelledSession = activeSession;

    if (cancelledSession?.cancelUrl) {
        fetch(cancelledSession.cancelUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ cancelled: true }),
            keepalive: true,
        }).catch(() => {});
    }

    stopTimers();
    window.localStorage.removeItem(STORAGE_KEY);

    activeSession = null;
    notify('cancel', { session: cancelledSession });
}

function isSharing(deliveryId = null) {
    const session = readSession();

    if (!session) {
        return false;
    }

    return deliveryId === null || String(session.deliveryId) === String(deliveryId);
}

window.OneDashLiveLocation = {
    cancel,
    isSharing,
    readSession,
    resume,
    start,
};

window.addEventListener('storage', (event) => {
    if (event.key !== STORAGE_KEY) {
        return;
    }

    if (!event.newValue) {
        stopTimers();
        activeSession = null;
        notify('cancel', { session: null });
    }
});

document.addEventListener('DOMContentLoaded', () => {
    if (!activeSession) {
        resume();
    }
});
