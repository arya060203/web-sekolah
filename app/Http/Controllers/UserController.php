<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Berita;
use App\Models\Prestasi;
use App\Models\Teacher;

class UserController extends Controller
{
    public function beranda()
    {
        return view('user.beranda', [
            'school'   => School::first(),          // Data sekolah dari admin
            'berita'   => Berita::latest()->get(),  // Semua berita
            'prestasi' => Prestasi::latest()->get(),// Semua prestasi
            'teachers' => Teacher::all(),           // Semua guru
        ]);
    }
}