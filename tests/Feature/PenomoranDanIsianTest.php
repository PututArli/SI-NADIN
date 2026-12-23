<?php

namespace Tests\Feature;

use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Services\Export\DocxExportService;
use App\Services\TemplateSuratService;
use Tests\KantorTestCase;

class PenomoranDanIsianTest extends KantorTestCase
{
    public function test_manual_number_moves_the_sequence_and_duplicates_are_refused(): void
    {
        $this->assertSame(7, $this->buatSurat($this->admin, null, ['nomor_surat_manual' => 'W.9-7.UM.01.01 TAHUN 2026'])->nomor_urut);
        $this->assertSame(8, $this->buatSurat($this->admin)->nomor_urut);
        $this->kirim($this->admin, $this->template(), ['nomor_surat_manual' => 'W.9-7.UM.01.01 TAHUN 2026'])->assertSessionHasErrors('nomor_surat_manual');
        $this->assertSame(1, $this->buatSurat($this->admin, null, ['tanggal_surat' => '2027-01-04'])->nomor_urut);
        $this->assertSame(0, $this->buatSurat($this->admin, null, ['nomor_surat_manual' => 'KHUSUS/1/2026'])->nomor_urut);
        $this->assertSame(9, $this->buatSurat($this->admin)->nomor_urut);
    }

    public function test_issued_letter_keeps_the_settings_it_was_issued_with(): void
    {
        $this->instansi()->update(['nama_penandatangan' => 'Pejabat Lama']);
        $terbit = $this->buatSurat($this->admin);
        $menunggu = $this->buatSurat($this->pegawai);
        $this->instansi()->update(['nama_penandatangan' => 'Pejabat Baru']);

        $this->actingAs($this->admin)->get(route('arsip.show', $terbit))->assertSee('PEJABAT LAMA')->assertDontSee('PEJABAT BARU');
        $this->get(route('arsip.show', $menunggu))->assertSee('PEJABAT BARU');
    }

    public function test_bad_input_is_refused_with_indonesian_messages(): void
    {
        $template = $this->template('Surat Tugas');
        $this->kirim($this->admin, $template, ['tanggal_surat' => '23/12/2026', 'ukuran_kertas' => 'A5', 'data' => $this->isian($template, [
            'daftar_pegawai' => [99999],
            'tanggal_mulai' => '2026-12-25',
            'tanggal_selesai' => '2026-12-24',
            'maksud_tugas' => '',
        ])])->assertSessionHasErrors(['tanggal_surat', 'ukuran_kertas', 'data.daftar_pegawai.0', 'data.tanggal_selesai', 'data.maksud_tugas']);
        foreach (session('errors')->all() as $pesan) {
            $this->assertDoesNotMatchRegularExpression('/\b(the|field|must|validation\.)\b/i', $pesan);
        }

        $pilihan = TemplateSurat::query()->get()->first(fn (TemplateSurat $t): bool => collect($t->skema_form_json)->contains('type', 'select'));
        $kolom = collect($pilihan->skema_form_json)->firstWhere('type', 'select')['key'];
        $this->kirim($this->admin, $pilihan, ['data' => $this->isian($pilihan, [$kolom => 'Bukan pilihan'])])->assertSessionHasErrors('data.' . $kolom);
        $this->assertDatabaseCount('riwayat_surat', 0);
    }

    public function test_very_long_subject_still_fits_the_archive(): void
    {
        $template = $this->template();
        $kolom = collect($template->skema_form_json)->firstWhere('type', 'text')['key'];
        $surat = $this->buatSurat($this->admin, $template, ['data' => $this->isian($template, [$kolom => str_repeat('panjang ', 60)])]);
        $this->assertLessThanOrEqual(200, mb_strlen($surat->judul_ringkas));
    }

    public function test_word_file_keeps_the_line_below_the_nota_dinas_header(): void
    {
        $berkas = app(DocxExportService::class)->generateTempFile($this->buatSurat($this->admin, $this->template('Nota Dinas Internal')));
        require_once base_path('vendor/phpoffice/phpword/src/PhpWord/Shared/PCLZip/pclzip.lib.php');
        $xml = (new \PclZip($berkas))->extract(PCLZIP_OPT_BY_NAME, 'word/document.xml', PCLZIP_OPT_EXTRACT_AS_STRING)[0]['content'];
        unlink($berkas);

        preg_match('/<w:tbl>.*?<\/w:tbl>/s', $xml, $kepala);
        $baris = explode('</w:tr>', $kepala[0]);
        $garis = '/<w:bottom [^>]*w:val="single" w:sz="6"/';
        $this->assertDoesNotMatchRegularExpression($garis, $baris[0]);
        $this->assertMatchesRegularExpression($garis, $baris[count($baris) - 2]);
    }

    public function test_printed_page_reserves_room_only_when_the_letter_has_a_footer(): void
    {
        $ruang = '<div class="print-ruang-kaki"';
        $this->instansi()->update(['mode_ttd' => 'manual']);
        $this->get(route('arsip.print', $this->buatSurat($this->admin)))->assertOk()->assertSee('20mm 20mm 25mm 30mm')->assertDontSee($ruang, false);
        $this->instansi()->update(['mode_ttd' => 'elektronik']);
        $this->get(route('arsip.print', $this->buatSurat($this->admin)))->assertOk()->assertSee('20mm 20mm 12mm 30mm')->assertSee($ruang, false);
    }

    public function test_all_seeded_templates_pass_the_editor_check(): void
    {
        foreach (TemplateSurat::all() as $template) {
            $this->assertSame([], app(TemplateSuratService::class)->periksaKolom($template->skema_form_json, $template->isi_template_html), $template->nama_template);
        }
    }

    public function test_template_editor_refuses_unknown_codes_duplicates_and_patterns_without_sequence(): void
    {
        $isi = fn (array $ganti): array => [
            'kode_surat' => 'UM.01.01', 'nama_template' => 'Uji', 'kategori' => 'Umum',
            'isi_template_html' => '<p>{{perihal}}</p>',
            'skema_form_json' => json_encode([['key' => 'perihal', 'label' => 'Perihal', 'type' => 'text']]),
            'tampilkan_kop' => '0', 'tampilkan_ttd' => '1', 'status_aktif' => '0', ...$ganti,
        ];
        $simpan = fn (array $ganti) => $this->actingAs($this->admin)->post(route('admin.template.store'), $isi($ganti));

        $simpan(['isi_template_html' => '<p>{{salah_ketik}}</p>'])->assertSessionHasErrors('skema_form_json');
        $simpan(['skema_form_json' => json_encode([['key' => 'perihal', 'label' => 'A', 'type' => 'text'], ['key' => 'perihal', 'label' => 'B', 'type' => 'text']])])->assertSessionHasErrors('skema_form_json');
        $simpan(['skema_form_json' => json_encode([['key' => 'perihal', 'label' => 'A', 'type' => 'select', 'options' => []]])])->assertSessionHasErrors('skema_form_json');
        $simpan(['format_nomor_override' => '{{kode_surat}}/2026'])->assertSessionHasErrors('format_nomor_override');
        $simpan([])->assertSessionHasNoErrors();

        $baru = TemplateSurat::query()->where('nama_template', 'Uji')->sole();
        $this->assertSame([false, true, false], [$baru->tampilkan_kop, $baru->tampilkan_ttd, $baru->status_aktif]);
        $this->put(route('admin.instansi.update'), [...$this->instansi()->only(['nama_instansi', 'alamat', 'kota_instansi', 'kode_wilayah', 'nama_penandatangan', 'jabatan_penandatangan', 'font_dokumen', 'mode_ttd', 'ukuran_kertas']), 'format_nomor_default' => '{{kode_surat}}'])->assertSessionHasErrors('format_nomor_default');
    }

    public function test_unchecked_box_stays_unchecked_after_a_validation_error(): void
    {
        $data = $this->pegawai->pegawai->only(['nip', 'pangkat_golongan', 'jabatan', 'unit_kerja']);
        $halaman = route('admin.pegawai.edit', $this->pegawai->pegawai);
        $this->actingAs($this->admin)->from($halaman)->put(route('admin.pegawai.update', $this->pegawai->pegawai), [...$data, 'nama' => '', 'status_aktif' => '0'])->assertRedirect($halaman);
        $this->assertDoesNotMatchRegularExpression('/id="status_aktif"[^>]*\schecked/s', $this->get($halaman)->getContent());
    }

    public function test_every_page_opens_for_both_roles(): void
    {
        $surat = $this->buatSurat($this->pegawai);
        foreach (['dashboard', 'pedoman.index', 'akun-saya.edit', 'notifikasi.index', 'surat.katalog', 'arsip.index'] as $rute) {
            $this->actingAs($this->pegawai)->get(route($rute))->assertOk();
            $this->actingAs($this->admin)->get(route($rute))->assertOk();
        }
        foreach (['admin.pegawai.index', 'admin.pegawai.create', 'admin.pegawai.impor', 'admin.akun.index', 'admin.akun.create', 'admin.template.index', 'admin.template.create', 'admin.instansi.edit', 'admin.terhapus.index', 'admin.log.index'] as $rute) {
            $this->get(route($rute))->assertOk();
        }
        $this->get(route('admin.akun.edit', $this->pegawai))->assertOk();
        $this->get(route('admin.akun.edit', $this->admin))->assertOk()->assertSee('hanya bisa diubah oleh Admin lain');
        $this->get(route('arsip.show', $surat))->assertOk()->assertSee('Setujui dan Terbitkan');
        foreach (TemplateSurat::all() as $template) {
            $this->get(route('surat.create', $template))->assertOk()->assertSee('Simpan sebagai Draf');
        }
        $this->assertSame(1, RiwayatSurat::query()->count());
    }
}
