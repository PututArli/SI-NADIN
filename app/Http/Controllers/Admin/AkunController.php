<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\User;
use App\Services\AkunService;
use App\Services\Security\SecurityAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function __construct(
        private readonly AkunService $akunService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function index(Request $request): View
    {
        $search = $this->saringan($request, 'search');
        $peran = $this->saringan($request, 'peran');

        return view('admin.akun.index', [
            'daftarAkun' => $this->akunService->paginate($search, $peran),
            'search' => $search,
            'peran' => $peran,
        ]);
    }

    public function create(): View
    {
        return view('admin.akun.form', [
            'akun' => new User(['role' => 'pegawai']),
            'isEdit' => false,
            'pegawaiTanpaAkun' => Pegawai::query()
                ->where('status_aktif', true)
                ->whereDoesntHave('user')
                ->orderBy('nama')
                ->get(['id', 'nama', 'nip', 'email']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pegawai_id' => ['required', 'integer', Rule::exists('pegawai', 'id')->where('status_aktif', true), Rule::unique('users', 'pegawai_id')],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(array_keys(User::PERAN))],
        ], [
            'pegawai_id.required' => 'Pilih pegawai pemilik akun ini.',
            'pegawai_id.unique' => 'Pegawai ini sudah punya akun.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
        ], ['role' => 'peran']);

        $sandi = $this->akunService->sandiSementara();
        $akun = User::query()->create([
            ...$validated,
            'name' => Pegawai::query()->findOrFail($validated['pegawai_id'])->nama,
            'password' => $sandi,
            'wajib_ganti_sandi' => true,
        ]);
        $this->auditService->record('akun_created', $request, ['akun_id' => $akun->id, 'objek' => $akun->email]);

        return $this->tampilkanSandi($akun, $sandi, 'Akun ' . $akun->name . ' dibuat.');
    }

    public function edit(User $akun): View
    {
        return view('admin.akun.form', [
            'akun' => $akun->loadMissing('pegawai'),
            'isEdit' => true,
            'pegawaiTanpaAkun' => collect(),
        ]);
    }

    public function update(Request $request, User $akun): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($akun->id)],
            'role' => ['required', Rule::in(array_keys(User::PERAN))],
            'status_aktif' => ['nullable', 'boolean'],
        ], [
            'email.unique' => 'Email ini sudah dipakai akun lain.',
        ], ['role' => 'peran']);
        $validated['status_aktif'] = $request->boolean('status_aktif');

        // Admin tidak bisa mengunci dirinya sendiri, sehingga selalu ada paling sedikit satu Admin aktif.
        if ($akun->is($request->user()) && (! $validated['status_aktif'] || $validated['role'] !== 'admin')) {
            throw ValidationException::withMessages([
                'role' => 'Peran dan status akun Anda sendiri hanya bisa diubah oleh Admin lain.',
            ]);
        }

        $akun->update($validated);
        if (! $akun->status_aktif) {
            $this->akunService->tutupSesi($akun);
        }
        $this->auditService->record('akun_updated', $request, [
            'akun_id' => $akun->id,
            'role' => $akun->role,
            'status_aktif' => $akun->status_aktif,
            'objek' => $akun->email,
        ]);

        return redirect()
            ->route('admin.akun.index')
            ->with('status', 'Akun ' . $akun->name . ' diperbarui.');
    }

    public function resetSandi(Request $request, User $akun): RedirectResponse
    {
        if ($akun->is($request->user())) {
            return redirect()
                ->route('akun-saya.edit')
                ->with('error', 'Ganti kata sandi Anda sendiri lewat formulir di halaman ini.');
        }

        $sandi = $this->akunService->setelUlangSandi($akun);
        $this->auditService->record('akun_password_reset', $request, ['akun_id' => $akun->id, 'objek' => $akun->email]);

        return $this->tampilkanSandi($akun, $sandi, 'Kata sandi ' . $akun->name . ' diganti dengan yang sementara.');
    }

    public function destroy(Request $request, User $akun): RedirectResponse
    {
        if ($akun->is($request->user())) {
            return redirect()
                ->route('admin.akun.index')
                ->with('error', 'Akun yang sedang Anda pakai tidak bisa dihapus.');
        }
        if (! $this->akunService->delete($akun)) {
            return redirect()
                ->route('admin.akun.index')
                ->with('error', $akun->name . ' pernah membuat surat, jadi akunnya tidak bisa dihapus. Nonaktifkan lewat tombol Ubah.');
        }
        $this->auditService->record('akun_deleted', $request, ['akun_id' => $akun->id, 'objek' => $akun->email]);

        return redirect()
            ->route('admin.akun.index')
            ->with('status', 'Akun ' . $akun->name . ' dihapus.');
    }

    /** Sesi tersimpan di database, jadi kata sandinya dienkripsi selama satu kali tampil. */
    private function tampilkanSandi(User $akun, string $sandi, string $status): RedirectResponse
    {
        return redirect()
            ->route('admin.akun.index')
            ->with('status', $status)
            ->with('sandi_sementara', encrypt(['nama' => $akun->name, 'email' => $akun->email, 'sandi' => $sandi]));
    }
}
