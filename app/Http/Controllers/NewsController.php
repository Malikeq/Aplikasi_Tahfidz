<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function landing()
    {
        $news = News::orderBy('published_at', 'desc')->orderBy('created_at', 'desc')->get();
        return view('landing', compact('news'));
    }

    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->get();
        return view('admin.news', compact('news'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
        }

        $news = News::create([
            'title' => $validated['title'],
            'body' => $validated['body'] ?? null,
            'image_path' => $path,
            'published_at' => $validated['published_at'] ?? now(),
        ]);

        return redirect()->back()->with('success', 'Berita berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        if ($news->image_path) {
            Storage::disk('public')->delete($news->image_path);
        }
        $news->delete();
        return response()->json(['success' => true]);
    }

    public function getNewsImage($filename)
    {
        $path = storage_path('app/public/news/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    }
}




