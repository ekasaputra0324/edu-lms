// Firebase Configuration (Using Firebase v9 CDN - Compat version)
// This file works with CDN-loaded Firebase, no build tools needed

// Firebase configuration
const firebaseConfig = {
    apiKey: "AIzaSyCqkeMMq8VPz85j8mWiCUuqGBhVIPk7xwc",
    authDomain: "encore-9f30e.firebaseapp.com",
    projectId: "encore-9f30e",
    storageBucket: "encore-9f30e.firebasestorage.app",
    messagingSenderId: "459006123266",
    appId: "1:459006123266:web:d26a552b8a8108cc7f361b",
    measurementId: "G-GSQ013T39Y",
};

// Initialize Firebase (will be called from HTML after CDN loads)
function initFirebase() {
    if (typeof firebase === "undefined") {
        return;
    }

    // Initialize Firebase
    firebase.initializeApp(firebaseConfig);
    const messaging = firebase.messaging();

    return messaging;
}

// Request notification permission and get FCM token
async function requestPermission() {
    try {
        const messaging = initFirebase();
        if (!messaging) return null;

        const permission = await Notification.requestPermission();

        if (permission === "granted") {

            // Get FCM token
            const token = await messaging.getToken({
                vapidKey:
                    "BC5d-KInJeQhDvL0BHQakPD4MQ5GPam0_bAcED5Up1upZtTIgTCvRpTK4FKavL2VL5TPytcXi8V5RqAx5UksUXg", // Replace with your actual VAPID key from Firebase Console
            });

            if (token) {
                return token;
            } else {
                return null;
            }
        } else {
            return null;
        }
    } catch (error) {
        return null;
    }
}

// Listen for foreground messages
function onMessageListener(callback) {
    const messaging = initFirebase();
    if (!messaging) return;

    messaging.onMessage((payload) => {

        // Show browser notification
        if (Notification.permission === "granted") {
            const notificationTitle = payload.notification?.title || "New Notification";
            const notificationOptions = {
                body: payload.notification?.body || "You have a new notification",
                icon: "https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595",
                badge: "https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595",
                tag: payload.data?.notification_id || Date.now().toString(),
                requireInteraction: false,
                data: payload.data
            };

            const notification = new Notification(notificationTitle, notificationOptions);

            notification.onclick = function(event) {
                event.preventDefault();
                window.focus();
                notification.close();

                // Navigate to notification URL if provided
                if (payload.data?.url) {
                    window.location.href = payload.data.url;
                }
            };
        }

        if (callback) callback(payload);
    });
}

// Setup foreground message handler (call this after login)
function setupForegroundHandler() {
    onMessageListener((payload) => {

        // Trigger toast notification in the page
        if (typeof window.showNotificationToast === 'function') {
            window.showNotificationToast(
                payload.notification?.title || "New Notification",
                payload.notification?.body || "You have a new notification"
            );
        }

        // Update notification badge and dropdown
        if (typeof window.updateNotificationBadge === 'function') {
            window.updateNotificationBadge();
        }
    });
}
