<?php

namespace App\Notifications;

use App\Models\RiwayatSurat;
use Illuminate\Notifications\Notification;

class KabarSurat extends Notification
{
    public const PENGAJUAN = 'pengajuan';
    public const DISETUJUI = 'disetujui';
    public const DITOLAK = 'ditolak';

    public function __construct(
        private readonly string $jenis,
        private readonly RiwayatSurat $surat
    ) {
    }

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        [$judul, $isi] = match ($this->jenis) {
            self::PENGAJUAN => [
                $this->surat->user->name . ' mengajukan surat',
                $this->surat->judul_ringkas,
            ],
            self::DISETUJUI => [
                'Surat disetujui dengan nomor ' . $this->surat->nomor_surat,
                $this->surat->judul_ringkas,
            ],
            self::DITOLAK => [
                'Pengajuan ditolak: ' . $this->surat->judul_ringkas,
                'Alasan: ' . $this->surat->catatan_persetujuan,
            ],
        };

        return [
            'jenis' => $this->jenis,
            'judul' => $judul,
            'isi' => $isi,
            'riwayat_id' => $this->surat->id,
        ];
    }
}
