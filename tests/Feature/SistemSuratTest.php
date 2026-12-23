<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\PengaturanInstansi;
use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Models\User;
use App\Services\TemplateSuratService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SistemSuratTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeder_populates_kanwil_kemenkum_lampung_defaults_and_templates(): void
    {
        $this->assertDatabaseCount('pegawai', 5);
        $this->assertDatabaseCount('template_surat', 30);
        $this->assertSame(29, TemplateSurat::query()->where('status_aktif', true)->count());
        $this->assertDatabaseHas('template_surat', ['nama_template' => 'Instruksi Kepala Kantor Wilayah', 'kode_surat' => 'OT.04', 'status_aktif' => false]);
        $this->assertDatabaseHas('pengaturan_instansi', [
            'nama_instansi' => 'Kementerian Hukum Republik Indonesia',
            'sub_instansi' => 'Kantor Wilayah Lampung',
            'kode_wilayah' => 'W.9',
            'font_dokumen' => 'Arial',
            'mode_ttd' => 'manual',
            'wajib_persetujuan_admin' => true,
        ]);
        $this->assertDatabaseHas('users', ['email' => 'admin@instansi.local', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'pegawai@instansi.local', 'role' => 'pegawai']);
    }

    public function test_role_access_control_enforced_for_admin_and_pegawai(): void
    {
        $pegawaiUser = User::query()->where('role', 'pegawai')->firstOrFail();
        $adminUser = User::query()->where('role', 'admin')->firstOrFail();

        $this->actingAs($pegawaiUser)->get('/dashboard')->assertOk();
        $this->actingAs($pegawaiUser)->get('/pedoman-hukum')->assertOk()->assertSee('Peraturan Menteri Hukum Nomor 3 Tahun 2025');
        $this->actingAs($pegawaiUser)->get('/surat/katalog')->assertOk();
        $this->actingAs($pegawaiUser)->get('/arsip')->assertOk();
        $this->actingAs($pegawaiUser)->get('/admin/pegawai')->assertForbidden();
        $this->actingAs($pegawaiUser)->get('/admin/template')->assertForbidden();
        $this->actingAs($pegawaiUser)->get('/admin/instansi')->assertForbidden();

        $this->actingAs($adminUser)->get('/admin/pegawai')->assertOk();
        $this->actingAs($adminUser)->get('/admin/template')->assertOk();
        $this->actingAs($adminUser)->get(route('admin.template.edit', TemplateSurat::query()->firstOrFail()))->assertOk()->assertSee('Kolom Isian');
        $this->actingAs($adminUser)->get('/admin/instansi')->assertOk();
    }

    public function test_surat_keputusan_number_follows_permenkum_pattern(): void
    {
        $template = TemplateSurat::query()->where('nama_template', 'Surat Keputusan (SK) Kepala Kantor Wilayah')->firstOrFail();
        $pegawai = User::query()->where('role', 'pegawai')->firstOrFail();

        $this->actingAs($pegawai)
            ->get(route('surat.preview-nomor', $template) . '?tanggal=2026-12-22')
            ->assertOk()
            ->assertJson(['nomor_surat' => 'W.9-1.OT.01.02 TAHUN 2026']);
    }

    public function test_internal_verification_mode_never_claims_certified_signature(): void
    {
        PengaturanInstansi::query()->firstOrFail()->update(['mode_ttd' => 'elektronik']);
        $template = TemplateSurat::query()->where('nama_template', 'Surat Dinas Resmi')->firstOrFail();
        $pegawai = User::query()->where('role', 'pegawai')->firstOrFail();

        $this->actingAs($pegawai)
            ->get(route('surat.create', $template))
            ->assertOk()
            ->assertSee('bukan tanda tangan elektronik tersertifikasi')
            ->assertDontSee('Balai Besar Sertifikasi Elektronik');
    }

    public function test_every_regulation_and_technical_rule_links_to_its_source(): void
    {
        $this->get('/login')->assertOk()->assertSee(config('regulasi.daftar')['permenkum-3-2025']['url']);

        $pegawai = User::query()->where('role', 'pegawai')->firstOrFail();
        $pedoman = $this->actingAs($pegawai)->get('/pedoman-hukum')->assertOk();

        foreach (config('regulasi.daftar') as $regulasi) {
            $pedoman->assertSee($regulasi['nomor'])->assertSee($regulasi['url']);
        }

        $pedoman->assertSee('Pasal 94')->assertSee('Penyusunan Dokumen Kerja Sama')->assertDontSee('kode usulan');

        // Setiap kode template aktif harus dijelaskan padanan resminya di halaman Pedoman.
        foreach (TemplateSurat::query()->where('status_aktif', true)->pluck('kode_surat')->unique() as $kode) {
            $pedoman->assertSee('data-kode="' . $kode . '"', false);
        }
    }

    private function terbitkan(string $namaTemplate, array $isian = [], string $aksi = 'simpan'): RiwayatSurat
    {
        $template = TemplateSurat::query()->where('nama_template', $namaTemplate)->firstOrFail();
        $data = collect($template->skema_form_json)->mapWithKeys(fn (array $kolom): array => [$kolom['key'] => match ($kolom['type']) {
            'date' => '2026-12-22',
            'number' => '2',
            'select' => $kolom['options'][0],
            'pegawai_multi' => Pegawai::query()->limit(2)->pluck('id')->all(),
            default => 'Isian ' . $kolom['key'],
        }])->all();

        $this->actingAs(User::query()->where('role', 'admin')->firstOrFail())->post(route('surat.store', $template), [
            'tanggal_surat' => '2026-12-22',
            'ukuran_kertas' => 'A4',
            'aksi_export' => $aksi,
            'data' => [...$data, ...$isian],
        ])->assertSessionHasNoErrors();

        return RiwayatSurat::query()->latest('id')->firstOrFail();
    }

    public function test_every_template_field_is_used_and_every_placeholder_has_a_field(): void
    {
        $sistem = array_column(app(TemplateSuratService::class)->systemPlaceholders(), 'key');

        foreach (TemplateSurat::all() as $template) {
            preg_match_all('/\{\{(\w+)\}\}/', $template->isi_template_html, $cocok);
            $kolom = array_column($template->skema_form_json, 'key');
            $this->assertSame([], array_values(array_diff($cocok[1], $kolom, $sistem)), $template->nama_template);
            $this->assertSame([], array_values(array_diff($kolom, $cocok[1], ['tembusan'])), $template->nama_template);
        }
    }

    public function test_surat_edaran_uses_bookman_and_regulation_layout(): void
    {
        PengaturanInstansi::query()->firstOrFail()->update(['nama_penandatangan' => 'Budi Contoh', 'nip_penandatangan' => '198001012005011001']);
        $surat = $this->terbitkan('Surat Edaran (SE)', ['tembusan' => "1. Sekretaris Jenderal\nKepala Biro Hukum"]);

        $this->assertSame('W.9-1.UM.01.01 TAHUN 2026', $surat->nomor_surat);
        $this->get(route('arsip.print', $surat))
            ->assertOk()
            ->assertSee("font-family: 'Bookman Old Style'", false)
            ->assertSeeInOrder(['Ditetapkan di Bandar Lampung', 'pada tanggal 22 Desember 2026', 'KEPALA KANTOR WILAYAH,', 'BUDI CONTOH', 'Tembusan:', '<li>Sekretaris Jenderal</li>', '<li>Kepala Biro Hukum</li>'], false)
            ->assertDontSee('198001012005011001');
    }

    public function test_letter_opening_and_closing_follow_the_naskah_type(): void
    {
        $tugas = $this->terbitkan('Surat Tugas');
        $this->get(route('arsip.print', $tugas))
            ->assertSee('Arial', false)
            ->assertSeeInOrder(['SURAT TUGAS', 'MENUGASKAN:', 'Pangkat/Gol', 'Bandar Lampung, 22 Desember 2026'])
            ->assertDontSee('Ditetapkan di');

        $dinas = $this->terbitkan('Surat Dinas Resmi');
        $this->get(route('arsip.print', $dinas))->assertDontSee('Bandar Lampung, 22 Desember 2026');

        $pengantar = $this->terbitkan('Surat Pengantar Dokumen / Berkas');
        $this->get(route('arsip.print', $pengantar))->assertSeeInOrder(['Diterima tanggal', 'Penerima', 'Pengirim']);
    }

    public function test_templates_sharing_a_code_share_one_number_sequence(): void
    {
        $dinas = TemplateSurat::query()->where('nama_template', 'Surat Dinas Resmi')->firstOrFail();
        $nota = TemplateSurat::query()->where('nama_template', 'Nota Dinas Internal')->firstOrFail();
        $admin = User::query()->where('role', 'admin')->firstOrFail();

        RiwayatSurat::query()->create([
            'nomor_surat' => 'W.9-UM.01.01-1',
            'nomor_urut' => 1,
            'kode_surat' => 'UM.01.01',
            'bulan_surat' => 12,
            'tahun_surat' => 2026,
            'template_id' => $dinas->id,
            'user_id' => $admin->id,
            'data_input_json' => [],
            'hasil_html' => '<p>Uji</p>',
            'tanggal_surat' => '2026-12-22',
            'status_surat' => RiwayatSurat::STATUS_DISETUJUI,
        ]);

        $this->actingAs($admin)
            ->get(route('surat.preview-nomor', $nota) . '?tanggal=2026-12-22')
            ->assertOk()
            ->assertJson(['nomor_surat' => 'W.9-UM.01.01-2']);
    }

    public function test_pedoman_lists_current_regulations(): void
    {
        $pegawai = User::query()->where('role', 'pegawai')->firstOrFail();

        $this->actingAs($pegawai)
            ->get('/pedoman-hukum')
            ->assertOk()
            ->assertSee('Peraturan Menteri Hukum Nomor 16 Tahun 2026')
            ->assertSee('Keputusan Menteri PANRB Nomor 679 Tahun 2020')
            ->assertSee('https://peraturan.bpk.go.id/Details/359713/permenkum-no-16-tahun-2026')
            ->assertDontSee('Organisasi dan Tata Kerja Kantor Wilayah Kementerian Hukum');
    }

    public function test_admin_can_update_instansi_and_manage_pegawai_and_template(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->put('/admin/instansi', [
            'nama_instansi' => 'KEMENTERIAN HUKUM REPUBLIK INDONESIA',
            'sub_instansi' => 'KANTOR WILAYAH LAMPUNG',
            'alamat' => 'Jl. R.W. Monginsidi No. 184, Teluk Betung Utara, Bandar Lampung 35215',
            'kontak' => 'Telepon (0721) 474813 | Laman: lampung.kemenkum.go.id',
            'kota_instansi' => 'Bandar Lampung',
            'ukuran_kertas' => 'F4',
            'kode_wilayah' => 'W.9',
            'font_dokumen' => 'Arial',
            'format_nomor_default' => '{{kode_wilayah}}-{{kode_surat}}-{{nomor_urut}}',
            'nama_penandatangan' => 'Santosa, S.H., M.H.',
            'nip_penandatangan' => '197001011995031001',
            'jabatan_penandatangan' => 'Kepala Kantor Wilayah',
            'mode_ttd' => 'elektronik',
            'wajib_persetujuan_admin' => 1,
        ])->assertRedirect(route('admin.instansi.edit'));

        $this->assertDatabaseHas('pengaturan_instansi', [
            'kota_instansi' => 'Bandar Lampung',
            'ukuran_kertas' => 'F4',
            'kode_wilayah' => 'W.9',
            'mode_ttd' => 'elektronik',
        ]);

        $this->actingAs($admin)->post('/admin/pegawai', [
            'nip' => '199901012024011001',
            'nama' => 'Fajar Ramadhan, S.H.',
            'pangkat_golongan' => 'Penata Muda (III/a)',
            'jabatan' => 'Analis Hukum',
            'unit_kerja' => 'Divisi Pelayanan Hukum',
            'status_aktif' => 1,
        ])->assertRedirect(route('admin.pegawai.index'));

        $this->assertDatabaseHas('pegawai', ['nip' => '199901012024011001']);

        $schema = json_encode([
            ['key' => 'nama', 'label' => 'Nama', 'type' => 'text', 'required' => true, 'autofill' => 'nama'],
            ['key' => 'agenda', 'label' => 'Agenda Rapat', 'type' => 'textarea', 'required' => true],
        ]);

        $this->actingAs($admin)->post('/admin/template', [
            'kode_surat' => 'UM.01.01',
            'nama_template' => 'Surat Undangan Rapat',
            'kategori' => 'Korespondensi',
            'deskripsi' => 'Undangan rapat internal Kanwil',
            'isi_template_html' => '<p>Nomor: {{nomor_surat}}</p><p>Yth. {{nama}}, agenda: {{agenda}}</p>',
            'skema_form_json' => $schema,
            'tampilkan_kop' => 1,
            'tampilkan_ttd' => 1,
            'status_aktif' => 1,
            'urutan' => 7,
        ])->assertRedirect(route('admin.template.index'));

        $this->assertDatabaseHas('template_surat', ['nama_template' => 'Surat Undangan Rapat', 'kode_surat' => 'UM.01.01', 'status_aktif' => true]);
    }

    public function test_approval_workflow_locks_export_until_admin_approves_then_enables_print_pdf_docx(): void
    {
        $pegawaiUser = User::query()->where('role', 'pegawai')->firstOrFail();
        $adminUser = User::query()->where('role', 'admin')->firstOrFail();
        $sptTemplate = TemplateSurat::query()->where('nama_template', 'Surat Tugas')->firstOrFail();
        $pegawaiIds = Pegawai::query()->orderBy('id')->limit(2)->pluck('id')->all();

        $response1 = $this->actingAs($pegawaiUser)->post(route('surat.store', $sptTemplate), [
            'tanggal_surat' => '2026-12-22',
            'ukuran_kertas' => 'A4',
            'aksi_export' => 'simpan',
            'data' => [
                'menimbang' => 'Bahwa dalam rangka rapat koordinasi layanan hukum, perlu menugaskan pegawai Kanwil Kementerian Hukum Lampung',
                'dasar_penugasan' => 'Surat Sekretaris Jenderal Kementerian Hukum Nomor SEK-UM.01.01-120',
                'daftar_pegawai' => $pegawaiIds,
                'maksud_tugas' => 'Menghadiri rapat sinkronisasi layanan AHU dan Kekayaan Intelektual',
                'tujuan_lokasi' => 'Bandar Lampung',
                'tanggal_mulai' => '2026-12-23',
                'tanggal_selesai' => '2026-12-24',
                'beban_anggaran' => 'DIPA Kantor Wilayah Kementerian Hukum Lampung Tahun Anggaran Berjalan',
            ],
        ]);

        $riwayat1 = RiwayatSurat::query()->firstOrFail();
        $response1->assertRedirect(route('arsip.show', $riwayat1));
        $this->assertSame(RiwayatSurat::STATUS_MENUNGGU, $riwayat1->status_surat);
        $this->assertStringStartsWith('PENGAJUAN-UM.01.01-', $riwayat1->nomor_surat);

        $this->actingAs($pegawaiUser)->get(route('arsip.print', $riwayat1))->assertForbidden();
        $this->actingAs($pegawaiUser)->get(route('arsip.pdf', $riwayat1))->assertForbidden();
        $this->actingAs($pegawaiUser)->get(route('arsip.docx', $riwayat1))->assertForbidden();
        $this->actingAs($pegawaiUser)->post(route('admin.persetujuan.approve', $riwayat1))->assertForbidden();

        $this->actingAs($adminUser)->post(route('admin.persetujuan.approve', $riwayat1), [
            'catatan_persetujuan' => 'Diverifikasi Bagian Tata Usaha dan Umum',
        ])->assertRedirect(route('arsip.show', $riwayat1));

        $riwayat1->refresh();
        $this->assertSame(RiwayatSurat::STATUS_DISETUJUI, $riwayat1->status_surat);
        $this->assertSame('W.9-UM.01.01-1', $riwayat1->nomor_surat);
        $this->assertSame($adminUser->id, $riwayat1->disetujui_oleh);
        $this->assertNotNull($riwayat1->disetujui_pada);
        $this->assertStringContainsString('W.9-UM.01.01-1', $riwayat1->hasil_html);

        $this->actingAs($pegawaiUser)
            ->get(route('arsip.print', $riwayat1))
            ->assertOk()
            ->assertSee('W.9-UM.01.01-1')
            ->assertDontSee('Ditandatangani secara elektronik');

        $pdfResponse = $this->actingAs($pegawaiUser)->get(route('arsip.pdf', $riwayat1));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', (string) $pdfResponse->getContent());

        $docxResponse = $this->actingAs($pegawaiUser)->get(route('arsip.docx', $riwayat1));
        $docxResponse->assertOk();
        $this->assertStringContainsString('wordprocessingml.document', (string) $docxResponse->headers->get('content-type'));
        $docxPath = $docxResponse->getFile()->getPathname();
        $bytes = file_get_contents($docxPath);
        @unlink($docxPath);
        $this->assertIsString($bytes);
        $this->assertStringStartsWith('PK', $bytes);

        $this->actingAs($pegawaiUser)
            ->get(route('surat.create', ['template' => $sptTemplate->id, 'duplikat' => $riwayat1->id]))
            ->assertOk()
            ->assertSee('W.9-UM.01.01-1');
    }

    public function test_admin_can_reject_submission_and_create_direct_approved_letter(): void
    {
        $pegawaiUser = User::query()->where('role', 'pegawai')->firstOrFail();
        $adminUser = User::query()->where('role', 'admin')->firstOrFail();
        $sptTemplate = TemplateSurat::query()->where('nama_template', 'Surat Tugas')->firstOrFail();
        $pegawaiId = Pegawai::query()->orderBy('id')->value('id');

        $this->actingAs($pegawaiUser)->post(route('surat.store', $sptTemplate), [
            'tanggal_surat' => '2026-12-22',
            'ukuran_kertas' => 'A4',
            'aksi_export' => 'simpan',
            'data' => [
                'menimbang' => 'Pengajuan belum lengkap',
                'dasar_penugasan' => 'Belum ada nomor surat dasar',
                'daftar_pegawai' => [$pegawaiId],
                'maksud_tugas' => 'Koordinasi',
                'tujuan_lokasi' => 'Bandar Lampung',
                'tanggal_mulai' => '2026-12-23',
                'tanggal_selesai' => '2026-12-23',
                'beban_anggaran' => 'DIPA Kantor Wilayah Kementerian Hukum Lampung Tahun Anggaran Berjalan',
            ],
        ]);

        $pending = RiwayatSurat::query()->firstOrFail();

        $this->actingAs($adminUser)->post(route('admin.persetujuan.reject', $pending), [
            'alasan_penolakan' => 'Lengkapi nomor surat dasar penugasan.',
        ])->assertRedirect(route('arsip.show', $pending));

        $pending->refresh();
        $this->assertSame(RiwayatSurat::STATUS_DITOLAK, $pending->status_surat);
        $this->assertSame('Lengkapi nomor surat dasar penugasan.', $pending->catatan_persetujuan);
        $this->actingAs($pegawaiUser)->get(route('arsip.print', $pending))->assertForbidden();

        $this->actingAs($adminUser)->post(route('surat.store', $sptTemplate), [
            'tanggal_surat' => '2026-12-22',
            'ukuran_kertas' => 'F4',
            'nomor_surat_manual' => 'W.9-UM.01.01-099',
            'aksi_export' => 'print',
            'data' => [
                'menimbang' => 'Bahwa diperlukan monitoring pelayanan hukum wilayah',
                'dasar_penugasan' => 'Disposisi Kepala Kantor Wilayah',
                'daftar_pegawai' => [$pegawaiId],
                'maksud_tugas' => 'Monitoring layanan AHU kabupaten/kota',
                'tujuan_lokasi' => 'Lampung Selatan',
                'tanggal_mulai' => '2026-12-25',
                'tanggal_selesai' => '2026-12-25',
                'beban_anggaran' => 'DIPA Kantor Wilayah Kementerian Hukum Lampung Tahun Anggaran Berjalan',
            ],
        ])->assertRedirect();

        $adminRiwayat = RiwayatSurat::query()->where('nomor_surat', 'W.9-UM.01.01-099')->firstOrFail();
        $this->assertSame(RiwayatSurat::STATUS_DISETUJUI, $adminRiwayat->status_surat);
        $this->actingAs($pegawaiUser)->get(route('arsip.show', $adminRiwayat))->assertForbidden();
        $this->actingAs($adminUser)->get(route('arsip.print', $adminRiwayat))->assertOk();
    }

    public function test_publish_and_download_lands_on_the_archive_page_and_starts_the_download(): void
    {
        $surat = $this->terbitkan('Surat Edaran (SE)', [], 'pdf');

        $this->get(route('arsip.show', $surat))
            ->assertOk()
            ->assertSee('Unduhan PDF dimulai otomatis.')
            ->assertSee('data-unduh-otomatis', false);
        $this->get(route('arsip.show', $surat))->assertDontSee('data-unduh-otomatis', false);
    }

    public function test_form_sent_by_the_page_script_receives_the_destination_instead_of_a_redirect(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();
        $pegawai = Pegawai::query()->firstOrFail();
        $formulir = route('admin.pegawai.edit', $pegawai);

        $this->actingAs($admin)
            ->from($formulir)
            ->put(route('admin.pegawai.update', $pegawai), ['nama' => ''], ['X-Navigasi' => '1', 'Accept' => 'text/html'])
            ->assertOk()
            ->assertHeader('X-Navigasi', '1')
            ->assertExactJson(['tujuan' => $formulir]);
        $this->get($formulir)->assertSee('Belum tersimpan. Perbaiki dulu:');

        $this->post(route('logout'), [], ['X-Navigasi' => '1', 'Accept' => 'text/html'])
            ->assertExactJson(['tujuan' => route('login')]);
        $this->assertGuest();
    }
}
