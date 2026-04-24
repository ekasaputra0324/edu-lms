<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsEvent;
use Illuminate\Http\Request;

class NewsEventController extends Controller
{
    public function index()
    {
        $newsEvents = NewsEvent::latest()->paginate(15);
        return view('admin.news-events.index', compact('newsEvents'));
    }

    public function create()
    {
        return view('admin.news-events.form');
    }

    public function edit($id)
    {
        $newsEvent = NewsEvent::findOrFail($id);
        return view('admin.news-events.form', compact('newsEvent'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category' => 'required|in:news,event',
            'event_date' => 'nullable|date',
            'link_name' => 'nullable|string|max:255',
            'link' => 'nullable|url|max:500',
            'file_name' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $data = $request->only(['title', 'description', 'category', 'event_date', 'link_name', 'link', 'file_name']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('news-events', 'public');
        }

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('news-events-files', 'public');
        }

        NewsEvent::create($data);

        return redirect('/admin/news-events')->with('success', 'Berita/Event berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category' => 'required|in:news,event',
            'event_date' => 'nullable|date',
            'link_name' => 'nullable|string|max:255',
            'link' => 'nullable|url|max:500',
            'file_name' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $newsEvent = NewsEvent::findOrFail($id);
        $data = $request->only(['title', 'description', 'category', 'event_date']);
        $data['link_name'] = $request->filled('link_name') ? $request->input('link_name') : null;
        $data['link'] = $request->filled('link') ? $request->input('link') : null;
        $data['file_name'] = $request->filled('file_name') ? $request->input('file_name') : null;
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('news-events', 'public');
        }

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('news-events-files', 'public');
        }

        $newsEvent->update($data);

        return redirect('/admin/news-events')->with('success', 'Berita/Event berhasil diperbarui');
    }

    public function destroy($id)
    {
        NewsEvent::findOrFail($id)->delete();
        return redirect('/admin/news-events')->with('success', 'Berita/Event berhasil dihapus');
    }
}
