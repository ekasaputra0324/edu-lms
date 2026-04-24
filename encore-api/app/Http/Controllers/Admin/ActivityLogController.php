<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with('causer')->latest();

        // Filter: log_name
        if ($request->filled('log_name')) {
            $query->where('log_name', $request->log_name);
        }

        // Filter: event
        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        // Filter: date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter: user search
        if ($request->filled('user_search')) {
            $search = $request->user_search;
            $query->whereHasMorph('causer', '*', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $activities = $query->paginate(50)->onEachSide(1)->withQueryString();

        // Stats for today
        $today = now()->toDateString();
        $stats = [
            'total' => Activity::whereDate('created_at', $today)->count(),
            'api_errors' => Activity::whereDate('created_at', $today)
                ->where('log_name', 'api')
                ->where('event', 'error')
                ->count(),
            'admin_actions' => Activity::whereDate('created_at', $today)
                ->whereIn('log_name', ['admin', 'auth'])
                ->count(),
            'api_requests' => Activity::whereDate('created_at', $today)
                ->where('log_name', 'api')
                ->count(),
        ];

        // Dropdown options
        $logNames = Activity::select('log_name')->distinct()->pluck('log_name')->filter()->sort()->values();
        $events = Activity::select('event')->distinct()->pluck('event')->filter()->sort()->values();

        return view('admin.activity-logs.index', compact('activities', 'stats', 'logNames', 'events'));
    }
}
