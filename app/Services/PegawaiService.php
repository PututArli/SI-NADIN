<?php

namespace App\Services;

use App\Models\Pegawai;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PegawaiService
{
    /** Aturan yang sama untuk formulir pegawai dan impor CSV. Keunikan NIP diperiksa terpisah. */
    public static function aturan(): array
    {
        return [
            'nip' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:150'],
            'pangkat_golongan' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:150'],
            'unit_kerja' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'status_aktif' => ['nullable', 'boolean'],
        ];
    }

    public static function pesan(): array
    {
        return [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar pada pegawai lain.',
            'nama.required' => 'Nama lengkap pegawai wajib diisi.',
            'pangkat_golongan.required' => 'Pangkat atau golongan wajib diisi.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'unit_kerja.required' => 'Unit kerja wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ];
    }

    public function paginate(?string $search = null, ?string $unitKerja = null, int $perPage = 15): LengthAwarePaginator
    {
        return Pegawai::query()
            ->withExists('user')
            ->when($search, function ($query, $term) {
                $like = '%' . trim($term) . '%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('nama', 'like', $like)
                        ->orWhere('nip', 'like', $like)
                        ->orWhere('jabatan', 'like', $like)
                        ->orWhere('unit_kerja', 'like', $like);
                });
            })
            ->when($unitKerja, fn ($query, $unit) => $query->where('unit_kerja', $unit))
            ->orderBy('nama')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function allActive(): Collection
    {
        return Pegawai::query()
            ->where('status_aktif', true)
            ->orderBy('nama')
            ->get();
    }

    public function unitKerjaList(): Collection
    {
        return Pegawai::query()
            ->select('unit_kerja')
            ->whereNotNull('unit_kerja')
            ->where('unit_kerja', '!=', '')
            ->distinct()
            ->orderBy('unit_kerja')
            ->pluck('unit_kerja');
    }

    public function create(array $data): Pegawai
    {
        return Pegawai::query()->create($data);
    }

    /** Nama akun mengikuti nama pegawai, supaya nama di arsip dan di menu tidak berbeda. */
    public function update(Pegawai $pegawai, array $data): Pegawai
    {
        $pegawai->update($data);
        if ($pegawai->wasChanged('nama')) {
            $pegawai->user()->update(['name' => $pegawai->nama]);
        }

        return $pegawai->fresh();
    }

    /** Status aktif akun dibaca dari data pegawai, jadi data yang terhubung dengan akun tidak boleh hilang. */
    public function delete(Pegawai $pegawai): bool
    {
        if ($pegawai->user()->exists()) {
            return false;
        }

        return (bool) $pegawai->delete();
    }
}
