<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserVoucher;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::withCount('users')
            ->with('users:id,name,email')
            ->latest()
            ->paginate(15);
        $users = User::where('role', 'siswa')
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();
        return view('admin.vouchers.index', compact('vouchers', 'users'));
    }

    public function create()
    {
        return view('admin.vouchers.form');
    }

    public function edit($id)
    {
        $voucher = Voucher::with('users:id,name,email')->findOrFail($id);
        $users = User::where('role', 'siswa')
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();
        return view('admin.vouchers.form', compact('voucher', 'users'));
    }

    public function assign(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $voucher = Voucher::findOrFail($id);

        UserVoucher::firstOrCreate([
            'user_id' => $request->user_id,
            'voucher_id' => $voucher->id,
        ]);

        $assignedUser = User::find($request->user_id);
        activity('admin')
            ->causedBy(Auth::user())
            ->performedOn($voucher)
            ->withProperties(['user_name' => $assignedUser?->name, 'voucher_code' => $voucher->code])
            ->event('assigned')
            ->log("Assigned voucher \"{$voucher->code}\" to \"{$assignedUser?->name}\"");

        return redirect('/admin/vouchers')->with('success', 'Voucher berhasil di-assign ke user');
    }

    public function unassign(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $voucher = Voucher::findOrFail($id);
        $unassignedUser = User::find($request->user_id);

        UserVoucher::where('voucher_id', $id)
            ->where('user_id', $request->user_id)
            ->delete();

        activity('admin')
            ->causedBy(Auth::user())
            ->performedOn($voucher)
            ->withProperties(['user_name' => $unassignedUser?->name, 'voucher_code' => $voucher->code])
            ->event('unassigned')
            ->log("Unassigned voucher \"{$voucher->code}\" from \"{$unassignedUser?->name}\"");

        return redirect('/admin/vouchers')->with('success', 'Voucher berhasil di-unassign dari user');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:vouchers,code',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'quota' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'visibility' => 'required|in:public,private',
            'is_new_user_only' => 'nullable|boolean',
            'terms' => 'nullable|string|max:1000',
        ]);

        Voucher::create([
            ...$request->only([
                'code', 'discount_type', 'discount_value', 'min_purchase',
                'max_discount', 'quota', 'start_date', 'end_date',
                'visibility', 'terms',
            ]),
            'is_active' => true,
            'is_new_user_only' => $request->boolean('is_new_user_only'),
        ]);

        return redirect('/admin/vouchers')->with('success', 'Voucher berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:vouchers,code,' . $id,
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'quota' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
            'visibility' => 'nullable|in:public,private',
            'is_new_user_only' => 'nullable|boolean',
            'terms' => 'nullable|string|max:1000',
        ]);

        $data = $request->only([
            'code', 'discount_type', 'discount_value', 'min_purchase',
            'max_discount', 'quota', 'start_date', 'end_date', 'is_active',
            'visibility', 'terms',
        ]);
        $data['is_new_user_only'] = $request->boolean('is_new_user_only');

        Voucher::findOrFail($id)->update($data);

        return redirect('/admin/vouchers')->with('success', 'Voucher berhasil diperbarui');
    }

    public function destroy($id)
    {
        Voucher::findOrFail($id)->delete();
        return redirect('/admin/vouchers')->with('success', 'Voucher berhasil dihapus');
    }
}
