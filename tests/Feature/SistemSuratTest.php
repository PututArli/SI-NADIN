<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Models\User;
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
        $this->assertDatabaseHas('pengaturan_instansi', [
            'nama_instansi' => 'KEMENTERIAN HUKUM REPUBLIK INDONESIA',
            'sub_instansi' => 'KANTOR WILAYAH LAMPUNG',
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
        $this->actingAs($pegawaiUser)->get('/surat/katalog')->assertOk();
        $this->actingAs($pegawaiUser)->get('/arsip')->assertOk();
        $this->actingAs($pegawaiUser)->get('/admin/pegawai')->assertForbidden();
        $this->actingAs($pegawaiUser)->get('/admin/template')->assertForbidden();
        $this->actingAs($pegawaiUser)->get('/admin/instansi')->assertForbidden();

        $this->actingAs($adminUser)->get('/admin/pegawai')->assertOk();
        $this->actingAs($adminUser)->get('/admin/template')->assertOk();
        $this->actingAs($adminUser)->get('/admin/template/1/edit')->assertOk()->assertSee('Pratinjau Langsung');
        $this->actingAs($adminUser)->get('/admin/instansi')->assertOk();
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
            'kode_surat' => 'UM.03.01',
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

        $this->assertDatabaseHas('template_surat', ['kode_surat' => 'UM.03.01', 'status_aktif' => true]);
    }

    public function test_approval_workflow_locks_export_until_admin_approves_then_enables_print_pdf_docx(): void
    {
        $pegawaiUser = User::query()->where('role', 'pegawai')->firstOrFail();
        $adminUser = User::query()->where('role', 'admin')->firstOrFail();
        $sptTemplate = TemplateSurat::query()->where('kode_surat', 'UM.01.01')->firstOrFail();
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
        $this->assertSame('W.9-UM.01.01-001', $riwayat1->nomor_surat);
        $this->assertSame($adminUser->id, $riwayat1->disetujui_oleh);
        $this->assertNotNull($riwayat1->disetujui_pada);
        $this->assertStringContainsString('W.9-UM.01.01-001', $riwayat1->hasil_html);

        $this->actingAs($pegawaiUser)
            ->get(route('arsip.print', $riwayat1))
            ->assertOk()
            ->assertSee('W.9-UM.01.01-001')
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
            ->assertSee('W.9-UM.01.01-001');
    }

    public function test_admin_can_reject_submission_and_create_direct_approved_letter(): void
    {
        $pegawaiUser = User::query()->where('role', 'pegawai')->firstOrFail();
        $adminUser = User::query()->where('role', 'admin')->firstOrFail();
        $sptTemplate = TemplateSurat::query()->where('kode_surat', 'UM.01.01')->firstOrFail();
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
            'catatan_persetujuan' => 'Lengkapi nomor surat dasar penugasan.',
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
}
