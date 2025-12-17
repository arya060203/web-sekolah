<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ExtracurricularController extends Controller
{
    /**
     * ADMIN: List semua ekskul
     */
    public function index()
    {
        $extracurriculars = Extracurricular::with('teacher')->get();
        return view('extracurriculars.index', compact('extracurriculars'));
    }

    /**
     * ADMIN: Form tambah ekskul
     */
    public function create()
    {
        $teachers = Teacher::orderBy('name')->get();
        return view('extracurriculars.create', compact('teachers'));
    }

    /**
     * ADMIN: Simpan ekskul baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:300',
            'description' => 'nullable|string',
            'schedule' => 'nullable|string|max:100',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        Extracurricular::create($validated);

        return redirect()->route('extracurriculars.index')
                         ->with('success', 'Kegiatan ekstrakurikuler berhasil ditambah');
    }

    /**
     * ADMIN: Form edit ekskul
     */
    public function edit(Extracurricular $extracurricular)
    {
        $teachers = Teacher::orderBy('name')->get();
        return view('extracurriculars.edit', compact('extracurricular', 'teachers'));
    }

    /**
     * ADMIN: Update ekskul
     */
    public function update(Request $request, Extracurricular $extracurricular)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:300',
            'description' => 'nullable|string',
            'schedule' => 'nullable|string|max:100',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $extracurricular->update($validated);

        return redirect()->route('extracurriculars.index')
                         ->with('success', 'Kegiatan ekstrakurikuler berhasil diubah');
    }

    /**
     * ADMIN: Hapus ekskul
     */
    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();

        return redirect()->route('extracurriculars.index')
                         ->with('success', 'Kegiatan ekstrakurikuler berhasil dihapus');
    }

    /**
     * ✅ USER: Halaman daftar ekskul
     */
    public function publicIndex()
    {
        $ekskul = Extracurricular::with('teacher')->get();
        return view('user.ekskul.index', compact('ekskul'));
    }

    /**
     * ✅ USER: Halaman detail ekskul
     */
    public function publicShow(Extracurricular $ekskul)
    {
        return view('user.ekskul.show', compact('ekskul'));
    }
}