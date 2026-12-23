<?php

namespace App\Services;

use App\Models\RiwayatSurat;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EksporArsipService
{
    private const JUDUL_KOLOM = [
        'Nomor Surat',
        'Tanggal Surat',
        'Jenis Surat',
        'Kode Klasifikasi',
        'Perihal',
        'Pegawai',
        'Dibuat Oleh',
        'Status',
        'Diproses Oleh',
        'Diproses Pada',
    ];

    public function unduh(Builder $query): StreamedResponse
    {
        return response()->streamDownload(function () use ($query): void {
            $keluaran = fopen('php://output', 'wb');
            // Tanda BOM dan titik koma membuat Excel berbahasa Indonesia langsung membaca kolomnya dengan benar.
            fwrite($keluaran, "\xEF\xBB\xBF");
            $this->tulis($keluaran, self::JUDUL_KOLOM);

            $query->lazy(200)->each(fn (RiwayatSurat $surat) => $this->tulis($keluaran, [
                $surat->nomor_surat,
                $surat->tanggal_surat->format('d/m/Y'),
                $surat->template->nama_template,
                $surat->kode_surat,
                $surat->judul_ringkas,
                $surat->pegawai?->nama,
                $surat->user?->name,
                $surat->statusLabel(),
                $surat->penyetuju?->name,
                $surat->disetujui_pada?->format('d/m/Y H:i'),
            ]));

            fclose($keluaran);
        }, 'arsip-surat-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @param resource $keluaran */
    private function tulis($keluaran, array $nilai): void
    {
        fputcsv($keluaran, array_map($this->amankan(...), $nilai), ';', '"', '');
    }

    /** Isian yang diawali tanda rumus diberi tanda petik agar Excel tidak menjalankannya. */
    private function amankan(?string $nilai): string
    {
        $nilai = (string) $nilai;

        return preg_match('/^[=+\-@\t\r]/', $nilai) === 1 ? "'" . $nilai : $nilai;
    }
}
