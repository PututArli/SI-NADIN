<?php

namespace App\Services;

use App\Models\PengaturanInstansi;
use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use Carbon\Carbon;

class NomorSuratService
{
    public function toRoman(int $month): string
    {
        $map = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ];

        return $map[$month] ?? 'I';
    }

    public function nextSequence(string $kodeSurat, int $tahun): int
    {
        $max = RiwayatSurat::query()
            ->where('kode_surat', $kodeSurat)
            ->where('tahun_surat', $tahun)
            ->where('nomor_urut', '>', 0)
            ->max('nomor_urut');

        return ((int) $max) + 1;
    }

    public function format(string $pattern, int $nomorUrut, string $kodeSurat, Carbon $tanggal, string $kodeWilayah = 'W.9'): string
    {
        $replacements = [
            '{{kode_wilayah}}' => strtoupper(trim($kodeWilayah)),
            '{{nomor_urut}}' => str_pad((string) $nomorUrut, 3, '0', STR_PAD_LEFT),
            '{{kode_surat}}' => strtoupper($kodeSurat),
            '{{bulan_romawi}}' => $this->toRoman((int) $tanggal->month),
            '{{bulan_angka}}' => str_pad((string) $tanggal->month, 2, '0', STR_PAD_LEFT),
            '{{tahun}}' => (string) $tanggal->year,
        ];

        return strtr($pattern, $replacements);
    }

    public function generatePreview(TemplateSurat $template, PengaturanInstansi $instansi, Carbon $tanggal): array
    {
        $kodeSurat = strtoupper($template->kode_surat);
        $nomorUrut = $this->nextSequence($kodeSurat, (int) $tanggal->year);
        $pattern = $template->format_nomor_override ?: $instansi->format_nomor_default;

        if (! $pattern) {
            $pattern = '{{kode_wilayah}}-{{kode_surat}}-{{nomor_urut}}';
        }

        $kodeWilayah = $instansi->kode_wilayah ?: 'W.9';

        return [
            'nomor_urut' => $nomorUrut,
            'nomor_surat' => $this->format($pattern, $nomorUrut, $kodeSurat, $tanggal, $kodeWilayah),
            'pattern' => $pattern,
        ];
    }
}
