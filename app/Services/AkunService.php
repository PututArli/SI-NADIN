<?php

namespace App\Services;

use App\Models\RiwayatSurat;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AkunService
{
    /** Tanpa huruf dan angka yang mudah tertukar saat dibacakan atau disalin dari kertas: 0/O, 1/l/I. */
    private const HURUF_SANDI = 'ABCDEFGHJKMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';

    public function paginate(string $search = '', string $peran = '', int $perPage = 15): LengthAwarePaginator
    {
        return User::query()
            ->with('pegawai')
            ->withCount(['riwayatSurat' => fn ($query) => $query->withTrashed()])
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(fn ($sub) => $sub->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->when(isset(User::PERAN[$peran]), fn ($query) => $query->where('role', $peran))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function sandiSementara(): string
    {
        $bagian = [];
        for ($i = 0; $i < 3; $i++) {
            $potongan = '';
            for ($j = 0; $j < 4; $j++) {
                $potongan .= self::HURUF_SANDI[random_int(0, strlen(self::HURUF_SANDI) - 1)];
            }
            $bagian[] = $potongan;
        }

        return implode('-', $bagian);
    }

    /** @return string Kata sandi sementara; hanya bisa dibaca sekali ini. */
    public function setelUlangSandi(User $akun): string
    {
        $sandi = $this->sandiSementara();
        $this->gantiSandi($akun, $sandi, wajibGanti: true);

        return $sandi;
    }

    public function gantiSandi(User $akun, string $sandi, bool $wajibGanti, ?string $sesiYangDipertahankan = null): void
    {
        $akun->forceFill([
            'password' => $sandi,
            'wajib_ganti_sandi' => $wajibGanti,
        ])->save();
        $this->tutupSesi($akun, $sesiYangDipertahankan);
    }

    /** Token "tetap masuk" ikut diganti, supaya perangkat lain tidak bisa masuk lagi lewat cookie lama. */
    public function tutupSesi(User $akun, ?string $kecuali = null): void
    {
        $akun->forceFill(['remember_token' => Str::random(60)])->save();

        if ($this->sesiTersimpan()) {
            $this->sesi($akun, $kecuali)->delete();
        }
    }

    public function jumlahSesiLain(User $akun, string $sesiIni): int
    {
        return $this->sesiTersimpan() ? $this->sesi($akun, $sesiIni)->count() : 0;
    }

    /** Akun yang pernah membuat surat tidak dihapus, karena namanya tercatat sebagai pembuat arsip. */
    public function delete(User $akun): bool
    {
        if (RiwayatSurat::withTrashed()->where('user_id', $akun->id)->exists()) {
            return false;
        }

        DB::transaction(function () use ($akun): void {
            $this->tutupSesi($akun);
            $akun->notifications()->delete();
            $akun->delete();
        });

        return true;
    }

    private function sesiTersimpan(): bool
    {
        return config('session.driver') === 'database';
    }

    private function sesi(User $akun, ?string $kecuali): \Illuminate\Database\Query\Builder
    {
        return DB::connection(config('session.connection'))
            ->table(config('session.table', 'sessions'))
            ->where('user_id', $akun->id)
            ->when($kecuali, fn ($query) => $query->where('id', '!=', $kecuali));
    }
}
