<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with([
            'user:id,name,email',
            'course:id,title',
            'payment:id,amount,status,method,date',
            'voucher:id,code,discount_type,discount_value',
        ])->select('transactions.*');

        // Always join payments for filter capability
        $query->join('payments', 'transactions.payment_id', '=', 'payments.id');

        if ($request->filled('status')) {
            $query->where('payments.status', $request->status);
        }

        if ($request->filled('method')) {
            $query->where('payments.method', $request->method);
        }

        if ($request->filled('date_from')) {
            $query->where('transactions.date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('transactions.date', '<=', $request->date_to);
        }

        // Get available payment methods for filter dropdown (grouped)
        $methods = Payment::select('method')
            ->distinct()
            ->orderBy('method')
            ->pluck('method');

        $transactions = $query->latest('transactions.created_at')
            ->select('transactions.*')
            ->paginate(15)
            ->withQueryString();

        return view('admin.transactions.index', compact('transactions', 'methods'));
    }

    public function show($id)
    {
        $transaction = Transaction::with([
            'user:id,name,email,number_phone,address',
            'course:id,title,price,discount_price',
            'course.typeCourse:id,name',
            'course.instructors:id,name',
            'payment',
            'voucher',
        ])->findOrFail($id);

        return view('admin.transactions.show', compact('transaction'));
    }

    public function export(Request $request): StreamedResponse
    {
        $filename = 'transactions_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($request) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['User', 'Email', 'Course', 'Method', 'Total', 'Discount', 'Voucher', 'Status', 'Date']);

            $query = Transaction::with(['user:id,name,email', 'course:id,title', 'payment:id,amount,status,method', 'voucher:id,code'])
                ->join('payments', 'transactions.payment_id', '=', 'payments.id');

            if ($request->filled('status')) {
                $query->where('payments.status', $request->status);
            }
            if ($request->filled('method')) {
                $query->where('payments.method', $request->method);
            }
            if ($request->filled('date_from')) {
                $query->where('transactions.date', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->where('transactions.date', '<=', $request->date_to);
            }

            $query->select('transactions.*')
                ->latest('transactions.created_at')
                ->chunk(500, function ($transactions) use ($handle) {
                    foreach ($transactions as $trx) {
                        fputcsv($handle, [
                            $trx->user->name ?? '-',
                            $trx->user->email ?? '-',
                            $trx->course->title ?? '-',
                            $trx->payment->method ?? '-',
                            $trx->grand_total,
                            $trx->discount_amount ?? 0,
                            $trx->voucher->code ?? '',
                            $trx->payment->status ?? '-',
                            $trx->date->format('Y-m-d'),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
