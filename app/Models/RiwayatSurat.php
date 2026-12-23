<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatSurat extends Model
{
    use SoftDeletes;

    public const STATUS_DRAF = 'draf';
    public const STATUS_MENUNGGU = 'menunggu_persetujuan';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_TERBIT = 'terbit';

    public const STATUS_SUDAH_TERBIT = [self::STATUS_DISETUJUI, self::STATUS_TERBIT];

    protected $table = 'riwayat_surat';

    protected $fillable = [
        'nomor_surat',
        'nomor_urut',
        'kode_surat',
        'bulan_surat',
        'tahun_surat',
        'template_id',
        'user_id',
        'pegawai_id',
        'judul_ringkas',
        'data_input_json',
        'hasil_html',
        'pengaturan_terbit_json',
        'tanggal_surat',
        'ukuran_kertas',
        'status_surat',
        'disetujui_oleh',
        'disetujui_pada',
        'catatan_persetujuan',
        'kode_verifikasi',
        'catatan',
        'dihapus_oleh',
    ];

    protected function casts(): array
    {
        return [
            'data_input_json' => 'array',
            'pengaturan_terbit_json' => 'array',
            'tanggal_surat' => 'date',
            'disetujui_pada' => 'datetime',
            'nomor_urut' => 'integer',
            'bulan_surat' => 'integer',
            'tahun_surat' => 'integer',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(TemplateSurat::class, 'template_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function penghapus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dihapus_oleh');
    }

    /** Draf hanya milik pembuatnya, termasuk terhadap Admin. */
    public function scopeTerlihatOleh(Builder $query, User $user): void
    {
        $query->where(function (Builder $sub) use ($user): void {
            $sub->where('user_id', $user->id);
            if ($user->isAdmin()) {
                $sub->orWhere('status_surat', '!=', self::STATUS_DRAF);
            }
        });
    }

    public function isDraft(): bool
    {
        return $this->status_surat === self::STATUS_DRAF;
    }

    public function isApproved(): bool
    {
        return in_array($this->status_surat, self::STATUS_SUDAH_TERBIT, true);
    }

    public function isPending(): bool
    {
        return $this->status_surat === self::STATUS_MENUNGGU;
    }

    public function isRejected(): bool
    {
        return $this->status_surat === self::STATUS_DITOLAK;
    }

    public function bisaDiubahOleh(User $user): bool
    {
        return $this->user_id === $user->id && ! $this->isApproved();
    }

    public function statusLabel(): string
    {
        return match ($this->status_surat) {
            self::STATUS_DRAF => 'Draf',
            self::STATUS_MENUNGGU => 'Menunggu persetujuan',
            self::STATUS_DISETUJUI, self::STATUS_TERBIT => 'Terbit',
            self::STATUS_DITOLAK => 'Ditolak',
            default => ucfirst(str_replace('_', ' ', (string) $this->status_surat)),
        };
    }
}
