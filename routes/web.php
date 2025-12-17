<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\VisiMisiTujuanController;
use App\Http\Controllers\SejarahController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\MottoController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ExtracurricularController;

/*
|--------------------------------------------------------------------------
| ✅ HALAMAN USER (PUBLIC)
|--------------------------------------------------------------------------
*/

// ✅ Beranda
Route::get('/', [PublicController::class, 'beranda'])->name('public.beranda');

// ✅ Halaman Guru
Route::get('/guru', [PublicController::class, 'guru'])->name('public.guru');

// ✅ Halaman Ekstrakurikuler
Route::get('/ekskul', [ExtracurricularController::class, 'publicIndex'])
    ->name('public.ekskul');

Route::get('/ekskul/{ekskul}', [ExtracurricularController::class, 'publicShow'])
    ->name('public.ekskul.show');

    Route::get('/ekstrakurikuler', function () {
        return redirect()->route('public.ekskul');
    });

// ✅ Halaman Visi Misi
Route::get('/visi-misi', [PublicController::class, 'visiMisi'])->name('public.visi_misi');

// ✅ Halaman Sejarah
Route::get('/sejarah', [PublicController::class, 'sejarah'])->name('public.sejarah');

// ✅ Halaman Motto
Route::get('/motto', [PublicController::class, 'motto'])->name('public.motto');

// ✅ Halaman Berita
Route::get('/berita', [NewsController::class, 'publicIndex'])->name('public.berita');

// ✅ Halaman Fasilitas
Route::get('/fasilitas', [FacilityController::class, 'publicIndex'])->name('public.fasilitas');


// ✅ Halaman Prestasi User (List)
Route::get('/prestasi', [AchievementController::class, 'publicIndex'])
    ->name('public.prestasi');

// ✅ Halaman Detail Prestasi User (Show)
Route::get('/prestasi/{achievement}', [AchievementController::class, 'publicShow'])
    ->name('public.prestasi.show');


// ✅ Halaman Akademik
Route::get('/akademik', [AcademicController::class, 'publicIndex'])->name('public.akademik');

// ✅ Halaman Kontak
Route::get('/kontak', [PublicController::class, 'kontak'])->name('public.kontak');

// ✅ Halaman About (User)
Route::get('/about', [PublicController::class, 'about'])->name('public.about');

// ✅ Halaman Berita (List)
Route::get('/berita', [NewsController::class, 'publicIndex'])->name('public.berita');

// ✅ Halaman Detail Berita (Show)
Route::get('/berita/{news}', [NewsController::class, 'publicShow'])->name('public.berita.show');


/*
|--------------------------------------------------------------------------
| ✅ AUTH (LOGIN / REGISTER)
|--------------------------------------------------------------------------
*/

Auth::routes();

// ✅ Dashboard Admin
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');


/*
|--------------------------------------------------------------------------
| ✅ HALAMAN ADMIN (BACKEND)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware('auth')->group(function () {

    // ✅ About Admin
    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::put('/about/update', [AboutController::class, 'update'])->name('about.update');

    // ✅ Data Sekolah
    Route::get('/school', [SchoolController::class, 'edit'])->name('school.edit');
    Route::post('/school', [SchoolController::class, 'update'])->name('school.update');

    // ✅ Guru
    Route::resource('teachers', TeacherController::class);

    // ✅ Ekstrakurikuler
    Route::resource('extracurriculars', ExtracurricularController::class);

    // ✅ Berita
    Route::resource('news', NewsController::class);

    // ✅ Visi Misi Tujuan
    Route::get('/visi-misi-tujuan', [VisiMisiTujuanController::class, 'index'])->name('visi_misi_tujuan.index');
    Route::get('/visi-misi-tujuan/edit', [VisiMisiTujuanController::class, 'edit'])->name('visi_misi_tujuan.edit');
    Route::put('/visi-misi-tujuan/update', [VisiMisiTujuanController::class, 'update'])->name('visi_misi_tujuan.update');

    // ✅ Sejarah
    Route::get('/sejarah', [SejarahController::class, 'index'])->name('sejarah.index');
    Route::put('/sejarah/update', [SejarahController::class, 'update'])->name('sejarah.update');

    // ✅ Kontak
    Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
    Route::put('/contact/update', [ContactController::class, 'update'])->name('contact.update');

    // ✅ Fasilitas
    Route::resource('facility', FacilityController::class);

    // ✅ Prestasi
    Route::resource('achievement', AchievementController::class);

    // ✅ Akademik
    Route::resource('academic', AcademicController::class);

    // ✅ Motto
    Route::get('/motto', [MottoController::class, 'index'])->name('motto.index');
    Route::put('/motto/update', [MottoController::class, 'update'])->name('motto.update');

    
});