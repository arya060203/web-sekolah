<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        $data = Facility::all();
        return view('facility.index', compact('data'));
    }

    public function create()
    {
        return view('facility.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'nullable',
            'foto' => 'nullable|image'
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('fasilitas', 'public');
        }

        Facility::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto
        ]);

        return redirect()->route('facility.index')->with('success', 'Fasilitas berhasil ditambahkan');
    }

    public function edit(Facility $facility)
    {
        return view('facility.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $request->validate([
            'nama' => 'required',
            'deskripsi' => 'nullable',
            'foto' => 'nullable|image'
        ]);

        $foto = $facility->foto;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('fasilitas', 'public');
        }

        $facility->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto
        ]);

        return redirect()->route('facility.index')->with('success', 'Fasilitas berhasil diperbarui');
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();
        return back()->with('success', 'Fasilitas berhasil dihapus');
    }

    /* ✅ METHOD UNTUK HALAMAN PUBLIK */
    public function publicIndex()
    {
        $fasilitas = Facility::all();
        return view('public.fasilitas', compact('fasilitas'));
    }
}