<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
    {
        $tools = Tool::withCount('videos')->latest()->paginate(15);
        return view('admin.tools.index', compact('tools'));
    }

    public function create()
    {
        return view('admin.tools.form');
    }

    public function edit($id)
    {
        $tool = Tool::findOrFail($id);
        return view('admin.tools.form', compact('tool'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Tool::create($request->only('name'));
        return redirect('/admin/tools')->with('success', 'Tool berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Tool::findOrFail($id)->update($request->only('name'));
        return redirect('/admin/tools')->with('success', 'Tool berhasil diperbarui');
    }

    public function destroy($id)
    {
        Tool::findOrFail($id)->delete();
        return redirect('/admin/tools')->with('success', 'Tool berhasil dihapus');
    }
}
