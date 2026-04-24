/**
 * Encore Creative Center - Main Application Scripts
 * This file contains all JavaScript functionality for the application
 */

$(document).ready(function() {
    // ==========================================
    // LOADING SCREEN
    // ==========================================
    setTimeout(() => {
        $('#encoreLoader').addClass('fade-out');
        setTimeout(() => {
            $('#encoreLoader').remove();
        }, 300);
    }, 800);

    // ==========================================
    // CSRF TOKEN SETUP
    // ==========================================
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    });

    // Global CSRF error handler
    $(document).ajaxError(function(event, xhr, settings) {
        if (xhr.status === 419) {

            // Show user-friendly message
            if (!$('.csrf-error-alert').length) {
                $('body').prepend(`
                    <div class="alert alert-warning alert-dismissible csrf-error-alert" style="position: fixed; top: 10px; left: 50%; transform: translateX(-50%); z-index: 9999;">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-exclamation-triangle mr-2"></i>Session expired. Please refresh the page.
                        <button class="btn btn-sm btn-warning ml-2" onclick="location.reload()">Refresh Now</button>
                    </div>
                `);

                // Auto-refresh after 5 seconds if user doesn't act
                setTimeout(() => {
                    if ($('.csrf-error-alert').is(':visible')) {
                        location.reload();
                    }
                }, 5000);
            }
        }
    });

    // Global function to refresh CSRF token
    window.refreshPage = function() {
        location.reload();
    };

    // ==========================================
    // TIMEZONE DETECTION
    // ==========================================
    const userTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    const timezoneOffset = new Date().getTimezoneOffset();

    // Store timezone in session storage
    sessionStorage.setItem('userTimezone', userTimezone);
    sessionStorage.setItem('timezoneOffset', timezoneOffset);

    // Function to convert UTC time to user timezone
    window.convertToUserTime = function(utcTime) {
        if (!utcTime || utcTime === 'null' || utcTime === 'undefined') return '-';

        try {
            let date;

            // Clean up the input string
            const cleanUtcTime = String(utcTime).trim();
            if (cleanUtcTime === '' || cleanUtcTime === 'null' || cleanUtcTime === 'undefined') {
                return '-';
            }

            // Handle different date formats
            if (cleanUtcTime.includes('T')) {
                // ISO format already has timezone info
                date = new Date(cleanUtcTime);
            } else if (cleanUtcTime.match(/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/)) {
                // MySQL datetime format: YYYY-MM-DD HH:mm:ss
                date = new Date(cleanUtcTime + ' UTC');
            } else {
                // Add Z to ensure UTC parsing for other formats
                date = new Date(cleanUtcTime + 'Z');
            }

            // Check if date is valid
            if (isNaN(date.getTime())) {
                return cleanUtcTime; // Return original if can't parse
            }

            return date.toLocaleString('en-US', {
                timeZone: userTimezone,
                year: 'numeric',
                month: 'short',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            });
        } catch (error) {
            return utcTime; // Return original if conversion fails
        }
    };

    // Function to get current local time formatted
    window.getCurrentLocalTime = function() {
        const now = new Date();
        return now.toLocaleString('en-US', {
            timeZone: userTimezone,
            year: 'numeric',
            month: 'short',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        });
    };

    // Update all existing time displays
    $('.utc-time').each(function() {
        const utcTime = $(this).data('utc-time');
        if (utcTime) {
            const convertedTime = convertToUserTime(utcTime);
            $(this).text(convertedTime);
        }
    });

    // Display user's current timezone info
    if ($('#user-timezone-info').length) {
        $('#user-timezone-info').html(`
            <small class="text-muted">
                <i class="fas fa-globe mr-1"></i>Your timezone: ${userTimezone}
            </small>
        `);
    }

    // Add live clock to navbar if clock container exists
    if ($('#live-clock').length) {
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleString('en-US', {
                timeZone: userTimezone,
                year: 'numeric',
                month: 'short',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });
            $('#live-clock').html(`
                <small class="text-muted">
                    <i class="fas fa-clock mr-1"></i>${timeString}
                </small>
            `);
        }

        updateClock();
        setInterval(updateClock, 1000);
    }

    // ==========================================
    // TOAST NOTIFICATION FUNCTIONS
    // ==========================================
    window.showNotificationToast = function(title, message, type = 'info', duration = 10000) {
        const container = document.getElementById('notificationToastContainer');
        if (!container) return;

        const toastId = 'toast-' + Date.now();
        const iconMap = {
            success: 'fa-check-circle',
            warning: 'fa-exclamation-triangle',
            error: 'fa-times-circle',
            info: 'fa-bell'
        };

        const toast = document.createElement('div');
        toast.className = `notification-toast ${type}`;
        toast.id = toastId;
        toast.style.position = 'relative';
        toast.innerHTML = `
            <div class="notification-toast-header">
                <div class="notification-toast-title">
                    <i class="fas ${iconMap[type] || iconMap.info}"></i>
                    ${title}
                </div>
                <button class="notification-toast-close" onclick="closeToast('${toastId}')">&times;</button>
            </div>
            <div class="notification-toast-body">
                ${message}
            </div>
            <div class="notification-toast-progress"></div>
        `;

        // Add click handler to navigate to notifications page
        toast.addEventListener('click', function(e) {
            if (!e.target.classList.contains('notification-toast-close')) {
                if (window.appConfig && window.appConfig.notificationUrl) {
                    window.location.href = window.appConfig.notificationUrl;
                }
            }
        });

        // Pause animation on hover
        toast.addEventListener('mouseenter', function() {
            const progressBar = toast.querySelector('.notification-toast-progress');
            if (progressBar) {
                progressBar.style.animationPlayState = 'paused';
            }
        });

        toast.addEventListener('mouseleave', function() {
            const progressBar = toast.querySelector('.notification-toast-progress');
            if (progressBar) {
                progressBar.style.animationPlayState = 'running';
            }
        });

        container.appendChild(toast);

        // Auto remove after specified duration
        setTimeout(() => {
            closeToast(toastId);
        }, duration);

        // Play sound
        playNotificationSound();
    };

    window.closeToast = function(toastId) {
        const toast = document.getElementById(toastId);
        if (toast) {
            toast.classList.add('slide-out');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }
    };

    // ==========================================
    // NOTIFICATION SOUND
    // ==========================================
    let notificationAudio = null;

    function initNotificationSound() {
        if (!notificationAudio) {
            notificationAudio = new Audio();
            notificationAudio.src = 'data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBTGH0fPTgjMGHm7A7+OZUQ0OVKzi8Kl1IwU3ktjwyoA0Bx1xxO3hlEoNCkeq4fCpbBwELYTO8teCNAYebsDu45xSDQ5Sq+Hxo3EdBSqAzPHYiDkIF2i67OWdSwwPTqXh7rdgGQU0j9Xxzn0sBS5+yu7ejkMLE1615+ysWBUIQ5zd8L1uIwU1jdTy0H0sBS1+yu7ejkILE1u04O2rVxYJRJve8LxuJAU0jdTy0n4tBS1+yO7fjkIKE1y04e2rVxQKRZve8bxuJAUzjNPy0X4tBiuAye7ej0MLE1u04e2sVxQKRZve8bxuIwUzjNTy0X4tBSt/yu7ej0MLE1u04e2sVxQJRJve8bxuJAUzjNPy0H4tBS2Aye7ejkMLE1y04e2rVxQKRZrf8LxuJAUzi9Py0X4tBS2Aye7ejkMLE1y04e2rVxQKRZrf8LxuJAUzi9Ty0H4tBS2Aye7djkMLE1y04e2rVxQKRZre8LxuJAUzi9Py0H4tBS2Aye7djkMLE1y04e2rVxQKRJve8LxvJAUzi9Py0H4tBS2Aye7djkMLE1y04e2rVxQKRJve8LxvJAUzi9Py0H4tBS2Aye7ejkMLE1y04e2rVxQKRZre8LxuJAUzi9Py0H4tBS2Aye7djkMLE1y04e2rVxQKRZrf8LxvJAUzi9Py0H4tBS2Aye7ejkMLE1y04e2sVxQKRZrf8LxuJAUzi9Py0H4tBS2Aye7ejkMLE1y04e2rVxQKRZre8LxuJAUzi9Py0H4tBS2Aye7ejkMLE1u04e2rVxQKRZre8LxuJAUzi9Py0H4tBS2Bye7ejkMLE1y04e2rVxQKRZre8LxuJAUzi9Py0H4tBS2Aye7ejkMLE1204e2rVxQKRZre8LxuJAUzi9Ty0H4tBS2Aye7ejkMLE1y04e2rVxQKRZre8LxuJAU=';
            notificationAudio.volume = 0.5;
        }
    }

    function playNotificationSound() {
        try {
            initNotificationSound();

            if (notificationAudio) {
                notificationAudio.currentTime = 0;
                notificationAudio.play().catch(() => {
                    playBeepSound();
                });
            }
        } catch (e) {
            playBeepSound();
        }
    }

    function playBeepSound() {
        try {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);

            oscillator.frequency.value = 800;
            oscillator.type = 'sine';

            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.15);

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.15);

            // Second tone
            setTimeout(() => {
                const oscillator2 = audioContext.createOscillator();
                const gainNode2 = audioContext.createGain();

                oscillator2.connect(gainNode2);
                gainNode2.connect(audioContext.destination);

                oscillator2.frequency.value = 1000;
                oscillator2.type = 'sine';

                gainNode2.gain.setValueAtTime(0.3, audioContext.currentTime);
                gainNode2.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.15);

                oscillator2.start(audioContext.currentTime);
                oscillator2.stop(audioContext.currentTime + 0.15);
            }, 100);
        } catch (e) {
            // Web Audio API not available
        }
    }

    // Initialize sound on user interaction
    $(document).one('click', function() {
        initNotificationSound();
    });

    // ==========================================
    // NOTIFICATION FUNCTIONS
    // ==========================================
    window.markNotificationAsRead = function(notificationId) {
        if (!window.appConfig || !window.appConfig.markAsReadRoute) return;

        fetch(window.appConfig.markAsReadRoute.replace(':id', notificationId), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI
                const item = document.querySelector(`[data-id="${notificationId}"]`);
                if (item) {
                    item.classList.remove('unread');
                    const dot = item.querySelector('.unread-dot');
                    if (dot) dot.remove();
                }
                updateNotificationBadge();
            }
        });
    };

    window.markAllAsRead = function() {
        if (!window.appConfig || !window.appConfig.markAllReadRoute) return;

        fetch(window.appConfig.markAllReadRoute, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    };

    window.updateNotificationBadge = function() {
        if (!window.appConfig || !window.appConfig.notificationApiRoute) return;

        fetch(window.appConfig.notificationApiRoute)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const badge = document.getElementById('notificationBadge');
                const count = data.data.unread_count;

                // Update badge count
                if (count > 0) {
                    if (badge) {
                        badge.textContent = count > 99 ? '99+' : count;
                    } else {
                        // Create badge if it doesn't exist
                        const bell = document.getElementById('notificationBell');
                        if (bell) {
                            const newBadge = document.createElement('span');
                            newBadge.className = 'badge badge-warning navbar-badge notification-badge';
                            newBadge.id = 'notificationBadge';
                            newBadge.textContent = count > 99 ? '99+' : count;
                            bell.appendChild(newBadge);
                        }
                    }
                } else if (badge) {
                    badge.remove();
                }

                // Update dropdown content
                const dropdown = document.getElementById('notificationDropdown');
                if (dropdown && data.data.notifications) {
                    updateNotificationDropdown(count, data.data.notifications);
                }
            }
        });
    };

    function updateNotificationDropdown(count, notifications) {
        const dropdown = document.getElementById('notificationDropdown');
        if (!dropdown || !window.appConfig) return;

        // Build new dropdown HTML
        let html = `
            <span class="dropdown-item dropdown-header">
                ${count} ${count == 1 ? 'Notification' : 'Notifications'}
                ${count > 0 ? '<button class="btn btn-sm btn-outline-primary float-right" onclick="markAllAsRead()" style="padding: 1px 6px; font-size: 10px;">Mark All Read</button>' : ''}
            </span>
        `;

        if (notifications.length > 0) {
            html += '<div class="dropdown-divider"></div>';

            notifications.forEach((notification, index) => {
                const notificationUrl = window.appConfig.notificationUrl || '#';
                html += `
                    <a href="${notificationUrl}" class="dropdown-item notification-item ${!notification.is_read ? 'unread' : ''}"
                       data-id="notif-${notification.id}" onclick="markNotificationAsRead('notif-${notification.id}')">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-bell mr-2 text-info mt-1"></i>
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-sm">${notification.title.substring(0, 25)}</div>
                                <div class="text-muted text-xs">${notification.message.substring(0, 35)}</div>
                                <div class="text-muted text-xs">
                                    <i class="fas fa-clock mr-1"></i>${notification.created_at}
                                </div>
                            </div>
                            ${!notification.is_read ? '<div class="unread-dot bg-primary rounded-circle" style="width: 8px; height: 8px; margin-top: 8px;"></div>' : ''}
                        </div>
                    </a>
                `;
                if (index < notifications.length - 1) {
                    html += '<div class="dropdown-divider"></div>';
                }
            });

            html += '<div class="dropdown-divider"></div>';
            html += `<a href="${window.appConfig.notificationUrl}" class="dropdown-item dropdown-footer text-center"><i class="fas fa-bell mr-1"></i> View All Notifications</a>`;
        } else {
            html += '<div class="dropdown-divider"></div>';
            html += `
                <div class="dropdown-item text-center text-muted">
                    <i class="fas fa-bell-slash mb-2" style="font-size: 2rem;"></i>
                    <br>No notifications
                </div>
            `;
            html += '<div class="dropdown-divider"></div>';
            html += `<a href="${window.appConfig.notificationUrl}" class="dropdown-item dropdown-footer text-center">View Notifications</a>`;
        }

        dropdown.innerHTML = html;
    }

    // Auto-refresh notifications every 10 seconds
    if (window.appConfig && window.appConfig.notificationApiRoute) {
        setInterval(function() {
            updateNotificationBadge();
        }, 10000);
    }

    // Track when tab becomes visible again
    let lastNotificationCheck = Date.now();

    document.addEventListener('visibilitychange', function() {
        if (!document.hidden && window.appConfig && window.appConfig.notificationApiRoute) {
            // Immediately update badge and dropdown
            updateNotificationBadge();

            // Check if there are notifications received while tab was hidden
            const timeSinceLastCheck = Date.now() - lastNotificationCheck;

            // If tab was hidden for more than 3 seconds, fetch and show toast for missed notifications
            if (timeSinceLastCheck > 3000) {
                fetchAndShowMissedNotifications();
            }
        }

        // Update timestamp
        lastNotificationCheck = Date.now();
    });

    // Function to fetch and show missed notifications
    function fetchAndShowMissedNotifications() {
        if (!window.appConfig || !window.appConfig.notificationApiRoute) return;

        fetch(window.appConfig.notificationApiRoute)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.unread_count > 0) {
                // Get the most recent unread notification
                const notifications = data.data.notifications;
                const unreadNotifications = notifications.filter(n => !n.is_read);

                if (unreadNotifications.length > 0) {
                    // Show toast for the most recent unread notification
                    const mostRecent = unreadNotifications[0];

                    window.showNotificationToast(
                        mostRecent.title,
                        mostRecent.message + ' (while you were away)',
                        'info',
                        8000
                    );

                    // If there are more unread, show count
                    if (unreadNotifications.length > 1) {
                        setTimeout(() => {
                            window.showNotificationToast(
                                `${unreadNotifications.length - 1} More Notifications`,
                                `You have ${unreadNotifications.length - 1} more unread notifications`,
                                'info',
                                5000
                            );
                        }, 1000);
                    }
                }
            }
        })
        .catch(error => {
        });
    }

    // ==========================================
    // TIMEZONE SUBMISSION TO SERVER
    // ==========================================
    // Send timezone to server if not already sent
    if (!sessionStorage.getItem('timezoneSent') && window.appConfig && window.appConfig.setTimezoneRoute) {
        $.ajax({
            url: window.appConfig.setTimezoneRoute,
            method: 'POST',
            data: {
                timezone: userTimezone,
                offset: timezoneOffset,
                _token: csrfToken
            },
            success: function() {
                sessionStorage.setItem('timezoneSent', 'true');
            },
            error: function() {
                // Failed to set timezone
            }
        });
    }

    // ==========================================
    // FIREBASE INITIALIZATION
    // ==========================================
    // Initialize Firebase and setup foreground handler
    if (window.appConfig && window.appConfig.enableFirebase) {
        try {
            if (typeof setupForegroundHandler === 'function') {
                setupForegroundHandler();
            }
        } catch (error) {
        }
    }
});
