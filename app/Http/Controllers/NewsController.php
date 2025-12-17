<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
    /**
     * ✅ ADMIN — Tampilkan semua berita
     */
    public function index()
    {
        $news = News::latest('date')->latest('created_at')->get();
        return view('news.index', compact('news'));
    }

    /**
     * ✅ ADMIN — Form tambah berita
     */
    public function create()
    {
        return view('news.create');
    }

    /**
     * ✅ ADMIN — Simpan berita baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:150',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'date'    => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        $validated['author'] = Auth::user()->name ?? 'Administrator';

        News::create($validated);

        return redirect()->route('news.index')->with('success', 'Berita Berhasil ditambah');
    }

    /**
     * ✅ ADMIN — Detail berita
     */
    public function show(News $news)
    {
        return view('news.show', compact('news'));
    }

    /**
     * ✅ ADMIN — Form edit berita
     */
    public function edit(News $news)
    {
        return view('news.edit', compact('news'));
    }

    /**
     * ✅ ADMIN — Update berita
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:150',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'date'    => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($validated);

        return redirect()->route('news.index')->with('success', 'Berita Berhasil diubah');
    }

    /**
     * ✅ ADMIN — Hapus berita
     */
    public function destroy(News $news)
    {
        $news->delete();

        return redirect()->route('news.index')->with('success', 'Berita Berhasil dihapus');
    }

    /**
     * ✅ USER — Daftar berita
     */
    public function publicIndex()
    {
        $news = News::latest('date')->paginate(6);
        return view('user.berita.index', compact('news'));
    }

    /**
     * ✅ USER — Detail berita
     */
    public function publicShow(News $news)
    {
        return view('user.berita.show', compact('news'));
    }
}