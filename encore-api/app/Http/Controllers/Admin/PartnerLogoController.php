<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerLogo;
use Illuminate\Http\Request;

class PartnerLogoController extends Controller
{
    public function index()
    {
        $partners = PartnerLogo::ordered()->get();
        return view('admin.partner-logos.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partner-logos.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->only(['name', 'order']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('partner-logos', 'public');
        }

        $data['order'] = $data['order'] ?? PartnerLogo::count();

        PartnerLogo::create($data);

        return redirect()->route('admin.partner-logos.index')->with('success', 'Partner berhasil ditambahkan');
    }

    public function edit($id)
    {
        $partner = PartnerLogo::findOrFail($id);
        return view('admin.partner-logos.form', compact('partner'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $partner = PartnerLogo::findOrFail($id);

        $data = $request->only(['name', 'order']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($partner->image && \Storage::disk('public')->exists($partner->image)) {
                \Storage::disk('public')->delete($partner->image);
            }
            $data['image'] = $request->file('image')->store('partner-logos', 'public');
        }

        $partner->update($data);

        return redirect()->route('admin.partner-logos.index')->with('success', 'Partner berhasil diperbarui');
    }

    public function destroy($id)
    {
        $partner = PartnerLogo::findOrFail($id);

        if ($partner->image && \Storage::disk('public')->exists($partner->image)) {
            \Storage::disk('public')->delete($partner->image);
        }

        $partner->delete();

        return redirect()->route('admin.partner-logos.index')->with('success', 'Partner berhasil dihapus');
    }
}
