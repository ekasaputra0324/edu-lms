<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'siswa');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->withCount('transactions')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::where('role', 'siswa')
            ->with([
                'transactions.course.typeCourse',
                'transactions.payment',
                'reviews.course',
                'vouchers',
                'certificates.course',
            ])
            ->findOrFail($id);

        $quizAttempts = QuizAttempt::where('user_id', $user->id)
            ->with(['quiz:id,title', 'quiz.course'])
            ->latest()
            ->get();

        $stats = [
            'total_transactions' => $user->transactions->count(),
            'courses_bought' => $user->transactions->filter(fn($t) => $t->payment && $t->payment->status === 'success')->count(),
            'total_paid' => $user->transactions->filter(fn($t) => $t->payment && $t->payment->status === 'success')->sum('grand_total'),
            'total_reviews' => $user->reviews->count(),
            'total_certificates' => $user->certificates->count(),
            'total_quiz_attempts' => $quizAttempts->count(),
        ];

        return view('admin.users.show', compact('user', 'stats', 'quizAttempts'));
    }

    public function suspend(Request $request, $id)
    {
        $request->validate([
            'suspend_reason' => 'required|string|max:255',
        ]);

        $user = User::where('role', 'siswa')->findOrFail($id);
        $user->update([
            'is_suspended' => true,
            'suspended_at' => now(),
            'suspend_reason' => $request->suspend_reason,
        ]);

        activity('admin')
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['reason' => $request->suspend_reason])
            ->event('suspended')
            ->log("Suspended user \"{$user->name}\"");

        return redirect()->back()->with('success', 'User berhasil di-suspend.');
    }

    public function unsuspend($id)
    {
        $user = User::where('role', 'siswa')->findOrFail($id);
        $user->update([
            'is_suspended' => false,
            'suspended_at' => null,
            'suspend_reason' => null,
        ]);

        activity('admin')
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->event('unsuspended')
            ->log("Unsuspended user \"{$user->name}\"");

        return redirect()->back()->with('success', 'User berhasil di-unsuspend.');
    }

    public function export(): StreamedResponse
    {
        $filename = 'users_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Phone', 'Address', 'Status', 'Joined Date']);

            User::where('role', 'siswa')
                ->orderBy('name')
                ->chunk(500, function ($users) use ($handle) {
                    foreach ($users as $user) {
                        fputcsv($handle, [
                            $user->name,
                            $user->email,
                            $user->number_phone ?? '',
                            $user->address ?? '',
                            $user->is_suspended ? 'Suspended' : 'Active',
                            $user->created_at->format('Y-m-d'),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
