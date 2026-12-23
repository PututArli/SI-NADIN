<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Services\PegawaiService;
use App\Services\Security\SecurityAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    public function __construct(
        private readonly PegawaiService $pegawaiService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function index(Request $request): View
    {
        $search = $this->saringan($request, 'search');
        $unitKerja = $this->saringan($request, 'unit_kerja');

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
        $pegawai = $this->pegawaiService->create($validated);
        $this->auditService->record('pegawai_created', $request, ['pegawai_id' => $pegawai->id, 'objek' => $pegawai->nama]);

        return redirect()
            ->route('admin.pegawai.index')
            ->with('status', 'Data ' . $pegawai->nama . ' ditambahkan.');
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

        if (! $validated['status_aktif'] && $pegawai->id === $request->user()->pegawai_id) {
            throw ValidationException::withMessages([
                'status_aktif' => 'Data pegawai ini terhubung dengan akun Anda. Jika dinonaktifkan, Anda langsung keluar dan tidak bisa masuk lagi.',
            ]);
        }

        $this->pegawaiService->update($pegawai, $validated);
        $this->auditService->record('pegawai_updated', $request, [
            'pegawai_id' => $pegawai->id,
            'status_aktif' => $validated['status_aktif'],
            'objek' => $validated['nama'],
        ]);

        return redirect()
            ->route('admin.pegawai.index')
            ->with('status', 'Data ' . $validated['nama'] . ' diperbarui.');
    }

    public function destroy(Request $request, Pegawai $pegawai): RedirectResponse
    {
        if (! $this->pegawaiService->delete($pegawai)) {
            return redirect()
                ->route('admin.pegawai.index')
                ->with('error', $pegawai->nama . ' memiliki akun masuk, jadi datanya tidak bisa dihapus. Nonaktifkan lewat tombol Ubah agar akunnya tidak bisa dipakai lagi.');
        }

        $this->auditService->record('pegawai_deleted', $request, ['pegawai_id' => $pegawai->id, 'objek' => $pegawai->nama]);

        return redirect()
            ->route('admin.pegawai.index')
            ->with('status', 'Data ' . $pegawai->nama . ' dihapus.');
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
    {
        $aturan = PegawaiService::aturan();
        $aturan['nip'][] = Rule::unique('pegawai', 'nip')->ignore($ignoreId);
        $validated = $request->validate($aturan, PegawaiService::pesan());

        $validated['status_aktif'] = $request->boolean('status_aktif');

        return $validated;
    }
}
