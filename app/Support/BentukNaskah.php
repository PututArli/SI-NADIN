<?php

namespace App\Support;

/**
 * Susunan kop, kaki, dan huruf menurut Lampiran Permenkum Nomor 3 Tahun 2025
 * (contoh 3b sampai 24) serta Pasal 94.
 */
final class BentukNaskah
{
    public const BAWAAN = 'umum';

    public const FONT_PENGATURAN = 'Bookman Old Style';

    private const DAFTAR = [
        'umum' => ['label' => 'Naskah khusus dan keterangan', 'kop' => 'lengkap', 'kaki' => 'tempat_tanggal', 'kapital' => false, 'font' => null],
        'pengaturan' => ['label' => 'Pengaturan (surat edaran)', 'kop' => 'tengah_unit', 'kaki' => 'ditetapkan', 'kapital' => true, 'font' => self::FONT_PENGATURAN],
        'penetapan' => ['label' => 'Penetapan (keputusan)', 'kop' => 'tengah', 'kaki' => 'ditetapkan', 'kapital' => true, 'font' => null],
        'penugasan' => ['label' => 'Penugasan (surat tugas dan surat perintah)', 'kop' => 'lengkap', 'kaki' => 'tempat_tanggal', 'kapital' => false, 'font' => null],
        'korespondensi' => ['label' => 'Surat dinas dan undangan', 'kop' => 'lengkap', 'kaki' => 'jabatan', 'kapital' => false, 'font' => null],
        'internal' => ['label' => 'Nota dinas dan memorandum', 'kop' => 'tanpa_logo', 'kaki' => 'jabatan', 'kapital' => false, 'font' => null],
        'pengumuman' => ['label' => 'Pengumuman', 'kop' => 'lengkap', 'kaki' => 'dikeluarkan', 'kapital' => false, 'font' => null],
        'pengantar' => ['label' => 'Surat pengantar', 'kop' => 'lengkap', 'kaki' => 'penerima_pengirim', 'kapital' => false, 'font' => null],
        'perjanjian' => ['label' => 'Perjanjian kerja sama', 'kop' => 'logo_pihak', 'kaki' => 'jabatan', 'kapital' => false, 'font' => null],
    ];

    /** @return array{label: string, kop: string, kaki: string, kapital: bool, font: ?string} */
    public static function untuk(?string $jenis): array
    {
        return self::DAFTAR[$jenis ?? self::BAWAAN] ?? self::DAFTAR[self::BAWAAN];
    }

    /** @return array<string, string> */
    public static function pilihan(): array
    {
        return array_map(static fn (array $bentuk): string => $bentuk['label'], self::DAFTAR);
    }

    /**
     * Baris tembusan tanpa nomor, karena nomor ditambahkan saat ditampilkan.
     *
     * @return list<string>
     */
    public static function daftarTembusan(mixed $isian): array
    {
        $baris = is_string($isian) ? (preg_split('/\R/u', $isian) ?: []) : [];
        $baris = array_map(static fn (string $b): string => trim((string) preg_replace('/^\s*(tembusan\s*:|\d+[.)])\s*/iu', '', $b)), $baris);

        return array_values(array_filter($baris, static fn (string $b): bool => $b !== '' && $b !== '-'));
    }
}
