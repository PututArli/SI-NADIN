<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\KantorTestCase;

class NotifikasiTest extends KantorTestCase
{
    public function test_admin_is_told_about_a_submission_and_the_owner_about_the_decision(): void
    {
        $surat = $this->buatSurat($this->pegawai);
        $kabar = $this->admin->unreadNotifications()->sole();
        $this->assertStringContainsString($this->pegawai->name, $kabar->data['judul']);
        $this->assertSame(0, $this->pegawai->notifications()->count());

        $this->actingAs($this->admin)->getJson(route('notifikasi.jumlah'))->assertExactJson(['jumlah' => 1]);
        $this->get(route('notifikasi.index'))->assertOk()->assertSee($kabar->data['judul'])->assertSee('Belum dibaca');
        $this->get(route('notifikasi.buka', $kabar->id))->assertRedirect(route('arsip.show', $surat));
        $this->getJson(route('notifikasi.jumlah'))->assertExactJson(['jumlah' => 0]);

        $this->post(route('admin.persetujuan.approve', $surat))->assertSessionHasNoErrors();
        $this->assertStringContainsString($surat->fresh()->nomor_surat, $this->pegawai->unreadNotifications()->sole()->data['judul']);

        $this->actingAs($this->pegawai)->post(route('notifikasi.baca-semua'))->assertRedirect(route('notifikasi.index'));
        $this->assertSame(0, $this->pegawai->unreadNotifications()->count());
    }

    public function test_processed_or_deleted_submission_stops_counting_for_every_admin(): void
    {
        $adminLain = User::query()->create(['name' => 'Admin Dua', 'email' => 'dua@instansi.local', 'password' => 'rahasia99', 'role' => 'admin']);
        $adminNonaktif = User::query()->create(['name' => 'Admin Tiga', 'email' => 'tiga@instansi.local', 'password' => 'rahasia99', 'role' => 'admin', 'status_aktif' => false]);

        $ditolak = $this->buatSurat($this->pegawai);
        $this->assertSame(1, $adminLain->unreadNotifications()->count());
        $this->assertSame(0, $adminNonaktif->notifications()->count());
        $this->actingAs($this->admin)->post(route('admin.persetujuan.reject', $ditolak), ['alasan_penolakan' => 'Salah tanggal.']);
        $this->assertSame(0, $adminLain->unreadNotifications()->count());
        $this->assertSame('Alasan: Salah tanggal.', $this->pegawai->unreadNotifications()->sole()->data['isi']);

        $dihapus = $this->buatSurat($this->pegawai);
        $kabar = $adminLain->unreadNotifications()->sole();
        $this->actingAs($this->pegawai)->delete(route('arsip.destroy', $dihapus));
        $this->assertSame(0, $adminLain->unreadNotifications()->count());
        $this->actingAs($adminLain)->get(route('notifikasi.buka', $kabar->id))->assertRedirect(route('notifikasi.index'))->assertSessionHas('error');
    }

    public function test_someone_elses_notification_cannot_be_opened(): void
    {
        $this->buatSurat($this->pegawai);
        $this->actingAs($this->pegawai)->get(route('notifikasi.buka', $this->admin->notifications()->sole()->id))->assertNotFound();
    }
}
