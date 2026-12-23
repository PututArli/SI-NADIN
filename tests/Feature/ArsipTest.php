<?php

namespace Tests\Feature;

use App\Models\LogAktivitas;
use App\Models\RiwayatSurat;
use Tests\KantorTestCase;

class ArsipTest extends KantorTestCase
{
    public function test_deleted_letter_keeps_its_number_and_can_be_restored(): void
    {
        $pertama = $this->buatSurat($this->admin);
        $kedua = $this->buatSurat($this->admin);
        $this->assertSame([1, 2], [$pertama->nomor_urut, $kedua->nomor_urut]);

        $this->delete(route('arsip.destroy', $kedua))->assertRedirect(route('arsip.index'));
        $this->assertSoftDeleted($kedua);
        $this->assertSame($this->admin->id, RiwayatSurat::onlyTrashed()->sole()->dihapus_oleh);
        $this->get(route('arsip.show', $kedua))->assertNotFound();
        $this->get(route('verifikasi', ['kode' => $kedua->kode_verifikasi]))->assertOk()->assertSee('tidak ditemukan');
        $this->assertSame(3, $this->buatSurat($this->admin)->nomor_urut);
        $this->kirim($this->admin, $this->template(), ['nomor_surat_manual' => $kedua->nomor_surat])->assertSessionHasErrors('nomor_surat_manual');

        $this->get(route('admin.terhapus.index'))->assertOk()->assertSee($kedua->nomor_surat)->assertSee($this->admin->name);
        $this->post(route('admin.terhapus.pulihkan', $kedua->id))->assertSessionHas('status');
        $this->get(route('arsip.show', $kedua))->assertOk();
        $this->assertNull($kedua->fresh()->dihapus_oleh);
    }

    public function test_permanent_delete_only_works_from_the_trash(): void
    {
        $surat = $this->buatSurat($this->admin);
        $this->delete(route('admin.terhapus.destroy', $surat->id))->assertNotFound();
        $this->delete(route('arsip.destroy', $surat));
        $this->delete(route('admin.template.destroy', $surat->template))->assertSessionHas('error');
        $this->delete(route('admin.terhapus.destroy', $surat->id))->assertSessionHas('status');
        $this->assertSame(0, RiwayatSurat::withTrashed()->count());
        $this->assertSame(1, $this->buatSurat($this->admin)->nomor_urut);
    }

    public function test_pegawai_cannot_delete_an_issued_letter(): void
    {
        $surat = $this->buatSurat($this->pegawai);
        $this->actingAs($this->admin)->post(route('admin.persetujuan.approve', $surat));
        $this->actingAs($this->pegawai)->delete(route('arsip.destroy', $surat))->assertForbidden();
        $this->assertNotSoftDeleted($surat);
        $this->actingAs($this->admin)->post(route('admin.persetujuan.approve', $surat))->assertSessionHas('error');
        $this->post(route('admin.persetujuan.reject', $surat), ['alasan_penolakan' => 'Terlambat.'])->assertSessionHas('error');
        $this->assertTrue($surat->fresh()->isApproved());
    }

    public function test_csv_export_follows_the_filter_and_neutralises_formulas(): void
    {
        $milikAdmin = $this->buatSurat($this->admin);
        $milikAdmin->update(['judul_ringkas' => '=HYPERLINK("http://contoh.test")']);
        $milikPegawai = $this->buatSurat($this->pegawai);
        $draf = $this->buatSurat($this->pegawai, null, ['aksi_export' => 'draf']);

        $csv = $this->actingAs($this->admin)->get(route('arsip.ekspor'))->assertOk()->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF\"Nomor Surat\";", $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringContainsString($milikPegawai->nomor_surat, $csv);
        $this->assertStringNotContainsString($draf->nomor_surat, $csv);
        $this->assertStringNotContainsString($milikPegawai->nomor_surat, $this->get(route('arsip.ekspor', ['status_surat' => 'disetujui']))->streamedContent());

        $csvPegawai = $this->actingAs($this->pegawai)->get(route('arsip.ekspor'))->streamedContent();
        $this->assertStringNotContainsString($milikAdmin->nomor_surat, $csvPegawai);
        $this->assertStringContainsString($milikPegawai->nomor_surat, $csvPegawai);
    }

    public function test_invalid_filters_do_not_break_the_lists(): void
    {
        $this->buatSurat($this->admin);
        foreach (['arsip.index', 'arsip.ekspor', 'admin.log.index', 'admin.akun.index', 'admin.terhapus.index', 'admin.pegawai.index', 'admin.template.index', 'surat.katalog'] as $rute) {
            $this->get(route($rute, ['search' => ['a' => 'b'], 'template_id' => 'x', 'status_surat' => 'aneh', 'kelompok' => 'aneh', 'peran' => 'aneh', 'tanggal_dari' => '31-31-2026', 'tanggal_sampai' => 'kemarin', 'page' => '-3']))->assertOk();
        }
    }

    public function test_public_verification_shows_only_issued_letters_and_no_names(): void
    {
        $surat = $this->buatSurat($this->pegawai);
        $kode = strtolower(chunk_split($surat->kode_verifikasi, 4, ' '));
        auth()->logout();
        $this->get(route('verifikasi'))->assertOk()->assertDontSee('tidak ditemukan');
        $this->get(route('verifikasi', ['kode' => $kode]))->assertOk()->assertSee('tidak ditemukan');

        $this->actingAs($this->admin)->post(route('admin.persetujuan.approve', $surat));
        auth()->logout();
        $this->get(route('verifikasi', ['kode' => $kode]))->assertOk()
            ->assertSee($surat->fresh()->nomor_surat)
            ->assertSee('Surat Edaran (SE)')
            ->assertDontSee($this->pegawai->name)
            ->assertDontSee('Isian perihal');
    }

    public function test_activity_log_names_who_did_what(): void
    {
        $surat = $this->buatSurat($this->pegawai);
        $this->actingAs($this->admin)->post(route('admin.persetujuan.approve', $surat));
        $this->post(route('logout'));
        $this->post(route('login.attempt'), ['email' => 'penyusup@contoh.test', 'password' => 'tebakan']);

        $this->assertSame(['surat_submitted', 'surat_approved', 'logout', 'login_failed'], LogAktivitas::query()->orderBy('id')->pluck('peristiwa')->all());
        $this->actingAs($this->admin)->get(route('admin.log.index'))->assertOk()
            ->assertSee('Mengajukan surat')->assertSee('Menyetujui surat')->assertSee($surat->fresh()->nomor_surat)->assertSee('penyusup@contoh.test');
        $this->get(route('admin.log.index', ['kelompok' => 'surat', 'search' => $this->pegawai->name]))->assertOk()->assertSee('Mengajukan surat</div>', false)->assertDontSee('Gagal masuk</div>', false);
        $this->get(route('admin.log.index', ['tanggal_sampai' => '2026-12-22']))->assertOk()->assertSee('Tidak ada kegiatan yang cocok.');
    }

    public function test_every_recorded_event_has_a_label(): void
    {
        $peristiwa = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(app_path())) as $berkas) {
            if ($berkas->isFile()) {
                preg_match_all("/auditService->record\\(\\s*'([a-z_]+)'/", file_get_contents($berkas->getPathname()), $cocok);
                $peristiwa = [...$peristiwa, ...$cocok[1]];
            }
        }
        $this->assertNotEmpty($peristiwa);
        $this->assertSame([], array_values(array_diff(array_unique($peristiwa), array_keys(LogAktivitas::PERISTIWA))));
    }
}
