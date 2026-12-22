<?php

namespace App\Services;

use App\Models\RiwayatSurat;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ArsipSuratService
{
    public function paginate(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = RiwayatSurat::query()
            ->with(['template', 'user', 'pegawai', 'penyetuju'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when(! empty($filters['status_surat']), function ($q) use ($filters) {
                if ($filters['status_surat'] === RiwayatSurat::STATUS_DISETUJUI) {
                    $q->whereIn('status_surat', [RiwayatSurat::STATUS_DISETUJUI, RiwayatSurat::STATUS_TERBIT]);
                } else {
                    $q->where('status_surat', $filters['status_surat']);
                }
            })
            ->when(! empty($filters['template_id']), fn ($q) => $q->where('template_id', (int) $filters['template_id']))
            ->when(! empty($filters['tanggal_dari']), fn ($q) => $q->whereDate('tanggal_surat', '>=', $filters['tanggal_dari']))
            ->when(! empty($filters['tanggal_sampai']), fn ($q) => $q->whereDate('tanggal_surat', '<=', $filters['tanggal_sampai']))
            ->when(! empty($filters['search']), function ($q) use ($filters) {
                $like = '%' . trim((string) $filters['search']) . '%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('nomor_surat', 'like', $like)
                        ->orWhere('judul_ringkas', 'like', $like)
                        ->orWhereHas('pegawai', fn ($pq) => $pq->where('nama', 'like', $like)->orWhere('nip', 'like', $like))
                        ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', $like));
                });
            });

        return $query
            ->orderByRaw("CASE WHEN status_surat = 'menunggu_persetujuan' THEN 0 ELSE 1 END")
            ->orderByDesc('tanggal_surat')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function canAccess(User $user, RiwayatSurat $riwayat): bool
    {
        return $user->isAdmin() || $riwayat->user_id === $user->id;
    }

    public function delete(RiwayatSurat $riwayat): void
    {
        $riwayat->delete();
    }
}
