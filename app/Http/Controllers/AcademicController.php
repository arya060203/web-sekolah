<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    public function index()
    {
        $data = Academic::all();
        return view('academic.index', compact('data'));
    }

    public function create()
    {
        return view('academic.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'file' => 'nullable|mimes:pdf'
        ]);

        $file = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file')->store('akademik', 'public');
        }

        Academic::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tahun_ajaran' => $request->tahun_ajaran,
            'file' => $file
        ]);

        return redirect()->route('academic.index')->with('success', 'Data akademik berhasil ditambahkan');
    }

    public function edit(Academic $academic)
    {
        return view('academic.edit', compact('academic'));
    }

    public function update(Request $request, Academic $academic)
    {
        $request->validate([
            'judul' => 'required',
            'file' => 'nullable|mimes:pdf'
        ]);

        $file = $academic->file;

        if ($request->hasFile('file')) {
            $file = $request->file('file')->store('akademik', 'public');
        }

        $academic->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tahun_ajaran' => $request->tahun_ajaran,
            'file' => $file
        ]);

        return redirect()->route('academic.index')->with('success', 'Data akademik berhasil diperbarui');
    }

    public function destroy(Academic $academic)
    {
        $academic->delete();
        return back()->with('success', 'Data akademik berhasil dihapus');
    }

    /* ✅ METHOD UNTUK HALAMAN PUBLIK */
    public function publicIndex()
    {
        $akademik = Academic::all();
        return view('public.akademik', compact('akademik'));
    }
}