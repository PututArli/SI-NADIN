<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PengaturanInstansiService;
use App\Services\Security\SecurityAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanInstansiController extends Controller
{
    public function __construct(
        private readonly PengaturanInstansiService $instansiService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function edit(): View
    {
        return view('admin.instansi.edit', [
            'instansi' => $this->instansiService->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_instansi' => ['required', 'string', 'max:200'],
            'sub_instansi' => ['nullable', 'string', 'max:200'],
            'alamat' => ['required', 'string', 'max:1000'],
            'kontak' => ['nullable', 'string', 'max:255'],
            'kota_instansi' => ['required', 'string', 'max:100'],
            'ukuran_kertas' => ['required', 'in:A4,F4'],
            'kode_wilayah' => ['required', 'string', 'max:30'],
            'font_dokumen' => ['required', 'in:Arial,Bookman Old Style,Times New Roman'],
            'format_nomor_default' => ['required', 'string', 'max:120', 'regex:/\{\{nomor_urut\}\}/'],
            'nama_penandatangan' => ['required', 'string', 'max:150'],
            'nip_penandatangan' => ['nullable', 'string', 'max:50'],
            'jabatan_penandatangan' => ['required', 'string', 'max:150'],
            'mode_ttd' => ['required', 'in:manual,gambar,elektronik'],
            'wajib_persetujuan_admin' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'mimetypes:image/png,image/jpeg,image/webp', 'dimensions:max_width=2400,max_height=2400', 'max:2048'],
            'hapus_logo' => ['nullable', 'boolean'],
            'gambar_ttd' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'mimetypes:image/png,image/jpeg,image/webp', 'dimensions:max_width=2400,max_height=2400', 'max:2048'],
            'hapus_ttd' => ['nullable', 'boolean'],
        ], [
            'nama_instansi.required' => 'Nama instansi wajib diisi.',
            'alamat.required' => 'Alamat instansi wajib diisi.',
            'kota_instansi.required' => 'Nama kota instansi wajib diisi.',
            'kode_wilayah.required' => 'Kode wilayah wajib diisi.',
            'format_nomor_default.required' => 'Pola penomoran surat wajib diisi.',
            'format_nomor_default.regex' => 'Pola nomor harus memuat {{nomor_urut}}, supaya setiap surat mendapat nomor berbeda.',
            'nama_penandatangan.required' => 'Nama penandatangan wajib diisi.',
            'jabatan_penandatangan.required' => 'Jabatan penandatangan wajib diisi.',
            'logo.image' => 'Logo harus berupa berkas gambar.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
            'logo.dimensions' => 'Lebar dan tinggi logo maksimal 2400 piksel.',
            'gambar_ttd.image' => 'Gambar tanda tangan harus berupa berkas gambar.',
            'gambar_ttd.max' => 'Ukuran gambar tanda tangan maksimal 2 MB.',
            'gambar_ttd.dimensions' => 'Lebar dan tinggi gambar tanda tangan maksimal 2400 piksel.',
        ]);

        $validated['wajib_persetujuan_admin'] = $request->boolean('wajib_persetujuan_admin');
        unset($validated['logo'], $validated['hapus_logo'], $validated['gambar_ttd'], $validated['hapus_ttd']);

        $sebelum = $this->instansiService->get()->toArray();
        $sesudah = $this->instansiService->update(
            $validated,
            $request->file('logo'),
            $request->boolean('hapus_logo'),
            $request->file('gambar_ttd'),
            $request->boolean('hapus_ttd')
        )->toArray();
        unset($sebelum['updated_at'], $sesudah['updated_at']);

        $berubah = array_keys(array_diff_assoc($sesudah, $sebelum));
        if ($berubah !== []) {
            $this->auditService->record('instansi_updated', $request, [
                'kolom' => $berubah,
                'objek' => str_replace('_', ' ', implode(', ', $berubah)),
            ]);
        }

        return redirect()
            ->route('admin.instansi.edit')
            ->with('status', 'Pengaturan disimpan dan berlaku untuk surat yang belum terbit.');
    }
}
