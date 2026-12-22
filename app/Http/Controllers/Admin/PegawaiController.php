<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Services\PegawaiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    public function __construct(
        private readonly PegawaiService $pegawaiService
    ) {
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $unitKerja = $request->string('unit_kerja')->toString();

        return view('admin.pegawai.index', [
            'pegawaiList' => $this->pegawaiService->paginate($search, $unitKerja),
            'unitKerjaList' => $this->pegawaiService->unitKerjaList(),
            'search' => $search,
            'unitKerja' => $unitKerja,
        ]);
    }

    public function create(): View
    {
        return view('admin.pegawai.form', [
            'pegawai' => new Pegawai(['status_aktif' => true]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $this->pegawaiService->create($validated);

        return redirect()
            ->route('admin.pegawai.index')
            ->with('status', 'Data pegawai baru berhasil ditambahkan.');
    }

    public function edit(Pegawai $pegawai): View
    {
        return view('admin.pegawai.form', [
            'pegawai' => $pegawai,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Pegawai $pegawai): RedirectResponse
    {
        $validated = $this->validatePayload($request, $pegawai->id);
        $this->pegawaiService->update($pegawai, $validated);

        return redirect()
            ->route('admin.pegawai.index')
            ->with('status', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        $this->pegawaiService->delete($pegawai);

        return redirect()
            ->route('admin.pegawai.index')
            ->with('status', 'Data pegawai berhasil dihapus.');
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:50', Rule::unique('pegawai', 'nip')->ignore($ignoreId)],
            'nama' => ['required', 'string', 'max:150'],
            'pangkat_golongan' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:150'],
            'unit_kerja' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar pada pegawai lain.',
            'nama.required' => 'Nama lengkap pegawai wajib diisi.',
            'pangkat_golongan.required' => 'Pangkat atau golongan wajib diisi.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'unit_kerja.required' => 'Unit kerja wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $validated['status_aktif'] = $request->boolean('status_aktif');

        return $validated;
    }
}
