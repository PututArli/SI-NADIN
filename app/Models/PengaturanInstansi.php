<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PengaturanInstansi extends Model
{
    public const MODE_TTD_MANUAL = 'manual';
    public const MODE_TTD_GAMBAR = 'gambar';
    public const MODE_TTD_ELEKTRONIK = 'elektronik';
    public const DEFAULT_LOGO_PUBLIC_PATH = 'images/pengayoman.png';

    protected $table = 'pengaturan_instansi';

    protected $fillable = [
        'nama_instansi',
        'sub_instansi',
        'alamat',
        'kontak',
        'kota_instansi',
        'logo',
        'ukuran_kertas',
        'kode_wilayah',
        'font_dokumen',
        'format_nomor_default',
        'nama_penandatangan',
        'nip_penandatangan',
        'jabatan_penandatangan',
        'gambar_ttd',
        'mode_ttd',
        'wajib_persetujuan_admin',
    ];

    protected function casts(): array
    {
        return [
            'wajib_persetujuan_admin' => 'boolean',
        ];
    }

    public function logoUrl(): ?string
    {
        if ($this->logo && Storage::disk('public')->exists($this->logo)) {
            return asset('storage/' . ltrim($this->logo, '/'));
        }

        if (is_file(public_path(self::DEFAULT_LOGO_PUBLIC_PATH))) {
            return asset(self::DEFAULT_LOGO_PUBLIC_PATH);
        }

        return null;
    }

    public function logoAbsolutePath(): ?string
    {
        if ($this->logo && Storage::disk('public')->exists($this->logo)) {
            return Storage::disk('public')->path($this->logo);
        }

        $fallback = public_path(self::DEFAULT_LOGO_PUBLIC_PATH);

        return is_file($fallback) ? $fallback : null;
    }

    public function ttdUrl(): ?string
    {
        if (! $this->gambar_ttd) {
            return null;
        }

        return asset('storage/' . ltrim($this->gambar_ttd, '/'));
    }

    public function cssFontFamily(): string
    {
        return match ($this->font_dokumen) {
            'Bookman Old Style' => "'Bookman Old Style', Georgia, serif",
            'Times New Roman' => "'Times New Roman', Times, Georgia, serif",
            default => "Arial, Helvetica, sans-serif",
        };
    }

    public function pdfFontFamily(): string
    {
        return match ($this->font_dokumen) {
            'Bookman Old Style' => "Georgia, 'Times New Roman', serif",
            'Times New Roman' => "'Times New Roman', Times, serif",
            default => "Helvetica, Arial, sans-serif",
        };
    }
}
