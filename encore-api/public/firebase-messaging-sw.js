// Firebase Cloud Messaging Service Worker
// This file handles background push notifications

// Import Firebase scripts (for service worker context)
importScripts('https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging-compat.js');

// Firebase configuration (same as in firebase.js)
const firebaseConfig = {
    apiKey: "AIzaSyCqkeMMq8VPz85j8mWiCUuqGBhVIPk7xwc",
    authDomain: "encore-9f30e.firebaseapp.com",
    projectId: "encore-9f30e",
    storageBucket: "encore-9f30e.firebasestorage.app",
    messagingSenderId: "459006123266",
    appId: "1:459006123266:web:d26a552b8a8108cc7f361b",
    measurementId: "G-GSQ013T39Y",
};

// Initialize Firebase in service worker
firebase.initializeApp(firebaseConfig);

// Get Firebase Messaging instance
const messaging = firebase.messaging();

// Handle background messages (when tab is not active)
messaging.onBackgroundMessage((payload) => {
    console.log('[firebase-messaging-sw.js] Received background message:', payload);

    // Extract notification data
    const notificationTitle = payload.notification?.title || 'New Notification';
    const notificationBody = payload.notification?.body || 'You have a new message';

    // Customize notification options
    const notificationOptions = {
        body: notificationBody,
        icon: 'https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595',
        badge: 'https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595',
        tag: payload.data?.notification_id || 'notification-' + Date.now(), // Prevent duplicates
        requireInteraction: false, // Auto-hide after some time
        vibrate: [200, 100, 200], // Vibration pattern for mobile
        data: {
            url: payload.data?.url || '/admin/notifications',
            ...payload.data
        },
        actions: [
            {
                action: 'view',
                title: 'View',
                icon: 'https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595'
            },
            {
                action: 'close',
                title: 'Close'
            }
        ]
    };

    // Show notification
    return self.registration.showNotification(notificationTitle, notificationOptions);
});

// Handle notification click
self.addEventListener('notificationclick', (event) => {
    console.log('[firebase-messaging-sw.js] Notification click received:', event);

    event.notification.close();

    // Handle action buttons
    if (event.action === 'close') {
        // User clicked close, just close the notification
        return;
    }

    // Get the URL to open (default to notifications page)
    const urlToOpen = event.notification.data?.url || '/admin/notifications';

    // Open or focus the app
    event.waitUntil(
        clients.matchAll({
            type: 'window',
            includeUncontrolled: true
        }).then((clientList) => {
            // Check if there's already a window/tab open
            for (let i = 0; i < clientList.length; i++) {
                const client = clientList[i];
                // If a window is already open, focus it and navigate
                if (client.url.includes(self.location.origin) && 'focus' in client) {
                    return client.focus().then(() => {
                        return client.navigate(urlToOpen);
                    });
                }
            }
            // If no window is open, open a new one
            if (clients.openWindow) {
                return clients.openWindow(urlToOpen);
            }
        })
    );
});
