<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    // ✅ ADMIN: List Prestasi
    public function index()
    {
        $data = Achievement::all();
        return view('achievement.index', compact('data'));
    }

    // ✅ ADMIN: Form Tambah
    public function create()
    {
        return view('achievement.create');
    }

    // ✅ ADMIN: Simpan Data
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'foto' => 'nullable|image'
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('prestasi', 'public');
        }

        Achievement::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tingkat' => $request->tingkat,
            'tahun' => $request->tahun,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto
        ]);

        return redirect()->route('achievement.index')->with('success', 'Prestasi berhasil ditambahkan');
    }

    // ✅ ADMIN: Form Edit
    public function edit(Achievement $achievement)
    {
        return view('achievement.edit', compact('achievement'));
    }

    // ✅ ADMIN: Update Data
    public function update(Request $request, Achievement $achievement)
    {
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'foto' => 'nullable|image'
        ]);

        $foto = $achievement->foto;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('prestasi', 'public');
        }

        $achievement->update([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tingkat' => $request->tingkat,
            'tahun' => $request->tahun,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto
        ]);

        return redirect()->route('achievement.index')->with('success', 'Prestasi berhasil diperbarui');
    }

    // ✅ ADMIN: Hapus Data
    public function destroy(Achievement $achievement)
    {
        $achievement->delete();
        return back()->with('success', 'Prestasi berhasil dihapus');
    }

    // ✅ USER: Halaman List Prestasi
    public function publicIndex()
    {
        $achievements = Achievement::latest()->get();
        return view('user.prestasi.index', compact('achievements'));
    }

    // ✅ USER: Halaman Detail Prestasi
    public function publicShow(Achievement $achievement)
    {
        return view('user.prestasi.show', compact('achievement'));
    }
}