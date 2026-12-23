<?php

namespace Tests\Feature;

use App\Models\RiwayatSurat;
use App\Services\SuratGeneratorService;
use Tests\KantorTestCase;

class DrafDanPerbaikanTest extends KantorTestCase
{
    public function test_incomplete_draft_is_saved_reopened_and_later_submitted(): void
    {
        $template = $this->template('Surat Tugas');
        $this->kirim($this->pegawai, $template, ['aksi_export' => 'draf', 'tanggal_surat' => '', 'data' => ['maksud_tugas' => 'Rapat koordinasi']])
            ->assertSessionHasNoErrors();
        $draf = RiwayatSurat::query()->firstOrFail();

        $this->assertTrue($draf->isDraft());
        $this->assertSame(0, $draf->nomor_urut);
        $this->assertSame('2026-12-23', $draf->tanggal_surat->toDateString());
        $this->get(route('arsip.show', $draf))->assertRedirect(route('surat.edit', $draf));
        $this->get(route('surat.edit', $draf))->assertOk()->assertSee('Lanjutkan Draf')->assertSee('Rapat koordinasi')->assertSee('Hapus Draf');
        $this->get(route('dashboard'))->assertOk()->assertSee('Perlu Anda Lanjutkan')->assertSee('Lanjutkan draf');
        $this->get(route('arsip.index'))->assertOk()->assertSee('Belum bernomor')->assertSee('Lanjutkan');
        $this->assertDatabaseCount('notifications', 0);

        $this->kirim($this->pegawai, $template, ['data' => []], $draf)->assertSessionHasErrors('data.maksud_tugas');
        $this->assertTrue($draf->fresh()->isDraft());

        $this->kirim($this->pegawai, $template, [], $draf)->assertSessionHasNoErrors()->assertRedirect(route('arsip.show', $draf));
        $this->assertDatabaseCount('riwayat_surat', 1);
        $this->assertTrue($draf->fresh()->isPending());
        $this->assertStringStartsWith('PENGAJUAN-', $draf->fresh()->nomor_surat);
    }

    public function test_draft_is_private_even_from_the_admin(): void
    {
        $draf = $this->buatSurat($this->pegawai, null, ['aksi_export' => 'draf', 'data' => ['perihal' => 'Rahasia']]);

        $this->actingAs($this->admin)->get(route('arsip.show', $draf))->assertForbidden();
        $this->actingAs($this->admin)->get(route('surat.edit', $draf))->assertForbidden();
        $this->actingAs($this->admin)->delete(route('arsip.destroy', $draf))->assertForbidden();
        $this->actingAs($this->admin)->get(route('arsip.index'))->assertOk()->assertDontSee('Belum bernomor');
        $this->actingAs($this->pegawai)->delete(route('arsip.destroy', $draf))->assertRedirect(route('arsip.index'));
        $this->assertSame(0, RiwayatSurat::withTrashed()->count());
    }

    public function test_admin_draft_keeps_the_typed_number_until_it_is_issued(): void
    {
        $draf = $this->buatSurat($this->admin, null, ['aksi_export' => 'draf', 'nomor_surat_manual' => 'W.9-50.UM.01.01 TAHUN 2026']);
        $this->assertSame('W.9-50.UM.01.01 TAHUN 2026', $draf->data_input_json[SuratGeneratorService::KUNCI_NOMOR_MANUAL]);
        $this->get(route('surat.edit', $draf))->assertOk()->assertSee('W.9-50.UM.01.01 TAHUN 2026');

        $this->kirim($this->admin, $draf->template, ['nomor_surat_manual' => 'W.9-50.UM.01.01 TAHUN 2026'], $draf)->assertSessionHasNoErrors();
        $draf->refresh();
        $this->assertTrue($draf->isApproved());
        $this->assertSame(50, $draf->nomor_urut);
        $this->assertArrayNotHasKey(SuratGeneratorService::KUNCI_NOMOR_MANUAL, $draf->data_input_json);
    }

    public function test_rejected_letter_is_corrected_in_place(): void
    {
        $surat = $this->buatSurat($this->pegawai);
        $nomorPengajuan = $surat->nomor_surat;
        $this->actingAs($this->admin)->post(route('admin.persetujuan.reject', $surat), ['alasan_penolakan' => 'Perihal belum tepat.']);

        $this->actingAs($this->pegawai)->get(route('arsip.show', $surat))->assertOk()->assertSee('Perbaiki &amp; Ajukan Ulang', false)->assertSee('Perihal belum tepat.');
        $this->get(route('surat.edit', $surat))->assertOk()->assertSee('Yang harus diperbaiki')->assertSee('Ajukan Ulang ke Tata Usaha')->assertDontSee('Simpan sebagai Draf');
        $this->kirim($this->pegawai, $surat->template, [], $surat)->assertSessionHasNoErrors();

        $surat->refresh();
        $this->assertDatabaseCount('riwayat_surat', 1);
        $this->assertTrue($surat->isPending());
        $this->assertSame($nomorPengajuan, $surat->nomor_surat);
        $this->assertNull($surat->catatan_persetujuan);
        $this->assertNull($surat->disetujui_oleh);
    }

    public function test_submitted_letter_cannot_go_back_to_draft_and_issued_letter_cannot_change(): void
    {
        $surat = $this->buatSurat($this->pegawai);
        $this->kirim($this->pegawai, $surat->template, ['aksi_export' => 'draf'], $surat);
        $this->assertTrue($surat->fresh()->isPending());

        $this->actingAs($this->admin)->get(route('surat.edit', $surat))->assertRedirect(route('arsip.show', $surat))->assertSessionHas('error');
        $this->actingAs($this->admin)->post(route('admin.persetujuan.approve', $surat));
        $isi = $surat->fresh()->hasil_html;
        $this->actingAs($this->pegawai)->get(route('surat.edit', $surat))->assertRedirect(route('arsip.show', $surat))->assertSessionHas('error');
        $this->kirim($this->pegawai, $surat->template, ['data' => ['perihal' => 'Diganti diam-diam']], $surat)->assertSessionHas('error');
        $this->assertSame($isi, $surat->fresh()->hasil_html);
    }
}
