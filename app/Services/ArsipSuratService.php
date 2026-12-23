<?php

namespace App\Services;

use App\Models\RiwayatSurat;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ArsipSuratService
{
    public function query(User $user, array $filters = []): Builder
    {
        return RiwayatSurat::query()
            ->with(['template', 'user', 'pegawai', 'penyetuju'])
            ->terlihatOleh($user)
            ->when(! empty($filters['status_surat']), function ($q) use ($filters) {
                if ($filters['status_surat'] === RiwayatSurat::STATUS_DISETUJUI) {
                    $q->whereIn('status_surat', RiwayatSurat::STATUS_SUDAH_TERBIT);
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
            })
            ->orderByRaw("CASE status_surat WHEN 'menunggu_persetujuan' THEN 0 WHEN 'draf' THEN 1 ELSE 2 END")
            ->orderByDesc('tanggal_surat')
            ->orderByDesc('id');
    }

    public function paginate(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->query($user, $filters)->paginate($perPage)->withQueryString();
    }

    public function canAccess(User $user, RiwayatSurat $riwayat): bool
    {
        return $riwayat->user_id === $user->id || ($user->isAdmin() && ! $riwayat->isDraft());
    }

    /** Draf langsung hilang. Surat lain masuk ke Surat Terhapus dan masih bisa dipulihkan Admin. */
    public function delete(RiwayatSurat $riwayat, User $user): void
    {
        if ($riwayat->isDraft()) {
            $riwayat->forceDelete();

            return;
        }

        $riwayat->update(['dihapus_oleh' => $user->id]);
        $riwayat->delete();
    }

    public function terhapus(string $search = '', int $perPage = 15): LengthAwarePaginator
    {
        return RiwayatSurat::onlyTrashed()
            ->with(['template', 'user', 'penghapus'])
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . $search . '%';
                $q->where(fn ($sub) => $sub->where('nomor_surat', 'like', $like)->orWhere('judul_ringkas', 'like', $like));
            })
            ->orderByDesc('deleted_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function pulihkan(RiwayatSurat $riwayat): void
    {
        $riwayat->restore();
        $riwayat->update(['dihapus_oleh' => null]);
    }
}
