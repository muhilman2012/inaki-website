<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MemberVerificationController;
use App\Http\Controllers\MemberRegistrationController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\PublicContentController;
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE WEBSITE PUBLIK INAKI
// ==========================================

Route::get('/', [PublicContentController::class, 'home'])->name('home');

Route::get('/berita', [PublicContentController::class, 'news'])->name('berita.index');
Route::get('/berita/{slug}', [PublicContentController::class, 'article'])->name('berita.show');
Route::get('/berita/{slug}/foto', [PublicContentController::class, 'cover'])->name('berita.cover');

Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang-kami');

Route::get('/tentang-kami/sk-kepengurusan', function () {
    $path = resource_path('files/sk-pengurus-pusat-inaki-2025-2028.pdf');
    abort_unless(is_file($path), 404);

    $response = response()->file($path, [
        'Content-Type' => 'application/pdf',
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'SAMEORIGIN',
    ]);
    $disposition = request()->boolean('preview') ? 'inline' : 'attachment';
    $response->setContentDisposition($disposition, 'SK-Pengurus-Pusat-INAKI-2025-2028.pdf');

    return $response;
})->name('tentang.sk-kepengurusan');

Route::get('/publikasi', [PublicationController::class, 'index'])->name('publikasi');

// Rute Keamanan Unduh & Pratinjau Dokumen Publikasi Resmi
Route::get('/publikasi/unduh/{slug}', [PublicationController::class, 'download'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('publikasi.unduh');

Route::get('/publikasi/baca/{slug}', [PublicationController::class, 'preview'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('publikasi.baca');

Route::get('/regulasi/dokumen/{slug}', function (string $slug) {
    $files = [
        'peraturan-organisasi-38-2025' => [
            'path' => resource_path('files/peraturan-organisasi-inaki-38-2025.pdf'),
            'name' => 'Peraturan-Organisasi-INAKI-No-38-2025.pdf',
        ],
        'pedoman-kode-etik-1-2026' => [
            'path' => resource_path('files/pedoman-kode-etik-inaki-1-2026.pdf'),
            'name' => 'Pedoman-Kode-Etik-dan-Kode-Perilaku-INAKI-No-1-2026.pdf',
        ],
    ];
    abort_unless(isset($files[$slug]) && is_file($files[$slug]['path']), 404);

    $response = response()->file($files[$slug]['path'], [
        'Content-Type' => 'application/pdf',
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'SAMEORIGIN',
    ]);
    $disposition = request()->boolean('download') ? 'attachment' : 'inline';
    $response->setContentDisposition($disposition, $files[$slug]['name']);

    return $response;
})->where('slug', '[a-z0-9\-]+')->name('regulasi.dokumen');

// Tautan PDF lama tetap melewati pemeriksaan status publikasi.
foreach ([
    'buku-prosiding-layanan-dasar-inaki-2026' => 'prosiding-layanan-dasar-2026',
    'buku-pedoman-darurat-bencana-inaki-2026' => 'pedoman-darurat-bencana-2026',
    'anggaran-dasar-inaki' => 'anggaran-dasar-inaki',
    'anggaran-rumah-tangga-inaki' => 'anggaran-rumah-tangga-inaki',
] as $filename => $slug) {
    Route::redirect("/files/{$filename}.pdf", "/publikasi/unduh/{$slug}");
}

// Rute Layanan Keanggotaan Publik & Pendaftaran Online
Route::get('/keanggotaan', [PublicContentController::class, 'membership'])->name('keanggotaan');

Route::get('/keanggotaan/daftar', [MemberRegistrationController::class, 'create'])->name('keanggotaan.daftar');
Route::post('/keanggotaan/daftar', [MemberRegistrationController::class, 'store'])->name('keanggotaan.daftar.submit');
Route::get('/keanggotaan/daftar/sukses/{code}', [MemberRegistrationController::class, 'sukses'])->name('keanggotaan.sukses');
Route::get('/keanggotaan/status', [MemberRegistrationController::class, 'cekStatus'])->name('keanggotaan.status');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::get('/audio-stream/mars-inaki', function () {
    return response()->file(public_path('audio/mars-inaki.mp3'), [
        'Content-Type' => 'audio/mpeg',
        'Accept-Ranges' => 'bytes',
    ]);
})->name('audio.mars');

// Pintasan & Pengalihan Publik
Route::redirect('/peraturan', '/publikasi?category=regulasi#direktori-regulasi');
Route::redirect('/keanggotaan/perpanjang', '/keanggotaan/status')->name('keanggotaan.perpanjang');

// Rute Akses Login Repositori Anggota (Fitur dalam Pengembangan)
Route::get('/repository/login', function () {
    return view('publikasi.repository-login');
})->name('repository.login');

Route::get('/login', function () {
    return redirect()->route('repository.login');
})->name('login');

// ==========================================
// RUTE PORTAL ADMINISTRATOR INAKI
// ==========================================

Route::prefix('admin')->group(function () {
    // Rute Tamu Admin (Belum Login)
    Route::middleware('admin.guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
        Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:20,1')->name('admin.login.submit');
    });

    // Rute Terproteksi Administrator
    Route::middleware('admin.auth')->group(function () {
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/publikasi', [ContentController::class, 'index'])->defaults('type', 'publikasi')->name('admin.publikasi');

        Route::prefix('konten/{type}')->where(['type' => 'berita|publikasi|informasi|faq'])->name('admin.content.')->group(function () {
            Route::get('/', [ContentController::class, 'index'])->name('index');
            Route::get('/tambah', [ContentController::class, 'create'])->name('create');
            Route::post('/', [ContentController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ContentController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{id}', [ContentController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('/{id}', [ContentController::class, 'destroy'])->whereNumber('id')->name('destroy');
            Route::get('/{id}/berkas', [ContentController::class, 'file'])->whereNumber('id')->name('file');
        });
        Route::get('/regulasi', [AdminDashboardController::class, 'regulasi'])->name('admin.regulasi');
        Route::get('/pengaturan', [AdminDashboardController::class, 'pengaturan'])->name('admin.pengaturan');

        // Manajemen & Verifikasi Keanggotaan
        Route::get('/anggota', [MemberVerificationController::class, 'index'])->name('admin.anggota');
        Route::get('/anggota/{member}', [MemberVerificationController::class, 'show'])
            ->whereUuid('member')->name('admin.anggota.detail');
        Route::get('/anggota/{member}/dokumen/{kind}', [MemberVerificationController::class, 'document'])
            ->whereUuid('member')->where('kind', 'sk|tf|foto')->name('admin.anggota.dokumen');
        Route::post('/anggota/{member}/verifikasi', [MemberVerificationController::class, 'verify'])
            ->whereUuid('member')->name('admin.anggota.verifikasi');
        Route::post('/anggota/{member}/tolak', [MemberVerificationController::class, 'reject'])
            ->whereUuid('member')->name('admin.anggota.tolak');
        Route::post('/anggota/{member}/kembalikan', [MemberVerificationController::class, 'revert'])
            ->whereUuid('member')->name('admin.anggota.kembalikan');

        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    });
});
