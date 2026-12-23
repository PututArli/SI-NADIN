<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const PERAN = [
        'pegawai' => 'Pegawai',
        'admin' => 'Admin Tata Usaha',
    ];

    /** Dipakai seeder untuk dua akun awal. Pemilik akun diingatkan menggantinya setiap kali masuk. */
    public const KATA_SANDI_CONTOH = 'password123';

    protected $attributes = [
        'status_aktif' => true,
        'wajib_ganti_sandi' => false,
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status_aktif',
        'wajib_ganti_sandi',
        'terakhir_masuk',
        'pegawai_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status_aktif' => 'boolean',
            'wajib_ganti_sandi' => 'boolean',
            'terakhir_masuk' => 'datetime',
        ];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    public function riwayatSurat(): HasMany
    {
        return $this->hasMany(RiwayatSurat::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Akun ikut nonaktif saat data pegawainya dinonaktifkan. */
    public function bisaMasuk(): bool
    {
        return $this->status_aktif && ($this->pegawai === null || $this->pegawai->status_aktif);
    }

    public function labelPeran(): string
    {
        return self::PERAN[$this->role] ?? $this->role;
    }
}
