<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TemplateSurat extends Model
{
    /** Kolom yang menentukan bentuk cetak dan dibekukan saat surat terbit. */
    public const KOLOM_NASKAH = ['jenis_naskah', 'tampilkan_kop', 'tampilkan_ttd'];

    protected $table = 'template_surat';

    protected $fillable = [
        'kode_surat',
        'nama_template',
        'kategori',
        'jenis_naskah',
        'deskripsi',
        'isi_template_html',
        'skema_form_json',
        'format_nomor_override',
        'ukuran_kertas_override',
        'tampilkan_kop',
        'tampilkan_ttd',
        'status_aktif',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'skema_form_json' => 'array',
            'tampilkan_kop' => 'boolean',
            'tampilkan_ttd' => 'boolean',
            'status_aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function riwayatSurat(): HasMany
    {
        return $this->hasMany(RiwayatSurat::class, 'template_id');
    }
}
