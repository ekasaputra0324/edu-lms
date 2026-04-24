<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>

    <!-- Page title for mobile -->
    <div class="navbar-nav d-block d-sm-none">
        <span class="nav-link text-dark font-weight-bold">@yield('page-title', 'Dashboard')</span>
    </div>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Live Clock -->
        <li class="nav-item d-none d-sm-inline-block">
            <div class="nav-link" id="live-clock">
                <i class="fas fa-clock mr-1"></i>Loading...
            </div>
        </li>

        <!-- Chat Messages Badge for Instructor -->
        @if(Auth::check() && Auth::user()->role == 2)
        <li class="nav-item">
            <a class="nav-link" href="{{ route('instructor.chat.index') }}" id="chatBadgeLink" title="Class Chat">
                <i class="fas fa-comments"></i>
                <span class="badge badge-danger navbar-badge" id="chatUnreadBadge" style="display: none;">0</span>
            </a>
        </li>
        @endif

        <!-- Notifications Dropdown Menu -->
        @if(Auth::check() && (Auth::user()->role == 1 || Auth::user()->role == 2))
            @php
                $user = Auth::user();
                $instructor = null;
                $unreadCount = 0;
                $recentNotifications = collect();

                // For Admin (role 1)
                if ($user->role == 1) {
                    // Admin notifications - using existing admin notification system
                    $unreadCount = 0;
                    $recentNotifications = collect();
                }

                // For Instructor (role 2) - Only show substitute notifications
                try {
                    $instructor = $user ? $user->instructor : null;
                } catch (Exception $e) {
                    $instructor = null;
                }

                if ($user->role == 2 && $instructor && is_object($instructor) && $instructor->exists) {
                    // Get unread substitute notifications only
                    $substituteUnread = App\Models\SubstituteNotification::where('substitute_instructor_id', $instructor->id)
                        ->whereNull('viewed_at')
                        ->count();

                    $unreadCount = $substituteUnread;

                    // Get recent substitute notifications (max 5 for dropdown)
                    $substitute = collect();
                    try {
                        $substitute = App\Models\SubstituteNotification::where('substitute_instructor_id', $instructor->id)
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get()
                            ->map(function($n) {
                                if (!is_object($n) || !$n->created_at) {
                                    return null;
                                }
                                return [
                                    'id' => 'substitute_' . $n->id,
                                    'title' => 'Substitute Request',
                                    'message' => 'New substitute opportunity available',
                                    'icon' => 'fas fa-user-friends',
                                    'color' => $n->status === 'sent' ? 'warning' : 'info',
                                    'created_at' => $n->created_at,
                                    'is_read' => !is_null($n->viewed_at),
                                    'url' => route('instructor.substitute.notification', $n->id)
                                ];
                            })
                            ->filter(); // Remove null items
                    } catch (Exception $e) {
                        $substitute = collect();
                    }

                    $recentNotifications = $substitute;
                }
            @endphp

            <li class="nav-item dropdown">
                <a class="nav-link notification-bell" data-toggle="dropdown" href="#" id="notificationBell">
                    <i class="far fa-bell"></i>
                    @if($unreadCount > 0)
                        <span class="badge badge-warning navbar-badge notification-badge" id="notificationBadge">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" id="notificationDropdown">
                    <span class="dropdown-item dropdown-header">
                        {{ $unreadCount }} {{ $unreadCount == 1 ? 'Notification' : 'Notifications' }}
                    </span>

                    @if($recentNotifications->count() > 0)
                        <div class="dropdown-divider"></div>
                        @foreach($recentNotifications as $notification)
                            <a href="{{ $notification['url'] }}" class="dropdown-item notification-item {{ !$notification['is_read'] ? 'unread' : '' }}"
                               data-id="{{ $notification['id'] }}" onclick="markNotificationAsRead('{{ $notification['id'] }}')">
                                <div class="d-flex align-items-start">
                                    <i class="{{ $notification['icon'] }} mr-2 text-{{ $notification['color'] }} mt-1"></i>
                                    <div class="flex-grow-1">
                                        <div class="font-weight-bold text-sm">{{ Str::limit($notification['title'], 25) }}</div>
                                        <div class="text-muted text-xs">{{ Str::limit($notification['message'], 35) }}</div>
                                        <div class="text-muted text-xs">
                                            <i class="fas fa-clock mr-1"></i>{{ $notification['created_at']->diffForHumans() }}
                                        </div>
                                    </div>
                                    @if(!$notification['is_read'])
                                        <div class="unread-dot bg-primary rounded-circle" style="width: 8px; height: 8px; margin-top: 8px;"></div>
                                    @endif
                                </div>
                            </a>
                            @if(!$loop->last)
                                <div class="dropdown-divider"></div>
                            @endif
                        @endforeach
                        <div class="dropdown-divider"></div>
                        <a href="{{ Auth::user()->role == 1 ? route('admin.notifications.index') : route('instructor.substitute.notifications') }}" class="dropdown-item dropdown-footer text-center">
                            <i class="fas fa-bell mr-1"></i> View All Notifications
                        </a>
                    @else
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-item text-center text-muted">
                            <i class="fas fa-bell-slash mb-2" style="font-size: 2rem;"></i>
                            <br>No notifications
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="{{ Auth::user()->role == 1 ? route('admin.notifications.index') : route('instructor.substitute.notifications') }}" class="dropdown-item dropdown-footer text-center">
                            View Notifications
                        </a>
                    @endif
                </div>
            </li>

            <style>
                .notification-item.unread {
                    background-color: #f8f9ff;
                    border-left: 3px solid #007bff;
                }
                .notification-item:hover {
                    background-color: #f5f5f5;
                }
                .notification-bell {
                    position: relative;
                }
                .notification-badge {
                    animation: pulse 2s infinite;
                }
                @keyframes pulse {
                    0% { transform: scale(1); }
                    50% { transform: scale(1.1); }
                    100% { transform: scale(1); }
                }
            </style>
        @else
            <!-- Default notification for non-instructor users -->
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-bell"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <span class="dropdown-item dropdown-header">Notifications</span>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-item text-center text-muted">
                        No notifications available
                    </div>
                </div>
            </li>
        @endif

        <!-- User Dropdown -->
        @php
            $user = Auth::user();
            $userName = $user->name ?? 'User';
            $userEmail = $user->email ?? '';
            $userRole = $user->role;
            $roleText = $userRole == 1 ? 'Admin' : ($userRole == 2 ? 'Instructor' : 'Student');
        @endphp

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">
                <i class="far fa-user-circle mr-1"></i>
                <span class="d-none d-sm-inline">{{ $userName }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-header">
                    <strong>{{ $userName }}</strong>
                    <small class="text-muted d-block">{{ $userEmail }}</small>
                    <small class="text-muted d-block">{{ $roleText }}</small>
                </div>
                <div class="dropdown-divider"></div>
                @if($userRole == 2)
                    <a href="{{ route('instructor.profile.index') }}" class="dropdown-item">
                        <i class="fas fa-user-cog mr-2"></i> Profile Settings
                    </a>
                @else
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-user-cog mr-2"></i> Profile Settings
                    </a>
                @endif
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ $userRole == 1 ? route('admin.logout') : route('instructor.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </div>
        </li>

        <!-- Fullscreen toggle -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
    </ul>
</nav>
