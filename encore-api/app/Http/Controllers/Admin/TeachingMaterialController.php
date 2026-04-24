<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeachingMaterial;
use App\Models\Video;
use Illuminate\Http\Request;

class TeachingMaterialController extends Controller
{
    public function index($videoId)
    {
        $video = Video::findOrFail($videoId);
        $teachingMaterials = $video->teachingMaterials()->latest()->get();
        return view('admin.teaching-materials.index', compact('video', 'teachingMaterials'));
    }

    public function create($videoId)
    {
        $video = Video::findOrFail($videoId);
        return view('admin.teaching-materials.form', compact('video'));
    }

    public function edit($videoId, $id)
    {
        $video = Video::findOrFail($videoId);
        $tm = TeachingMaterial::where('video_id', $videoId)->findOrFail($id);
        return view('admin.teaching-materials.form', compact('video', 'tm'));
    }

    public function store(Request $request, $videoId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:link,file',
            'url' => 'exclude_if:type,file|required|url',
            'file' => 'exclude_if:type,link|required|file|max:51200',
        ]);

        $video = Video::findOrFail($videoId);

        $data = [
            'name' => $request->name,
            'type' => $request->type,
            'url' => $request->type === 'link' ? $request->url : null,
            'file' => null,
        ];

        if ($request->type === 'file' && $request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('teaching_materials', 'public');
        }

        $video->teachingMaterials()->create($data);

        return redirect("/admin/videos/{$videoId}/teaching-materials")->with('success', 'Bahan ajar berhasil ditambahkan');
    }

    public function update(Request $request, $videoId, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:link,file',
            'url' => 'exclude_if:type,file|nullable|url',
            'file' => 'exclude_if:type,link|nullable|file|max:51200',
        ]);

        $tm = TeachingMaterial::where('video_id', $videoId)->findOrFail($id);

        $data = [
            'name' => $request->name,
            'type' => $request->type,
            'url' => $request->type === 'link' ? $request->url : null,
        ];

        if ($request->type === 'file' && $request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('teaching_materials', 'public');
        }

        // Clear file when switching to link type
        if ($request->type === 'link') {
            $data['file'] = null;
        }

        $tm->update($data);

        return redirect("/admin/videos/{$videoId}/teaching-materials")->with('success', 'Bahan ajar berhasil diperbarui');
    }

    public function destroy($videoId, $id)
    {
        TeachingMaterial::where('video_id', $videoId)->findOrFail($id)->delete();
        return redirect("/admin/videos/{$videoId}/teaching-materials")->with('success', 'Bahan ajar berhasil dihapus');
    }
}
