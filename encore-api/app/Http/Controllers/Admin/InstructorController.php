<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    public function index(Request $request)
    {
        $query = Instructor::withCount('courses')->latest();

        if ($request->has('search') && $request->search !== '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $instructors = $query->paginate(15)->withQueryString();
        return view('admin.instructors.index', compact('instructors'));
    }

    public function create()
    {
        return view('admin.instructors.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048',
            'bio' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'expertise' => 'nullable|string|max:500',
            'experience' => 'nullable|string',
            'education' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'role', 'bio', 'email', 'phone', 'expertise', 'experience', 'education']);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        Instructor::create($data);

        return redirect('/admin/instructors')->with('success', 'Instructor berhasil ditambahkan');
    }

    public function edit($id)
    {
        $instructor = Instructor::findOrFail($id);
        return view('admin.instructors.form', compact('instructor'));
    }

    public function update(Request $request, $id)
    {
        $instructor = Instructor::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048',
            'bio' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'expertise' => 'nullable|string|max:500',
            'experience' => 'nullable|string',
            'education' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'role', 'bio', 'email', 'phone', 'expertise', 'experience', 'education']);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $instructor->update($data);

        return redirect('/admin/instructors')->with('success', 'Instructor berhasil diperbarui');
    }

    public function destroy($id)
    {
        Instructor::findOrFail($id)->delete();
        return redirect('/admin/instructors')->with('success', 'Instructor berhasil dihapus');
    }
}
