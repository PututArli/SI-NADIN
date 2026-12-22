<?php

namespace App\Services;

use App\Models\Pegawai;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PegawaiService
{
    public function paginate(?string $search = null, ?string $unitKerja = null, int $perPage = 15): LengthAwarePaginator
    {
        return Pegawai::query()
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

    public function update(Pegawai $pegawai, array $data): Pegawai
    {
        $pegawai->update($data);

        return $pegawai->fresh();
    }

    public function delete(Pegawai $pegawai): void
    {
        $pegawai->delete();
    }
}
