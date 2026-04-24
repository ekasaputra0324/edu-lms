<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::withCount('materials', 'tools', 'teachingMaterials')->latest()->paginate(15);
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        $tools = Tool::select('id', 'name')->get();
        return view('admin.videos.form', compact('tools'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'nullable|url',
            'desc' => 'nullable|string',
            'duration' => 'nullable|integer|min:0',
            'tools' => 'nullable|array',
            'tools.*' => 'exists:tools,id',
        ]);

        $data = $request->only(['name', 'link', 'desc', 'duration']);

        $video = Video::create($data);

        if ($request->has('tools')) {
            $video->tools()->sync($request->tools);
        }

        return redirect('/admin/videos')->with('success', 'Video berhasil ditambahkan');
    }

    public function edit($id)
    {
        $video = Video::with('tools', 'teachingMaterials')->findOrFail($id);
        $tools = Tool::select('id', 'name')->get();
        return view('admin.videos.form', compact('video', 'tools'));
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'nullable|url',
            'desc' => 'nullable|string',
            'duration' => 'nullable|integer|min:0',
            'tools' => 'nullable|array',
            'tools.*' => 'exists:tools,id',
        ]);

        $data = $request->only(['name', 'link', 'desc', 'duration']);

        $video->update($data);

        if ($request->has('tools')) {
            $video->tools()->sync($request->tools);
        } else {
            $video->tools()->detach();
        }

        return redirect('/admin/videos')->with('success', 'Video berhasil diperbarui');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);
        $video->delete();
        return redirect('/admin/videos')->with('success', 'Video berhasil dihapus');
    }
}
