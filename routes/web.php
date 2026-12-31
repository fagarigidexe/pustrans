<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BeritaController;
use App\Http\Middleware\CheckAuth;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\WebinarController;

Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel');

Route::get('/artikel/{id}', [ArtikelController::class, 'show'])->name('artikel.show');
/**
 * =====================================================================
 * PUBLIC ROUTES - Home
 * =====================================================================
 */
Route::get('/', [HomeController::class, 'index'])->name('home');

/**
 * =====================================================================
 * AUTH ROUTES - Login & Logout
 * =====================================================================

 */
Route::get('/login', function () {
    if (session('is_login')) {
        return redirect()->route('dashboard');
    }
    return view('admin.login');
})->name('login');

Route::post('/login', [AuthController::class, 'loginProses'])->name('login.proses');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// GET
Route::get('/logout', function () {
    if (!session('is_login')) {
        return redirect('/login');
    }


    return view('admin.logout-confirm');
})->name('logout.get');

/**
 * =====================================================================
 * PROTECTED ROUTES - User Dashboard
 * =====================================================================

 */


Route::middleware(CheckAuth::class)->group(function () {
    Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
});

/**
 * =====================================================================
 * ADMIN ROUTES - Data Management
 * =====================================================================
 * Routes untuk mengelola data admin (Berita, User, dll)

 */
Route::middleware(CheckAuth::class)->prefix('admin')->name('admin.')->group(function () {
    // Berita Management Routes
    Route::prefix('berita')->name('berita.')->group(function () {
        Route::get('/', [BeritaController::class, 'index'])->name('index');
        Route::get('create', [BeritaController::class, 'create'])->name('create');
        Route::post('store', [BeritaController::class, 'store'])->name('store');
        Route::get('edit/{id}', [BeritaController::class, 'edit'])->name('edit');
        Route::post('update/{id}', [BeritaController::class, 'update'])->name('update');
        Route::get('hapus/{id}', [BeritaController::class, 'destroy'])->name('hapus');
    });

    // Artikel Management Routes
    Route::prefix('artikel')->name('artikel.')->group(function () {
        Route::get('/', [ArtikelController::class, 'adminIndex'])->name('index');
        Route::get('create', [ArtikelController::class, 'adminCreate'])->name('create');
        Route::post('store', [ArtikelController::class, 'adminStore'])->name('store');
        Route::get('edit/{id}', [ArtikelController::class, 'adminEdit'])->name('edit');
        Route::post('update/{id}', [ArtikelController::class, 'adminUpdate'])->name('update');
        Route::get('hapus/{id}', [ArtikelController::class, 'adminDestroy'])->name('hapus');
    });

    // Agenda Management Routes
    Route::prefix('agenda')->name('agenda.')->group(function () {
        Route::get('/', [AgendaController::class, 'index'])->name('index');
        Route::get('create', [AgendaController::class, 'create'])->name('create');
        Route::post('store', [AgendaController::class, 'store'])->name('store');
        Route::get('edit/{id}', [AgendaController::class, 'edit'])->name('edit');
        Route::post('update/{id}', [AgendaController::class, 'update'])->name('update');
        Route::get('hapus/{id}', [AgendaController::class, 'destroy'])->name('hapus');
    });

    // Webinar Management Routes
    Route::prefix('webinar')->name('webinar.')->group(function () {
        Route::get('/', [WebinarController::class, 'index'])->name('index');
        Route::get('create', [WebinarController::class, 'create'])->name('create');
        Route::post('store', [WebinarController::class, 'store'])->name('store');
        Route::get('edit/{id}', [WebinarController::class, 'edit'])->name('edit');
        Route::post('update/{id}', [WebinarController::class, 'update'])->name('update');
        Route::get('hapus/{id}', [WebinarController::class, 'destroy'])->name('hapus');
    });
});

/**
 * =====================================================================
 * PUBLIC ROUTES - Profil Section
 * =====================================================================
 * Routes untuk halaman profil dan struktur organisasi
 */
Route::prefix('profil')->name('profil.')->group(function () {
    Route::view('/tentang-pustrans', 'pages.profil.tentangpustrans')->name('tentang');
    Route::view('/struktur-organisasi', 'pages.profil.strukturorganisasi')->name('struktur');
    Route::view('/visi-misi', 'pages.profil.visimisi')->name('visi');
    Route::view('/bidang-keahlian', 'pages.profil.bidangkeahlian')->name('bidang');
    Route::view('/mitra', 'pages.profil.mitra')->name('mitra');

    Route::prefix('sdm')->name('sdm.')->group(function () {
        Route::view('/pimpinan-staff', 'pages.profil.sdm.pimpinanstaff')->name('pimpinan');
        Route::view('/tim-ahli', 'pages.profil.sdm.peneliti')->name('tim');
    });
});

/**
 * =====================================================================
 * PUBLIC ROUTES - Kegiatan Section
 * =====================================================================
 * Routes untuk halaman kegiatan (Penelitian, Survei, Seminar, dll)
 */
Route::prefix('kegiatan')->name('kegiatan.')->group(function () {
    Route::view('/penelitian', 'pages.kegiatan.penelitian')->name('penelitian');
    Route::view('/survei', 'pages.kegiatan.survei')->name('survei');
    Route::view('/seminar', 'pages.kegiatan.seminar')->name('seminar');
    Route::view('/narasumber', 'pages.kegiatan.narasumber')->name('narasumber');
});

/**
 * =====================================================================
 * PUBLIC ROUTES - Pelatihan Section
 * =====================================================================
 * Routes untuk halaman pelatihan dan program-programnya
 */
Route::prefix('pelatihan')->name('pelatihan.')->group(function () {
    Route::view('/jadwal', 'pages.pelatihan.jadwalpelatihan')->name('jadwal');

    Route::prefix('program')->name('program.')->group(function () {
        Route::view('/pp-1', 'pages.pelatihan.program_pelatihan.pp1')->name('pp1');
        Route::view('/pp-2', 'pages.pelatihan.program_pelatihan.pp2')->name('pp2');
        Route::view('/pp-3', 'pages.pelatihan.program_pelatihan.pp3')->name('pp3');
    });
});

/**
 * =====================================================================
 * PUBLIC ROUTES - Publikasi Section
 * =====================================================================
 * Routes untuk halaman publikasi (Jurnal, Conference, Buku Karya, dll)
 */
Route::prefix('publikasi')->name('publikasi.')->group(function () {
    Route::view('/jurnal', 'pages.publikasi.jurnal')->name('jurnal');
    Route::view('/conference', 'pages.publikasi.conferensi')->name('conference');
    Route::view('/buku-karya', 'pages.publikasi.bukukarya')->name('buku');
    Route::view('/artikel-populer', 'pages.publikasi.artikel')->name('artikel');
});

/**
 * =====================================================================
 * PUBLIC ROUTES - Arsip
 * =====================================================================
 * Routes untuk halaman arsip
 */
Route::view('/arsip', 'pages.arsip')->name('arsip');
