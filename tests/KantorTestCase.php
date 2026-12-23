<?php

namespace Tests;

use App\Models\Pegawai;
use App\Models\PengaturanInstansi;
use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

/** Data awal kantor dan langkah yang dipakai berulang oleh tes fitur. */
abstract class KantorTestCase extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $pegawai;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-23 09:00:00');
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::query()->where('role', 'admin')->firstOrFail();
        $this->pegawai = User::query()->where('role', 'pegawai')->firstOrFail();
    }

    protected function template(string $nama = 'Surat Edaran (SE)'): TemplateSurat
    {
        return TemplateSurat::query()->where('nama_template', $nama)->firstOrFail();
    }

    /** @return array<string, mixed> */
    protected function isian(TemplateSurat $template, array $ganti = []): array
    {
        $data = collect($template->skema_form_json)->mapWithKeys(fn (array $kolom): array => [$kolom['key'] => match ($kolom['type']) {
            'date' => '2026-12-23',
            'number' => '2',
            'select' => $kolom['options'][0],
            'pegawai_multi' => Pegawai::query()->limit(2)->pluck('id')->all(),
            default => 'Isian ' . $kolom['key'],
        }])->all();

        return [...$data, ...$ganti];
    }

    protected function kirim(User $user, TemplateSurat $template, array $ganti = [], ?RiwayatSurat $lama = null): \Illuminate\Testing\TestResponse
    {
        $isi = [
            'tanggal_surat' => '2026-12-23',
            'ukuran_kertas' => 'A4',
            'aksi_export' => 'simpan',
            'data' => $this->isian($template),
            ...$ganti,
        ];

        return $lama
            ? $this->actingAs($user)->put(route('surat.update', $lama), $isi)
            : $this->actingAs($user)->post(route('surat.store', $template), $isi);
    }

    protected function buatSurat(User $user, ?TemplateSurat $template = null, array $ganti = []): RiwayatSurat
    {
        $this->kirim($user, $template ?? $this->template(), $ganti)->assertSessionHasNoErrors()->assertRedirect();

        return RiwayatSurat::query()->latest('id')->firstOrFail();
    }

    protected function instansi(): PengaturanInstansi
    {
        return PengaturanInstansi::query()->firstOrFail();
    }
}
