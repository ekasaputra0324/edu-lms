<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Instructor Panel') - Encore Creative Center</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595">
    <link rel="shortcut icon" type="image/png" href="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595">
    <link rel="apple-touch-icon" href="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- AdminLTE Theme style -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- DataTables CSS - Using CDN -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    @stack('styles')

    <style>
        .brand-text {
            font-weight: bold;
            color: #007bff;
        }
        .nav-section-title {
            color: #6c757d;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.5rem 1rem 0.25rem 1rem;
        }
        .nav-header.nav-section-divider {
            margin-top: 1rem;
            border-top: 1px solid #dee2e6;
            padding-top: 0.5rem;
        }

        /* Professional Sidebar Enhancements */
        .main-sidebar {
            background: #343a40;
        }

        .brand-link {
            border-bottom: 1px solid #4f5962;
            padding: 1rem 1.25rem;
            transition: all 0.3s ease;
        }

        .brand-link:hover {
            background: rgba(255, 255, 255, 0.05);
            text-decoration: none;
        }

        .sidebar .nav-link {
            color: #c2c7d0;
            transition: all 0.3s ease;
            position: relative;
            margin: 2px 8px;
            border-radius: 8px;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background: #007bff;
            color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 123, 255, 0.2);
        }

        .sidebar .nav-link.active:hover {
            transform: none;
        }

        .sidebar .nav-icon {
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }

        .user-panel {
            border-bottom: 1px solid #4f5962;
        }

        .user-panel .info a {
            color: #ffffff !important;
            transition: color 0.3s ease;
        }

        .user-panel .info a:hover {
            color: #007bff !important;
            text-decoration: none;
        }

        /* Badge Styles */
        .badge-pink {
            background-color: #e83e8c;
        }

        .badge-purple {
            background-color: #6f42c1;
        }

        .badge-teal {
            background-color: #20c997;
        }

        /* Smooth scrollbar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #2c3034;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #495057;
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #6c757d;
        }

        /* Animation for nav items */
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .nav-item {
            animation: slideInLeft 0.3s ease-out;
        }

        .nav-item:nth-child(1) { animation-delay: 0.1s; }
        .nav-item:nth-child(2) { animation-delay: 0.2s; }
        .nav-item:nth-child(3) { animation-delay: 0.3s; }
        .nav-item:nth-child(4) { animation-delay: 0.4s; }
        .nav-item:nth-child(5) { animation-delay: 0.5s; }
        .nav-item:nth-child(6) { animation-delay: 0.6s; }
        .nav-item:nth-child(7) { animation-delay: 0.7s; }
        .nav-item:nth-child(8) { animation-delay: 0.8s; }
        .nav-item:nth-child(9) { animation-delay: 0.9s; }
        .nav-item:nth-child(10) { animation-delay: 1.0s; }

        /* Professional Loading Screen Styles */
        .encore-loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            transition: opacity 0.3s ease-out, visibility 0.3s ease-out;
        }

        .encore-loading.fade-out {
            opacity: 0;
            visibility: hidden;
        }

        .encore-loader {
            text-align: center;
            color: #333;
        }

        .encore-logo {
            width: 100px;
            height: 100px;
            border-radius: 20px;
            margin: 0 auto 30px;
            animation: logoFloat 2s ease-in-out infinite;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0px) scale(1);
            }
            50% {
                transform: translateY(-20px) scale(1.05);
            }
        }

        .encore-dots {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .encore-dot {
            width: 12px;
            height: 12px;
            background: #007bff;
            border-radius: 50%;
            animation: dotPulse 1.5s ease-in-out infinite;
        }

        .encore-dot:nth-child(1) { animation-delay: 0s; }
        .encore-dot:nth-child(2) { animation-delay: 0.2s; }
        .encore-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes dotPulse {
            0%, 80%, 100% {
                transform: scale(0.8);
                opacity: 0.5;
            }
            40% {
                transform: scale(1.2);
                opacity: 1;
            }
        }

        .encore-text {
            font-size: 1.5rem;
            font-weight: 300;
            margin-top: 20px;
            letter-spacing: 2px;
            animation: textGlow 2s ease-in-out infinite alternate;
        }

        @keyframes textGlow {
            from {
                text-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
            }
            to {
                text-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
            }
        }

        /* Mobile responsiveness */
        @media (max-width: 767.98px) {
            .sidebar .nav-link {
                margin: 1px 4px;
            }
            
            .brand-link {
                padding: 0.75rem 1rem;
            }
        }

        /* Dark theme overrides */
        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
            background: #007bff !important;
            color: #fff !important;
        }

        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active,
        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active:hover {
            color: #fff !important;
        }

        /* Content spacing after removing content-header */
        .content-wrapper .content {
            padding-top: 30px;
            min-height: calc(100vh - 120px); /* Adjust for navbar and footer */
        }

        /* Better spacing for first elements */
        .content-wrapper .content .container-fluid > .row:first-child,
        .content-wrapper .content .container-fluid > .card:first-child,
        .content-wrapper .content .container-fluid > .col-12:first-child {
            margin-top: 0;
        }

        /* Responsive spacing adjustments */
        @media (max-width: 767.98px) {
            .content-wrapper .content {
                padding-top: 20px;
                min-height: calc(100vh - 110px);
            }
        }

        @media (max-width: 575.98px) {
            .content-wrapper .content {
                padding-top: 15px;
                min-height: calc(100vh - 100px);
            }
        }

        /* Toast Notification Styles - Compact & Fit */
        #notificationToastContainer {
            position: fixed;
            top: 70px;
            right: 20px;
            z-index: 9998;
            max-width: 320px;
            min-width: 280px;
        }

        .notification-toast {
            background: white;
            border-left: 4px solid #007bff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            margin-bottom: 10px;
            padding: 12px 14px;
            animation: slideInRight 0.3s ease-out;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .notification-toast:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
            transform: translateX(-5px);
        }

        .notification-toast.success {
            border-left-color: #28a745;
        }

        .notification-toast.warning {
            border-left-color: #ffc107;
        }

        .notification-toast.error {
            border-left-color: #dc3545;
        }

        .notification-toast.info {
            border-left-color: #17a2b8;
        }

        .notification-toast-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .notification-toast-title {
            font-weight: 600;
            color: #333;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .notification-toast-title i {
            font-size: 16px;
        }

        .notification-toast-close {
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            font-size: 18px;
            padding: 0;
            width: 20px;
            height: 20px;
            line-height: 1;
            transition: all 0.2s ease;
            margin-left: 8px;
        }

        .notification-toast-close:hover {
            color: #333;
            transform: scale(1.1);
        }

        .notification-toast-body {
            color: #666;
            font-size: 13px;
            line-height: 1.4;
            padding-left: 22px;
        }

        /* Progress bar untuk countdown */
        .notification-toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: #007bff;
            width: 100%;
            border-radius: 0 0 8px 8px;
            animation: progressCountdown 15s linear forwards;
        }

        .notification-toast.success .notification-toast-progress {
            background: #28a745;
        }

        .notification-toast.warning .notification-toast-progress {
            background: #ffc107;
        }

        .notification-toast.error .notification-toast-progress {
            background: #dc3545;
        }

        .notification-toast.info .notification-toast-progress {
            background: #17a2b8;
        }

        @keyframes progressCountdown {
            from {
                width: 100%;
            }
            to {
                width: 0%;
            }
        }

        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .notification-toast.slide-out {
            animation: slideOutRight 0.3s ease-out forwards;
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        /* Responsive toast for mobile */
        @media (max-width: 767.98px) {
            #notificationToastContainer {
                top: 60px;
                right: 10px;
                left: 10px;
                max-width: none;
                min-width: auto;
            }

            .notification-toast {
                padding: 18px 20px;
                margin-bottom: 10px;
            }

            .notification-toast-title {
                font-size: 15px;
            }

            .notification-toast-title i {
                font-size: 18px;
            }

            .notification-toast-body {
                font-size: 14px;
                padding-left: 28px;
            }

            .notification-toast:hover {
                transform: translateY(-3px) scale(1.01);
            }
        }

        @media (max-width: 575.98px) {
            .notification-toast {
                padding: 15px 18px;
            }

            .notification-toast-title {
                font-size: 14px;
            }

            .notification-toast-body {
                font-size: 13px;
                padding-left: 26px;
            }
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Encore Professional Loading Screen -->
        <div class="encore-loading" id="encoreLoader">
            <div class="encore-loader">
                <img src="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595"
                     alt="Encore Creative Center"
                     class="encore-logo">
                <div class="encore-text">ENCORE</div>
                <div class="encore-dots">
                    <div class="encore-dot"></div>
                    <div class="encore-dot"></div>
                    <div class="encore-dot"></div>
                </div>
            </div>
        </div>

        <!-- Original Preloader (hidden) -->
        <div class="preloader flex-column justify-content-center align-items-center" style="display: none;">
            <i class="fas fa-graduation-cap fa-spin fa-3x text-primary"></i>
        </div>

        <!-- Navbar -->
        @include('partials.topbar')

        <!-- Main Sidebar Container -->
        @include('partials.sidebar')

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>
        </div>

        <!-- Footer -->
        <footer class="main-footer">
            <strong>Copyright &copy; {{ date('Y') }} <a href="#">Encore</a>.</strong>
            All rights reserved.
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 1.0.0
            </div>
        </footer>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
    </div>

    <!-- Toast Notification Container -->
    <div id="notificationToastContainer"></div>

    <!-- FIXED: Proper loading order -->
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    
    <!-- DataTables JS - Using CDN -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

    <!-- Moment.js for date formatting -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- App Configuration for JavaScript -->
    <script>
        // Pass Laravel/Blade data to JavaScript
        window.appConfig = {
            @if(Auth::check() && Auth::user()->role == 1)
            enableFirebase: true,
            markAsReadRoute: '{{ route('admin.notifications.mark-as-read', ':id') }}',
            markAllReadRoute: '{{ route('admin.notifications.mark-all-read') }}',
            notificationApiRoute: '{{ route('admin.notifications.api') }}',
            notificationUrl: '{{ route('admin.notifications.index') }}',
            @elseif(Auth::check() && Auth::user()->role == 2)
            enableFirebase: true,
            setTimezoneRoute: '{{ route("instructor.set-timezone") }}',
            chatUrl: '{{ route("instructor.chat.index") }}',
            userId: '{{ Auth::user()->id }}',
            userRole: {{ Auth::user()->role }},
            instructorId: {{ Auth::user()->instructor ? Auth::user()->instructor->id : 'null' }},
            @else
            enableFirebase: false,
            @endif
        };
    </script>

    <!-- Laravel Echo / Reverb for Real-time Broadcasting -->
    @vite(['resources/js/app.js'])

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('scripts')

    <!-- Main Application Scripts -->
    <script src="{{ asset('js/app-scripts.js') }}"></script>

    @if(Auth::check() && (Auth::user()->role == 1 || Auth::user()->role == 2))
    <!-- Firebase SDK for FCM (CDN) -->
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-messaging-compat.js"></script>
    <script src="{{ asset('js/firebase.js') }}"></script>
    @endif

    @if(Auth::check() && Auth::user()->role == 2)
    <!-- Global Chat Notification Listener for Instructor -->
    <script>
    (function() {
        'use strict';

        // Notification sound
        const notificationSound = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUKXh8LJnHwU1j9XxxHgpBSl6yO/akD8IEly57OumUhELRp3e8bllHQUqf8vv3Y0+CRhltOzppVITC0WZ3O+0Zh4FMIzT8sSAMQYgb8Ps5qFSEwtDlNnvsWYeBTCM0/LEgDEGIG/D7OahUhMLQ5TZ77FmHgUwjNPyxIAxBiBvw+zmoVITC0OU2e+xZh4FMIzT8sSAMQYgb8Ps5qFSEwtDlNnvsWYeBTCM0/LEgDEGIG/D7OahUhMLQ5TZ77FmHgUwjNPyxIAxBiBvw+zmoVITC0OU2e+xZh4FMIzT8sSAMQYgb8Ps5qFSEwtDlNnvsWYeBTCM0/LEgDEGIG/D7OahUhMLQ5TZ77FmHgUwjNPyxIAxBiBvw+zmoVITC0OU2e+xZh4FMIzT8sSAMQYgb8Ps5qFSEwtDlNnvsWYeBTCM0/LEgDEGIG/D7OahUhMLQ5TZ77FmHgU=');

        // Show toast notification
        function showChatNotification(senderName, message, classId, className) {
            const container = document.getElementById('notificationToastContainer');
            if (!container) return;

            const toastId = 'toast-' + Date.now();
            const messagePreview = message && message.length > 50 ? message.substring(0, 50) + '...' : (message || '');

            const toast = document.createElement('div');
            toast.id = toastId;
            toast.className = 'notification-toast info';
            toast.innerHTML = `
                <div class="notification-toast-header">
                    <div class="notification-toast-title">
                        <i class="fas fa-comment-dots"></i>
                        <span>${senderName}</span>
                    </div>
                    <button class="notification-toast-close" onclick="closeToast('${toastId}')">&times;</button>
                </div>
                <div class="notification-toast-body">
                    <div style="font-weight: 500; color: #17a2b8; font-size: 12px; margin-bottom: 3px;">${className}</div>
                    ${messagePreview}
                </div>
                <div class="notification-toast-progress"></div>
            `;

            // Click to navigate to chat
            toast.onclick = function() {
                window.location.href = '/instructor/chat?class=' + classId;
            };

            container.appendChild(toast);

            // Play notification sound
            try {
                notificationSound.play().catch(() => {});
            } catch(e) {
                // Ignore sound errors
            }

            // Auto remove after 15 seconds
            setTimeout(() => {
                closeToast(toastId);
            }, 15000);
        }

        // Show announcement notification
        function showAnnouncementNotification(title, description) {
            const container = document.getElementById('notificationToastContainer');
            if (!container) return;

            const toastId = 'toast-' + Date.now();
            const descriptionPreview = description && description.length > 100 ? description.substring(0, 100) + '...' : (description || '');

            const toast = document.createElement('div');
            toast.id = toastId;
            toast.className = 'notification-toast warning';
            toast.innerHTML = `
                <div class="notification-toast-header">
                    <div class="notification-toast-title">
                        <i class="fas fa-bullhorn"></i>
                        <span>New Announcement</span>
                    </div>
                    <button class="notification-toast-close" onclick="closeToast('${toastId}')">&times;</button>
                </div>
                <div class="notification-toast-body">
                    <div style="font-weight: 600; color: #ffc107; font-size: 13px; margin-bottom: 5px;">${title}</div>
                    ${descriptionPreview}
                </div>
                <div class="notification-toast-progress"></div>
            `;

            container.appendChild(toast);

            // Play notification sound
            try {
                notificationSound.play().catch(() => {});
            } catch(e) {
                // Ignore sound errors
            }

            // Auto remove after 15 seconds
            setTimeout(() => {
                closeToast(toastId);
            }, 15000);
        }

        // Close toast
        window.closeToast = function(toastId) {
            const toast = document.getElementById(toastId);
            if (toast) {
                toast.classList.add('slide-out');
                setTimeout(() => toast.remove(), 300);
            }
        };

        // Wait for Echo to be ready, then setup listener
        function setupEchoListener() {
            if (typeof window.Echo === 'undefined') {
                setTimeout(setupEchoListener, 500);
                return;
            }

            const instructorId = window.appConfig.instructorId;
            if (!instructorId) {
                return;
            }

            // Listen to message.sent event on PRIVATE instructor-notifications channel
            window.Echo.private('instructor-notifications.' + instructorId)
                .listen('.message.sent', (e) => {
                    const senderName = e.sender_name || 'Student';
                    const className = e.class_name || 'Class';
                    const messageText = e.message;
                    const classId = e.class_id;

                    // Check if user is currently on this class chat page
                    const currentPath = window.location.pathname;
                    const urlParams = new URLSearchParams(window.location.search);
                    const urlClassId = urlParams.get('class');
                    const activeClassId = window.currentClassId || urlClassId;

                    // Don't show notification if already on this chat page with this class open
                    if (currentPath === '/instructor/chat' && activeClassId == classId) {
                        return;
                    }

                    // Increment global navbar badge
                    currentUnreadCount++;
                    updateChatBadge(currentUnreadCount);

                    // Increment specific class badge in conversation list (if on chat page)
                    if (currentPath === '/instructor/chat' && typeof window.fetchClassUnreadCount === 'function') {
                        window.fetchClassUnreadCount(classId);
                    }

                    // Show toast notification
                    showChatNotification(senderName, messageText, classId, className);
                });

            // Listen to notification.created event for announcements and other notifications
            const userId = window.appConfig.userId;
            if (userId) {
                window.Echo.private('instructor-general-notifications.' + userId)
                    .listen('.notification.created', (e) => {
                        const notification = e.notification;

                        // Check if it's an announcement
                        if (notification.action_type === 'announcement') {
                            const title = notification.title || 'New Announcement';
                            const message = notification.message || '';

                            // Show announcement notification
                            showAnnouncementNotification(title, message);
                        }
                        // Can handle other notification types here in the future
                    });
            }
        }

        // Start trying to setup Echo listener
        setupEchoListener();

        // Badge counter polling and updates
        let currentUnreadCount = 0;

        function updateChatBadge(count) {
            const badge = document.getElementById('chatUnreadBadge');
            if (!badge) return;

            currentUnreadCount = count;

            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : count;
                badge.style.display = '';

                // Add pulse animation
                badge.style.animation = 'pulse 2s infinite';
            } else {
                badge.style.display = 'none';
            }
        }

        // Make fetchUnreadCount globally accessible for chat page to call
        window.fetchUnreadCount = function() {
            fetch('/instructor/chat/unread-count', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateChatBadge(data.unread_count);
                }
            })
            .catch(error => {
            });
        };

        // Fetch initial count on page load
        window.fetchUnreadCount();

        // Poll every 30 seconds as fallback
        setInterval(window.fetchUnreadCount, 30000);
    })();
    </script>
    @endif
</body>
</html>