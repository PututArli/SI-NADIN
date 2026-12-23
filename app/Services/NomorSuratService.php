<?php

namespace App\Services;

use App\Models\PengaturanInstansi;
use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class NomorSuratService
{
    public const POLA_BAWAAN = '{{kode_wilayah}}-{{kode_surat}}-{{nomor_urut}}';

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

    /** Surat di Surat Terhapus tetap dihitung, supaya nomornya tidak terpakai dua kali saat surat itu dipulihkan. */
    public function nextSequence(string $kodeSurat, int $tahun): int
    {
        $max = RiwayatSurat::withTrashed()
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
            '{{nomor_urut}}' => (string) $nomorUrut,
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
        $pattern = $this->pola($template, $instansi);
        $kodeWilayah = $instansi->kode_wilayah ?: 'W.9';
        $nomorUrut = $this->nextSequence($kodeSurat, (int) $tanggal->year);
        $nomorSurat = $this->format($pattern, $nomorUrut, $kodeSurat, $tanggal, $kodeWilayah);

        // Nomor yang pernah diisi manual dilewati.
        while (str_contains($pattern, '{{nomor_urut}}') && $this->sudahDipakai($nomorSurat, (int) $tanggal->year)) {
            $nomorUrut++;
            $nomorSurat = $this->format($pattern, $nomorUrut, $kodeSurat, $tanggal, $kodeWilayah);
        }

        return [
            'nomor_urut' => $nomorUrut,
            'nomor_surat' => $nomorSurat,
            'pattern' => $pattern,
        ];
    }

    /** Panggil di awal transaksi penerbitan. Penerbitan lain menunggu, sehingga dua surat tidak mendapat nomor yang sama. */
    public function kunciPenomoran(): void
    {
        PengaturanInstansi::query()->lockForUpdate()->first();
    }

    /** @return array{nomor_urut: int, nomor_surat: string} */
    public function tentukan(TemplateSurat $template, PengaturanInstansi $instansi, Carbon $tanggal, ?string $manual = null): array
    {
        $otomatis = $this->generatePreview($template, $instansi, $tanggal);
        $manual = trim((string) $manual);

        if ($manual === '' || $manual === $otomatis['nomor_surat']) {
            return $otomatis;
        }

        if ($this->sudahDipakai($manual, (int) $tanggal->year)) {
            throw ValidationException::withMessages([
                'nomor_surat_manual' => "Nomor {$manual} sudah dipakai surat lain pada tahun {$tanggal->year}. Isi nomor lain, atau kosongkan agar nomor dibuat otomatis.",
            ]);
        }

        return [
            'nomor_urut' => $this->nomorUrutDari($manual, $template, $instansi, $tanggal),
            'nomor_surat' => $manual,
        ];
    }

    /** Nomor urut dimulai lagi setiap tahun, jadi nomor yang sama hanya dicari pada tahun surat itu. */
    private function sudahDipakai(string $nomorSurat, int $tahun): bool
    {
        return RiwayatSurat::withTrashed()
            ->where('nomor_surat', $nomorSurat)
            ->where('tahun_surat', $tahun)
            ->whereIn('status_surat', RiwayatSurat::STATUS_SUDAH_TERBIT)
            ->exists();
    }

    /** Nomor manual yang mengikuti pola ikut memajukan urutan. Nomor berpola lain dicatat 0 dan tidak memakai urutan. */
    private function nomorUrutDari(string $nomor, TemplateSurat $template, PengaturanInstansi $instansi, Carbon $tanggal): int
    {
        $penanda = '#URUT#';
        $contoh = $this->format(
            str_replace('{{nomor_urut}}', $penanda, $this->pola($template, $instansi)),
            0,
            $template->kode_surat,
            $tanggal,
            $instansi->kode_wilayah ?: 'W.9'
        );
        $regex = '/^' . str_replace(preg_quote($penanda, '/'), '0*(\d{1,9})', preg_quote($contoh, '/')) . '$/i';

        return preg_match($regex, $nomor, $cocok) === 1 ? (int) ($cocok[1] ?? 0) : 0;
    }

    private function pola(TemplateSurat $template, PengaturanInstansi $instansi): string
    {
        return $template->format_nomor_override ?: $instansi->format_nomor_default ?: self::POLA_BAWAAN;
    }
}
