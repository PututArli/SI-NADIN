<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\ImporPegawaiController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PengaturanInstansiController;
use App\Http\Controllers\Admin\PersetujuanController;
use App\Http\Controllers\Admin\SuratTerhapusController;
use App\Http\Controllers\Admin\TemplateSuratController;
use App\Http\Controllers\AkunSayaController;
use App\Http\Controllers\ArsipSuratController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PedomanHukumController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\VerifikasiSuratController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login')
);

Route::get('/logout', fn () => redirect()->route('login'));

Route::get('/verifikasi', VerifikasiSuratController::class)->middleware('throttle:30,1')->name('verifikasi');

Route::middleware(['guest', 'no.cache'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'active.account', 'ganti.sandi', 'no.cache'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pedoman-hukum', [PedomanHukumController::class, 'index'])->name('pedoman.index');

    Route::get('/akun-saya', [AkunSayaController::class, 'edit'])->name('akun-saya.edit');
    Route::put('/akun-saya/kata-sandi', [AkunSayaController::class, 'updateSandi'])->middleware('throttle:10,1')->name('akun-saya.sandi');
    Route::post('/akun-saya/keluarkan-perangkat-lain', [AkunSayaController::class, 'tutupSesiLain'])->name('akun-saya.tutup-sesi');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('/notifikasi/jumlah', [NotifikasiController::class, 'jumlah'])->name('notifikasi.jumlah');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::get('/notifikasi/{notifikasi}', [NotifikasiController::class, 'buka'])->whereUuid('notifikasi')->name('notifikasi.buka');

    Route::get('/surat/katalog', [SuratController::class, 'katalog'])->name('surat.katalog');
    Route::get('/surat/buat/{template}', [SuratController::class, 'create'])->name('surat.create');
    Route::get('/surat/preview-nomor/{template}', [SuratController::class, 'previewNomor'])->name('surat.preview-nomor');
    Route::post('/surat/buat/{template}', [SuratController::class, 'store'])->name('surat.store');
    Route::get('/surat/ubah/{riwayat}', [SuratController::class, 'edit'])->name('surat.edit');
    Route::put('/surat/ubah/{riwayat}', [SuratController::class, 'update'])->name('surat.update');

    Route::get('/arsip', [ArsipSuratController::class, 'index'])->name('arsip.index');
    Route::get('/arsip/unduh-csv', [ArsipSuratController::class, 'ekspor'])->name('arsip.ekspor');
    Route::get('/arsip/{riwayat}', [ArsipSuratController::class, 'show'])->whereNumber('riwayat')->name('arsip.show');
    Route::get('/arsip/{riwayat}/print', [ArsipSuratController::class, 'print'])->name('arsip.print');
    Route::get('/arsip/{riwayat}/pdf', [ArsipSuratController::class, 'downloadPdf'])->name('arsip.pdf');
    Route::get('/arsip/{riwayat}/docx', [ArsipSuratController::class, 'downloadDocx'])->name('arsip.docx');
    Route::delete('/arsip/{riwayat}', [ArsipSuratController::class, 'destroy'])->name('arsip.destroy');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/instansi', [PengaturanInstansiController::class, 'edit'])->name('instansi.edit');
        Route::put('/instansi', [PengaturanInstansiController::class, 'update'])->name('instansi.update');

        Route::post('/persetujuan/{riwayat}/setujui', [PersetujuanController::class, 'approve'])->name('persetujuan.approve');
        Route::post('/persetujuan/{riwayat}/tolak', [PersetujuanController::class, 'reject'])->name('persetujuan.reject');

        Route::get('/pegawai/impor', [ImporPegawaiController::class, 'create'])->name('pegawai.impor');
        Route::post('/pegawai/impor', [ImporPegawaiController::class, 'store'])->name('pegawai.impor.proses');
        Route::get('/pegawai/impor/contoh', [ImporPegawaiController::class, 'contoh'])->name('pegawai.impor.contoh');
        Route::resource('pegawai', PegawaiController::class)->except(['show']);

        Route::resource('akun', AkunController::class)->except(['show'])->parameters(['akun' => 'akun']);
        Route::post('/akun/{akun}/kata-sandi-sementara', [AkunController::class, 'resetSandi'])->name('akun.reset-sandi');

        Route::resource('template', TemplateSuratController::class)->except(['show']);
        Route::patch('/template/{template}/toggle', [TemplateSuratController::class, 'toggleStatus'])->name('template.toggle');

        Route::get('/surat-terhapus', [SuratTerhapusController::class, 'index'])->name('terhapus.index');
        Route::post('/surat-terhapus/{surat}/pulihkan', [SuratTerhapusController::class, 'pulihkan'])->whereNumber('surat')->name('terhapus.pulihkan');
        Route::delete('/surat-terhapus/{surat}', [SuratTerhapusController::class, 'destroy'])->whereNumber('surat')->name('terhapus.destroy');

        Route::get('/log-aktivitas', LogAktivitasController::class)->name('log.index');
    });
});
