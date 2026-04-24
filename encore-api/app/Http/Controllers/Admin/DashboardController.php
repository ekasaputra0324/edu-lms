<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isInstructor()) {
            return redirect('/admin/instructor-dashboard');
        }
        if ($user->isReviewer()) {
            return redirect('/admin/reviewer-dashboard');
        }

        // Single query for all stats using subqueries
        $stats = Cache::remember('dashboard_stats', 60, function () {
            return DB::selectOne("
                SELECT
                    (SELECT COUNT(*) FROM users WHERE role = 'siswa') as total_users,
                    (SELECT COUNT(*) FROM courses) as total_courses,
                    (SELECT COUNT(*) FROM transactions) as total_transactions,
                    (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'success') as total_revenue,
                    (SELECT COUNT(*) FROM certificates) as total_certificates,
                    (SELECT COUNT(*) FROM reviews) as total_reviews,
                    (SELECT COALESCE(ROUND(AVG(rating), 1), 0) FROM reviews) as avg_rating
            ");
        });

        $stats = [
            'total_users' => $stats->total_users,
            'total_courses' => $stats->total_courses,
            'total_transactions' => $stats->total_transactions,
            'total_revenue' => $stats->total_revenue,
            'total_certificates' => $stats->total_certificates,
            'total_reviews' => $stats->total_reviews,
            'avg_rating' => $stats->avg_rating,
        ];

        // Recent transactions with selective eager loading
        $recentTransactions = Transaction::with([
            'user:id,name,email',
            'course:id,title',
            'payment:id,amount,status,method',
        ])
            ->select('id', 'user_id', 'course_id', 'payment_id', 'date', 'grand_total', 'created_at')
            ->latest()
            ->limit(10)
            ->get();

        // Monthly revenue - cached for 5 minutes
        $monthlyRevenue = Cache::remember('dashboard_monthly_revenue_' . now()->year, 300, function () {
            return Payment::where('status', 'success')
                ->whereYear('date', now()->year)
                ->selectRaw('MONTH(date) as month_num, SUM(amount) as total')
                ->groupBy('month_num')
                ->orderBy('month_num')
                ->pluck('total', 'month_num');
        });

        $months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $revenueLabels = $months;
        $revenueData = [];
        for ($i = 1; $i <= 12; $i++) {
            $revenueData[] = (float) ($monthlyRevenue[$i] ?? 0);
        }

        // Transaction status - cached for 5 minutes
        $transactionStatus = Cache::remember('dashboard_tx_status', 300, function () {
            return Payment::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status');
        });

        $statusLabels = $transactionStatus->keys()->toArray();
        $statusData = $transactionStatus->values()->toArray();

        // User map data - cached for 15 minutes (heavy operation)
        $usersByCity = Cache::remember('dashboard_users_by_city', 900, function () {
            return $this->getUsersByCity();
        });

        // Popular courses by successful transactions
        $popularCourses = Cache::remember('dashboard_popular_courses', 300, function () {
            return Course::select('courses.id', 'courses.title')
                ->join('transactions', 'courses.id', '=', 'transactions.course_id')
                ->join('payments', 'transactions.payment_id', '=', 'payments.id')
                ->where('payments.status', 'success')
                ->groupBy('courses.id', 'courses.title')
                ->selectRaw('COUNT(transactions.id) as purchase_count')
                ->orderByDesc('purchase_count')
                ->limit(5)
                ->get();
        });

        return view('admin.dashboard', compact(
            'stats', 'recentTransactions',
            'revenueLabels', 'revenueData',
            'statusLabels', 'statusData',
            'usersByCity', 'popularCourses'
        ));
    }

    public function onlineUsers()
    {
        $count = User::where('role', 'siswa')
            ->where('last_active_at', '>=', now()->subMinutes(5))
            ->count();

        return response()->json(['count' => $count]);
    }

    private function getUsersByCity(): array
    {
        // Only fetch address column, no model hydration overhead
        $addresses = User::where('role', 'siswa')
            ->whereNotNull('address')
            ->where('address', '!=', '')
            ->pluck('address');

        $cityCoords = [
            'jakarta' => [-6.2088, 106.8456],
            'surabaya' => [-7.2575, 112.7521],
            'bandung' => [-6.9175, 107.6191],
            'medan' => [3.5952, 98.6722],
            'semarang' => [-6.9666, 110.4196],
            'makassar' => [-5.1477, 119.4327],
            'palembang' => [-2.9761, 104.7754],
            'tangerang' => [-6.1783, 106.6319],
            'depok' => [-6.4025, 106.7942],
            'bekasi' => [-6.2383, 106.9756],
            'bogor' => [-6.5971, 106.8060],
            'yogyakarta' => [-7.7956, 110.3695],
            'jogja' => [-7.7956, 110.3695],
            'malang' => [-7.9666, 112.6326],
            'solo' => [-7.5755, 110.8243],
            'denpasar' => [-8.6500, 115.2167],
            'bali' => [-8.3405, 115.0920],
            'balikpapan' => [-1.2379, 116.8529],
            'pontianak' => [-0.0263, 109.3425],
            'manado' => [1.4748, 124.8421],
            'lampung' => [-5.4500, 105.2667],
            'batam' => [1.0456, 104.0305],
            'padang' => [-0.9471, 100.4172],
            'pekanbaru' => [0.5071, 101.4478],
            'banjarmasin' => [-3.3194, 114.5908],
            'cirebon' => [-6.7320, 108.5523],
            'sukabumi' => [-6.9277, 106.9300],
            'tasikmalaya' => [-7.3274, 108.2207],
            'garut' => [-7.2170, 107.9085],
            'cianjur' => [-6.8207, 107.1410],
        ];

        $cityCount = [];
        foreach ($addresses as $address) {
            $addr = strtolower($address);
            foreach ($cityCoords as $city => $coords) {
                if (str_contains($addr, $city)) {
                    if (!isset($cityCount[$city])) {
                        $cityCount[$city] = ['name' => ucfirst($city), 'lat' => $coords[0], 'lng' => $coords[1], 'count' => 0];
                    }
                    $cityCount[$city]['count']++;
                    break;
                }
            }
        }

        return array_values($cityCount);
    }
}
