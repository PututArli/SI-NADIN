<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    public const UPDATED_AT = null;

    public const KELOMPOK = [
        'masuk' => 'Masuk dan keluar',
        'surat' => 'Surat',
        'akun' => 'Akun',
        'pegawai' => 'Pegawai',
        'template' => 'Template surat',
        'instansi' => 'Instansi',
    ];

    /** Peristiwa => [kelompok, kalimat yang ditampilkan di halaman Log Aktivitas]. */
    public const PERISTIWA = [
        'login_success' => ['masuk', 'Masuk'],
        'login_failed' => ['masuk', 'Gagal masuk'],
        'login_throttled' => ['masuk', 'Masuk ditahan karena terlalu banyak percobaan'],
        'login_blocked_inactive' => ['masuk', 'Ditolak masuk karena akun nonaktif'],
        'session_revoked_inactive' => ['masuk', 'Dikeluarkan karena akun nonaktif'],
        'logout' => ['masuk', 'Keluar'],
        'surat_submitted' => ['surat', 'Mengajukan surat'],
        'surat_issued' => ['surat', 'Menerbitkan surat'],
        'surat_approved' => ['surat', 'Menyetujui surat'],
        'surat_rejected' => ['surat', 'Menolak surat'],
        'arsip_deleted' => ['surat', 'Menghapus surat'],
        'arsip_restored' => ['surat', 'Memulihkan surat'],
        'arsip_purged' => ['surat', 'Menghapus surat selamanya'],
        'arsip_exported' => ['surat', 'Mengunduh daftar arsip'],
        'arsip_delete_denied' => ['surat', 'Ditolak menghapus surat milik orang lain'],
        'arsip_approved_delete_blocked' => ['surat', 'Ditolak menghapus surat yang sudah terbit'],
        'akun_created' => ['akun', 'Membuat akun'],
        'akun_updated' => ['akun', 'Mengubah akun'],
        'akun_deleted' => ['akun', 'Menghapus akun'],
        'akun_password_reset' => ['akun', 'Membuat kata sandi sementara'],
        'password_changed' => ['akun', 'Mengganti kata sandi sendiri'],
        'other_sessions_closed' => ['akun', 'Mengeluarkan perangkat lain'],
        'pegawai_created' => ['pegawai', 'Menambah pegawai'],
        'pegawai_updated' => ['pegawai', 'Mengubah data pegawai'],
        'pegawai_deleted' => ['pegawai', 'Menghapus pegawai'],
        'pegawai_imported' => ['pegawai', 'Mengimpor data pegawai'],
        'template_created' => ['template', 'Membuat template'],
        'template_updated' => ['template', 'Mengubah template'],
        'template_toggled' => ['template', 'Mengubah status template'],
        'template_deleted' => ['template', 'Menghapus template'],
        'instansi_updated' => ['instansi', 'Mengubah pengaturan instansi'],
    ];

    protected $table = 'log_aktivitas';

    protected $fillable = [
        'user_id',
        'nama_pelaku',
        'peristiwa',
        'kelompok',
        'keterangan',
        'rincian',
        'ip',
    ];

    protected function casts(): array
    {
        return [
            'rincian' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function label(): string
    {
        return self::PERISTIWA[$this->peristiwa][1] ?? $this->peristiwa;
    }
}
