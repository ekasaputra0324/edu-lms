<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TypeCourse;
use Illuminate\Http\Request;

class TypeCourseController extends Controller
{
    public function index()
    {
        $types = TypeCourse::withCount('courses')->latest()->paginate(15);
        return view('admin.type-courses.index', compact('types'));
    }

    public function create()
    {
        return view('admin.type-courses.form');
    }

    public function edit($id)
    {
        $type = TypeCourse::findOrFail($id);
        return view('admin.type-courses.form', compact('type'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:type_courses,name']);
        TypeCourse::create($request->only('name'));
        return redirect('/admin/type-courses')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255|unique:type_courses,name,' . $id]);
        TypeCourse::findOrFail($id)->update($request->only('name'));
        return redirect('/admin/type-courses')->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        TypeCourse::findOrFail($id)->delete();
        return redirect('/admin/type-courses')->with('success', 'Kategori berhasil dihapus');
    }
}
