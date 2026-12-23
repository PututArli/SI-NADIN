<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ImporPegawaiService;
use App\Services\Security\SecurityAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ImporPegawaiController extends Controller
{
    public function __construct(
        private readonly ImporPegawaiService $imporService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function create(): View
    {
        return view('admin.pegawai.impor', ['kolom' => ImporPegawaiService::KOLOM]);
    }

    public function contoh(): Response
    {
        return response($this->imporService->contoh(), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="contoh-impor-pegawai.csv"',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'berkas' => ['required', 'file', 'extensions:csv,txt', 'max:1024'],
        ], [
            'berkas.required' => 'Pilih berkas CSV lebih dulu.',
            'berkas.extensions' => 'Berkas harus berjenis CSV. Di Excel, pilih Simpan Sebagai, lalu CSV.',
            'berkas.max' => 'Ukuran berkas maksimal 1 MB.',
        ]);

        $hasil = $this->imporService->impor($request->file('berkas'), $request->user());
        $ringkas = $hasil['ditambah'] . ' pegawai ditambahkan, ' . $hasil['diperbarui'] . ' diperbarui.';
        $this->auditService->record('pegawai_imported', $request, [...$hasil, 'objek' => $ringkas]);

        return redirect()->route('admin.pegawai.index')->with('status', $ringkas);
    }
}
