<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;

class MembershipPlanController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::ordered()->paginate(15);
        return view('admin.memberships.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.memberships.form');
    }

    public function edit($id)
    {
        $plan = MembershipPlan::findOrFail($id);
        return view('admin.memberships.form', compact('plan'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePlan($request);
        $data['slug'] = MembershipPlan::generateUniqueSlug($data['name']);
        $data['benefits'] = array_values(array_filter($request->input('benefits', [])));

        MembershipPlan::create($data);

        activity('membership')
            ->withProperties(['name' => $data['name']])
            ->event('created')
            ->log("Membership plan \"{$data['name']}\" created");

        return redirect('/admin/memberships')->with('success', 'Paket membership berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $plan = MembershipPlan::findOrFail($id);
        $data = $this->validatePlan($request);
        $data['slug'] = MembershipPlan::generateUniqueSlug($data['name'], $plan->id);
        $data['benefits'] = array_values(array_filter($request->input('benefits', [])));

        $plan->update($data);

        activity('membership')
            ->performedOn($plan)
            ->withProperties(['name' => $data['name']])
            ->event('updated')
            ->log("Membership plan \"{$data['name']}\" updated");

        return redirect('/admin/memberships')->with('success', 'Paket membership berhasil diperbarui');
    }

    public function destroy($id)
    {
        $plan = MembershipPlan::findOrFail($id);
        $name = $plan->name;
        $plan->delete();

        activity('membership')
            ->withProperties(['name' => $name])
            ->event('deleted')
            ->log("Membership plan \"{$name}\" deleted");

        return redirect('/admin/memberships')->with('success', 'Paket membership berhasil dihapus');
    }

    public function toggleActive($id)
    {
        $plan = MembershipPlan::findOrFail($id);
        $plan->update(['is_active' => !$plan->is_active]);

        $status = $plan->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect('/admin/memberships')->with('success', "Paket \"{$plan->name}\" berhasil {$status}");
    }

    private function validatePlan(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'benefits' => 'nullable|array',
            'benefits.*' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_type' => 'required|in:monthly,yearly,lifetime,custom',
            'duration_days' => 'nullable|integer|min:1',
            'show_price' => 'boolean',
            'whatsapp_number' => 'nullable|string|max:20',
            'whatsapp_message' => 'nullable|string|max:500',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['show_price'] = $request->boolean('show_price');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $request->input('sort_order', 0) ?: 0;

        return $validated;
    }
}
