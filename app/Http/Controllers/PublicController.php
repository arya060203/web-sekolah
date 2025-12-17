<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Import semua model yang dipakai di halaman user
use App\Models\School;
use App\Models\Teacher;
use App\Models\Extracurricular;
use App\Models\News;
use App\Models\About;
use App\Models\VisiMisiTujuan;
use App\Models\Sejarah;
use App\Models\Contact;
use App\Models\Facility;
use App\Models\Achievement;
use App\Models\Academic;
use App\Models\Motto;

class PublicController extends Controller
{
    
    // ✅ Halaman Beranda
    public function beranda()
    {
    return view('public.beranda', [
        'school'     => School::first(),
        'motto'      => Motto::first(),
        'visi'       => VisiMisiTujuan::first(),
        'berita'     => News::latest()->take(3)->get(),
        'fasilitas'  => Facility::take(3)->get(),
        'prestasi'   => Achievement::latest()->take(3)->get(),
        'akademik'   => Academic::latest()->take(3)->get(),
        'teachers'   => Teacher::all(),
        'about'      => About::first(), 
    ]);
}

    // ✅ Halaman Guru
    public function guru()
    {
        $teachers = Teacher::all();
        return view('public.guru', compact('teachers'));
    }

    // ✅ Halaman Ekstrakurikuler
    public function ekstrakurikuler()
    {
        $items = Extracurricular::all();
        return view('public.ekstrakurikuler', compact('items'));
    }

    // ✅ Halaman Visi Misi
    public function visiMisi()
    {
        $data = VisiMisiTujuan::first();
        return view('public.visi_misi', compact('data'));
    }

    // ✅ Halaman Sejarah
    public function sejarah()
    {
        $data = Sejarah::first();
        return view('public.sejarah', compact('data'));
    }

    // ✅ Halaman Motto
    public function motto()
    {
        $data = Motto::first();
        return view('public.motto', compact('data'));
    }

    // ✅ Halaman Kontak
    public function kontak()
    {
        $data = Contact::first();
        return view('public.kontak', compact('data'));
    }

    // ✅ Halaman About (User)
    public function about()
    {
        $data = About::first();
        return view('public.about', compact('data'));
    }
}