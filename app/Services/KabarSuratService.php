<?php

namespace App\Services;

use App\Models\RiwayatSurat;
use App\Models\User;
use App\Notifications\KabarSurat;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Notification;

class KabarSuratService
{
    public function pengajuanMasuk(RiwayatSurat $surat): void
    {
        $this->selesaikanPengajuan($surat);

        $admin = User::query()->with('pegawai')->where('role', 'admin')->get()->filter->bisaMasuk();
        Notification::send($admin, new KabarSurat(KabarSurat::PENGAJUAN, $surat));
    }

    public function keputusan(RiwayatSurat $surat): void
    {
        $this->selesaikanPengajuan($surat);

        if ($surat->user_id !== $surat->disetujui_oleh) {
            $surat->user->notify(new KabarSurat($surat->isApproved() ? KabarSurat::DISETUJUI : KabarSurat::DITOLAK, $surat));
        }
    }

    /** Pengajuan yang sudah diproses satu Admin tidak perlu lagi dihitung sebagai tugas Admin lain. */
    public function selesaikanPengajuan(RiwayatSurat $surat): void
    {
        DatabaseNotification::query()
            ->whereNull('read_at')
            ->where('data->riwayat_id', $surat->id)
            ->where('data->jenis', KabarSurat::PENGAJUAN)
            ->update(['read_at' => now()]);
    }
}
