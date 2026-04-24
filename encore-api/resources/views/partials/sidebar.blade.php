<!-- Main Sidebar Container -->

@php
    $userRole = Auth::user()->role;
    $role = $userRole == 1 ? 'admin' : ($userRole == 2 ? 'instructor' : 'student');
@endphp
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Brand Logo -->
        <a href="{{ $role == 'admin' ? route('admin.dashboard.index') : route('instructor.dashboard.index') }}">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595"
                        alt="Encore Creative Center"
                      >
                </div>
                <div class="brand-content ml-3">
                    <span class="brand-text font-weight-bold"
                        style="color: #ffffff; font-size: 1.2rem; line-height: 1.2;">Encore</span>
                    <small class="d-block text-sm"
                        style="color: #b8c7ce; margin-top: 2px;">{{ $role == 'admin' ? 'Admin Panel' : 'Instructor Panel' }}</small>
                </div>
            </div>
        </a>



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item mb-1">
                    <a href="{{ $role == 'admin' ? route('admin.dashboard.index') : route('instructor.dashboard.index') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard.*', 'instructor.dashboard.*') ? 'active' : '' }}"
                        style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-tachometer-alt" style="width: 20px;"></i>
                        <p class="ml-2">Dashboard</p>
                    </a>
                </li>

                <!-- My Teaching Section (Instructor) -->
                @if ($role == 'instructor')
                <li class="nav-header nav-section-divider"
                    style="margin-top: 1.5rem; border-top: 1px solid #4f5962; padding-top: 1rem;">
                    <span class="nav-section-title"
                        style="color: #adb5bd; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 0.5rem 1rem 0.25rem 1rem;">
                        <i class="fas fa-chalkboard-teacher mr-2"></i>My Teaching
                    </span>
                </li>

                <li class="nav-item mb-1">
                    <a href='{{ route('instructor.classes.index') }}'
                        class="nav-link {{ request()->routeIs('instructor.classes.*') ? 'active' : '' }}"
                        style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-chalkboard-teacher" style="width: 20px;"></i>
                        <p class="ml-2">Classes</p>
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.schedules.index') }}"
                        class="nav-link {{ request()->routeIs('instructor.schedules.*') ? 'active' : '' }}"
                        style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-calendar-alt" style="width: 20px;"></i>
                        <p class="ml-2">Schedules</p>
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.families.index') }}"
                        class="nav-link {{ request()->routeIs('instructor.families.*') ? 'active' : '' }}"
                        style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-user-graduate" style="width: 20px;"></i>
                        <p class="ml-2">Students</p>
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.message-activities.index') }}"
                        class="nav-link {{ request()->routeIs('instructor.message-activities.*') ? 'active' : '' }}"
                        style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-clipboard-list" style="width: 20px;"></i>
                        <p class="ml-2">Activities</p>
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.chat.index') }}"
                        class="nav-link {{ request()->routeIs('instructor.chat.*') ? 'active' : '' }}"
                        style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-comment-dots" style="width: 20px;"></i>
                        <p class="ml-2">Messages</p>
                    </a>
                </li>

                <!-- Substitute Teaching Section -->
                <li class="nav-header nav-section-divider"
                    style="margin-top: 1.5rem; border-top: 1px solid #4f5962; padding-top: 1rem;">
                    <span class="nav-section-title"
                        style="color: #adb5bd; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 0.5rem 1rem 0.25rem 1rem;">
                        <i class="fas fa-user-friends mr-2"></i>Substitute Teaching
                    </span>
                </li>

                @php
                    try {
                        $currentInstructor = \App\Helpers\InstructorHelper::getCurrentInstructorRecord();
                        $pendingSubNotifications = $currentInstructor ? \App\Models\SubstituteNotification::where('substitute_instructor_id', $currentInstructor->id)
                            ->whereIn('status', ['sent', 'viewed'])
                            ->count() : 0;
                        $activeSubAssignments = $currentInstructor ? \App\Models\SubstituteAssignment::where('substitute_instructor_id', $currentInstructor->id)
                            ->where('status', 'active')
                            ->count() : 0;
                    } catch (\Exception $e) {
                        $pendingSubNotifications = 0;
                        $activeSubAssignments = 0;
                    }
                @endphp

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.substitute.index') }}"
                       class="nav-link {{ request()->routeIs('instructor.substitute.index') ? 'active' : '' }}"
                       style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-tachometer-alt" style="width: 20px;"></i>
                        <p class="ml-2">Overview</p>
                        @if($pendingSubNotifications > 0 || $activeSubAssignments > 0)
                            <span class="right badge badge-primary">{{ $pendingSubNotifications + $activeSubAssignments }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.substitute.notifications') }}"
                       class="nav-link {{ request()->routeIs('instructor.substitute.notifications') ? 'active' : '' }}"
                       style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-bullhorn" style="width: 20px;"></i>
                        <p class="ml-2">Opportunities</p>
                        @if($pendingSubNotifications > 0)
                            <span class="right badge badge-warning">{{ $pendingSubNotifications }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.substitute.assignments') }}"
                       class="nav-link {{ request()->routeIs('instructor.substitute.assignments') ? 'active' : '' }}"
                       style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-check-circle" style="width: 20px;"></i>
                        <p class="ml-2">Assignments</p>
                        @if($activeSubAssignments > 0)
                            <span class="right badge badge-success">{{ $activeSubAssignments }}</span>
                        @endif
                    </a>
                </li>

                @php
                    // Count how many substitutes are covering for this instructor
                    try {
                        $mySubstitutesCount = $currentInstructor ? \App\Models\SubstituteAssignment::where('original_instructor_id', $currentInstructor->id)
                            ->where('status', 'active')
                            ->count() : 0;
                    } catch (\Exception $e) {
                        $mySubstitutesCount = 0;
                    }
                @endphp

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.substitute.my-substitutes') }}"
                       class="nav-link {{ request()->routeIs('instructor.substitute.my-substitutes') ? 'active' : '' }}"
                       style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-users" style="width: 20px;"></i>
                        <p class="ml-2">My Coverage</p>
                        @if($mySubstitutesCount > 0)
                            <span class="right badge badge-info">{{ $mySubstitutesCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Hours & Time Off Section -->
                <li class="nav-header nav-section-divider" style="margin-top: 1.5rem; border-top: 1px solid #4f5962; padding-top: 1rem;">
                    <span class="nav-section-title" style="color: #adb5bd; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 0.5rem 1rem 0.25rem 1rem;">
                        <i class="fas fa-clock mr-2"></i>Hours & Time Off
                    </span>
                </li>

                @php
                    try {
                        $currentInstructor = \App\Helpers\InstructorHelper::getCurrentInstructorRecord();
                        $pendingManualLogs = $currentInstructor ? \App\Models\InstructorLogHour::where('instructor_id', $currentInstructor->id)
                            ->where('is_manual_entry', true)
                            ->where('approval_status', 'pending')
                            ->count() : 0;
                        $pendingTimeOff = $currentInstructor ? \App\Models\TimeOffRequest::where('instructor_id', $currentInstructor->id)
                            ->where('status', 'pending')
                            ->count() : 0;
                    } catch (\Exception $e) {
                        $pendingManualLogs = 0;
                        $pendingTimeOff = 0;
                    }
                @endphp

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.clock-in.history') }}"
                        class="nav-link {{ request()->routeIs('instructor.clock-in.*', 'instructor.log-hours.*') ? 'active' : '' }}"
                        style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-business-time" style="width: 20px;"></i>
                        <p class="ml-2">Work Hours</p>
                        @if($pendingManualLogs > 0)
                            <span class="badge badge-warning right">{{ $pendingManualLogs }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.time-off.index') }}"
                       class="nav-link {{ request()->routeIs('instructor.time-off*') ? 'active' : '' }}"
                       style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-umbrella-beach" style="width: 20px;"></i>
                        <p class="ml-2">Time Off</p>
                        @if($pendingTimeOff > 0)
                            <span class="badge badge-info right">{{ $pendingTimeOff }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('instructor.timesheets.index') }}"
                        class="nav-link {{ request()->routeIs('instructor.timesheets.*') ? 'active' : '' }}"
                        style="border-radius: 8px; margin: 0 8px;">
                        <i class="nav-icon fas fa-file-invoice-dollar" style="width: 20px;"></i>
                        <p class="ml-2">Timesheets</p>
                    </a>
                </li>

                @elseif($role == 'admin')
                    <!-- ========================================
                         ADMIN SIDEBAR - PROFESSIONAL STRUCTURE
                         ======================================== -->

                    <!-- Academic Management Section -->
                    <li class="nav-header nav-section-divider"
                        style="margin-top: 1.5rem; border-top: 1px solid #4f5962; padding-top: 1rem;">
                        <span class="nav-section-title"
                            style="color: #adb5bd; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 0.5rem 1rem 0.25rem 1rem;">
                            <i class="fas fa-graduation-cap mr-2"></i>Academic Management
                        </span>
                    </li>

                    <li class="nav-item mb-1">
                        <a href='{{ route('admin.classes.index') }}'
                            class="nav-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-chalkboard" style="width: 20px;"></i>
                            <p class="ml-2">Classes</p>
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.instructors.index') }}"
                            class="nav-link {{ request()->routeIs('admin.instructors.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-user-tie" style="width: 20px;"></i>
                            <p class="ml-2">Instructors</p>
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.families.index') }}"
                            class="nav-link {{ request()->routeIs('admin.families.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-users" style="width: 20px;"></i>
                            <p class="ml-2">Families & Students</p>
                        </a>
                    </li>

                    <!-- Time & Attendance Section -->
                    <li class="nav-header nav-section-divider"
                        style="margin-top: 1.5rem; border-top: 1px solid #4f5962; padding-top: 1rem;">
                        <span class="nav-section-title"
                            style="color: #adb5bd; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 0.5rem 1rem 0.25rem 1rem;">
                            <i class="fas fa-user-clock mr-2"></i>Time & Attendance
                        </span>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.time-off.index') }}"
                            class="nav-link {{ request()->routeIs('admin.time-off.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-umbrella-beach" style="width: 20px;"></i>
                            <p class="ml-2">Time Off Requests</p>
                            @php
                                try {
                                    $pendingApprovals = \App\Models\TimeOffRequest::where('status', 'pending')->count();
                                } catch (\Exception $e) {
                                    $pendingApprovals = 0;
                                }
                            @endphp
                            @if($pendingApprovals > 0)
                            <small class="badge badge-danger right">{{ $pendingApprovals }}</small>
                            @endif
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.log-hours.index') }}"
                            class="nav-link {{ request()->routeIs('admin.log-hours.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-clock" style="width: 20px;"></i>
                            <p class="ml-2">Manual Hour Logs</p>
                            @php
                                try {
                                    $pendingManualApprovals = \App\Models\InstructorLogHour::where('is_manual_entry', true)
                                        ->where('approval_status', 'pending')
                                        ->count();
                                } catch (\Exception $e) {
                                    $pendingManualApprovals = 0;
                                }
                            @endphp
                            @if($pendingManualApprovals > 0)
                            <small class="badge badge-warning right">{{ $pendingManualApprovals }}</small>
                            @endif
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.timesheets.index') }}"
                            class="nav-link {{ request()->routeIs('admin.timesheets.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-file-invoice" style="width: 20px;"></i>
                            <p class="ml-2">Timesheet Approvals</p>
                            @php
                                try {
                                    $pendingTimesheets = \App\Models\Timesheet::where('status', 'pending')->count();
                                } catch (\Exception $e) {
                                    $pendingTimesheets = 0;
                                }
                            @endphp
                            @if($pendingTimesheets > 0)
                            <small class="badge badge-warning right">{{ $pendingTimesheets }}</small>
                            @endif
                        </a>
                    </li>

                    <!-- Financial Management Section -->
                    <li class="nav-header nav-section-divider"
                        style="margin-top: 1.5rem; border-top: 1px solid #4f5962; padding-top: 1rem;">
                        <span class="nav-section-title"
                            style="color: #adb5bd; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 0.5rem 1rem 0.25rem 1rem;">
                            <i class="fas fa-dollar-sign mr-2"></i>Financial Management
                        </span>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.payments.index') }}"
                            class="nav-link {{ request()->routeIs('admin.payments.index') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-chart-line" style="width: 20px;"></i>
                            <p class="ml-2">Payment Overview</p>
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.payments.pending') }}"
                            class="nav-link {{ request()->routeIs('admin.payments.pending') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-hourglass-half" style="width: 20px;"></i>
                            <p class="ml-2">Pending Approvals</p>
                            @php
                                try {
                                    $pendingPayments = \App\Models\Payment::where('approval_status', 'pending_approval')->count();
                                } catch (\Exception $e) {
                                    $pendingPayments = 0;
                                }
                            @endphp
                            @if($pendingPayments > 0)
                            <small class="badge badge-warning right">{{ $pendingPayments }}</small>
                            @endif
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.payments.all') }}"
                            class="nav-link {{ request()->routeIs('admin.payments.all') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-receipt" style="width: 20px;"></i>
                            <p class="ml-2">Transaction History</p>
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.financial-assistance.index') }}"
                            class="nav-link {{ request()->routeIs('admin.financial-assistance.index') || request()->routeIs('admin.financial-assistance.show') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-hand-holding-usd" style="width: 20px;"></i>
                            <p class="ml-2">Financial Assistance</p>
                            @php
                                try {
                                    $pendingFinancialAssistance = \App\Models\FinancialAssistanceRequest::where('status', 'pending')->count();
                                } catch (\Exception $e) {
                                    $pendingFinancialAssistance = 0;
                                }
                            @endphp
                            @if($pendingFinancialAssistance > 0)
                            <small class="badge badge-warning right">{{ $pendingFinancialAssistance }}</small>
                            @endif
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.financial-assistance.credits.index') }}"
                            class="nav-link {{ request()->routeIs('admin.financial-assistance.credits.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-coins" style="width: 20px;"></i>
                            <p class="ml-2">Student Credits</p>
                            @php
                                try {
                                    $availableCredits = \App\Models\StudentCredit::available()->count();
                                } catch (\Exception $e) {
                                    $availableCredits = 0;
                                }
                            @endphp
                            @if($availableCredits > 0)
                            <small class="badge badge-success right">{{ $availableCredits }}</small>
                            @endif
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.trade-requests.index') }}"
                            class="nav-link {{ request()->routeIs('admin.trade-requests.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-exchange-alt" style="width: 20px;"></i>
                            <p class="ml-2">Trade Requests</p>
                            @php
                                try {
                                    $pendingTradeRequests = \App\Models\TradeRequest::where('status', 'pending')->count();
                                } catch (\Exception $e) {
                                    $pendingTradeRequests = 0;
                                }
                            @endphp
                            @if($pendingTradeRequests > 0)
                            <small class="badge badge-info right">{{ $pendingTradeRequests }}</small>
                            @endif
                        </a>
                    </li>

                    <!-- Communications Section -->
                    <li class="nav-header nav-section-divider"
                        style="margin-top: 1.5rem; border-top: 1px solid #4f5962; padding-top: 1rem;">
                        <span class="nav-section-title"
                            style="color: #adb5bd; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 0.5rem 1rem 0.25rem 1rem;">
                            <i class="fas fa-comments mr-2"></i>Communications
                        </span>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.announcements.index') }}"
                            class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-bullhorn" style="width: 20px;"></i>
                            <p class="ml-2">Announcements</p>
                        </a>
                    </li>

                    <!-- System & Data Section -->
                    <li class="nav-header nav-section-divider"
                        style="margin-top: 1.5rem; border-top: 1px solid #4f5962; padding-top: 1rem;">
                        <span class="nav-section-title"
                            style="color: #adb5bd; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 0.5rem 1rem 0.25rem 1rem;">
                            <i class="fas fa-cog mr-2"></i>System & Data
                        </span>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.master-data.index') }}"
                            class="nav-link {{ request()->routeIs('admin.master-data.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-database" style="width: 20px;"></i>
                            <p class="ml-2">Master Data</p>
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.activity-log.index') }}"
                            class="nav-link {{ request()->routeIs('admin.activity-log.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-history" style="width: 20px;"></i>
                            <p class="ml-2">Activity Logs</p>
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.archive.index') }}"
                            class="nav-link {{ request()->routeIs('admin.archive.*') ? 'active' : '' }}"
                            style="border-radius: 8px; margin: 0 8px;">
                            <i class="nav-icon fas fa-archive" style="width: 20px;"></i>
                            <p class="ml-2">Data Archive</p>
                        </a>
                    </li>
                @endif

                <!-- Footer Space -->
                <li class="nav-item" style="margin-top: 2rem;">
                    <div class="nav-link text-center" style="border-top: 1px solid #4f5962; padding-top: 1rem;">
                        <small class="text-muted">
                            <i class="fas fa-palette mr-1"></i>
                            Encore Creative Center
                        </small>
                    </div>
                </li>

            </ul>
        </nav>
    </div>
</aside>
