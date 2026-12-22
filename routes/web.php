<?php

use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PengaturanInstansiController;
use App\Http\Controllers\Admin\PersetujuanController;
use App\Http\Controllers\Admin\TemplateSuratController;
use App\Http\Controllers\ArsipSuratController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PedomanHukumController;
use App\Http\Controllers\SuratController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login')
);

Route::get('/logout', fn () => redirect()->route('login'));

Route::middleware(['guest', 'no.cache'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'active.account', 'no.cache'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pedoman-hukum', [PedomanHukumController::class, 'index'])->name('pedoman.index');

    Route::get('/surat/katalog', [SuratController::class, 'katalog'])->name('surat.katalog');
    Route::get('/surat/buat/{template}', [SuratController::class, 'create'])->name('surat.create');
    Route::get('/surat/preview-nomor/{template}', [SuratController::class, 'previewNomor'])->name('surat.preview-nomor');
    Route::post('/surat/buat/{template}', [SuratController::class, 'store'])->name('surat.store');

    Route::get('/arsip', [ArsipSuratController::class, 'index'])->name('arsip.index');
    Route::get('/arsip/{riwayat}', [ArsipSuratController::class, 'show'])->name('arsip.show');
    Route::get('/arsip/{riwayat}/print', [ArsipSuratController::class, 'print'])->name('arsip.print');
    Route::get('/arsip/{riwayat}/pdf', [ArsipSuratController::class, 'downloadPdf'])->name('arsip.pdf');
    Route::get('/arsip/{riwayat}/docx', [ArsipSuratController::class, 'downloadDocx'])->name('arsip.docx');
    Route::delete('/arsip/{riwayat}', [ArsipSuratController::class, 'destroy'])->name('arsip.destroy');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/instansi', [PengaturanInstansiController::class, 'edit'])->name('instansi.edit');
        Route::put('/instansi', [PengaturanInstansiController::class, 'update'])->name('instansi.update');

        Route::post('/persetujuan/{riwayat}/setujui', [PersetujuanController::class, 'approve'])->name('persetujuan.approve');
        Route::post('/persetujuan/{riwayat}/tolak', [PersetujuanController::class, 'reject'])->name('persetujuan.reject');

        Route::resource('pegawai', PegawaiController::class)->except(['show']);

        Route::resource('template', TemplateSuratController::class)->except(['show']);
        Route::patch('/template/{template}/toggle', [TemplateSuratController::class, 'toggleStatus'])->name('template.toggle');
    });
});
