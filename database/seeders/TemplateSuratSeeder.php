<?php

namespace Database\Seeders;

use App\Models\TemplateSurat;
use Illuminate\Database\Seeder;

class TemplateSuratSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'kode_surat' => 'UM.01.01',
                'nama_template' => 'Surat Tugas',
                'kategori' => 'Penugasan & Arahan',
                'jenis_naskah' => 'penugasan',
                'deskripsi' => 'Naskah dinas penugasan resmi Kanwil Kementerian Hukum Lampung sesuai Permenkum Nomor 3 Tahun 2025 (mendukung satu atau banyak pegawai).',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 1,
                'skema_form_json' => [
                    ['key' => 'menimbang', 'label' => 'Menimbang', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Bahwa dalam rangka pelaksanaan kegiatan..., perlu menugaskan pegawai di lingkungan Kantor Wilayah Kementerian Hukum Lampung'],
                    ['key' => 'dasar_penugasan', 'label' => 'Dasar Penugasan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Surat Sekretaris Jenderal Kementerian Hukum Nomor ... tanggal ... tentang ...'],
                    ['key' => 'daftar_pegawai', 'label' => 'Daftar Pegawai yang Ditugaskan', 'type' => 'pegawai_multi', 'required' => true],
                    ['key' => 'maksud_tugas', 'label' => 'Maksud dan Tujuan Tugas', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Mengikuti rapat koordinasi / melakukan pendampingan layanan hukum'],
                    ['key' => 'tujuan_lokasi', 'label' => 'Tempat Pelaksanaan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Hotel Novotel Lampung, Bandar Lampung'],
                    ['key' => 'tanggal_mulai', 'label' => 'Tanggal Mulai Tugas', 'type' => 'date', 'required' => true],
                    ['key' => 'tanggal_selesai', 'label' => 'Tanggal Selesai Tugas', 'type' => 'date', 'required' => true],
                    [
                        'key' => 'beban_anggaran',
                        'label' => 'Pembebanan Anggaran',
                        'type' => 'select',
                        'required' => true,
                        'options' => [
                            'DIPA Kantor Wilayah Kementerian Hukum Lampung Tahun Anggaran Berjalan',
                            'DIPA Unit Utama Penyelenggara Kementerian Hukum RI',
                            'Ditanggung Panitia Penyelenggara',
                            'Tanpa Beban Anggaran Perjalanan Dinas',
                        ],
                    ],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">SURAT TUGAS</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>
<p style="text-align: center; text-transform: uppercase; margin: 14px 0;">{{jabatan_penandatangan}},</p>
<table class="surat-bagian-table">
    <tr>
        <td style="width: 19%;">Menimbang</td>
        <td style="width: 3%;">:</td>
        <td style="text-align: justify;">{{menimbang}}</td>
    </tr>
    <tr>
        <td style="padding-top: 8px; width: 19%;">Dasar</td>
        <td style="padding-top: 8px; width: 3%;">:</td>
        <td style="padding-top: 8px; text-align: justify;">{{dasar_penugasan}}</td>
    </tr>
</table>
<p style="text-align: center; margin: 14px 0 10px 0;">MENUGASKAN:</p>
<table class="surat-bagian-table">
    <tr>
        <td style="width: 19%;">Kepada</td>
        <td style="width: 3%;">:</td>
        <td style="text-align: justify;">{{daftar_pegawai}}</td>
    </tr>
    <tr>
        <td style="padding-top: 8px; width: 19%;">Untuk</td>
        <td style="padding-top: 8px; width: 3%;">:</td>
        <td style="padding-top: 8px; text-align: justify;">
            <ol>
                <li>Melaksanakan tugas kedinasan: {{maksud_tugas}}.</li>
                <li>Pelaksanaan tugas bertempat di {{tujuan_lokasi}} pada tanggal {{tanggal_mulai}} sampai dengan {{tanggal_selesai}}.</li>
                <li>Segala biaya yang timbul akibat pelaksanaan tugas ini dibebankan pada {{beban_anggaran}}.</li>
                <li>Melaksanakan tugas ini dengan penuh tanggung jawab dan menyampaikan laporan hasil pelaksanaan tugas kepada Kepala Kantor Wilayah setelah selesai bertugas.</li>
            </ol>
        </td>
    </tr>
</table>
HTML,
            ],
            [
                'kode_surat' => 'KP.04.02',
                'nama_template' => 'Surat Perintah Pelaksana Harian (Plh.) / Pelaksana Tugas (Plt.)',
                'kategori' => 'Penugasan & Arahan',
                'jenis_naskah' => 'penugasan',
                'deskripsi' => 'Penunjukan sementara pejabat sebagai Pelaksana Harian (Plh.) atau Pelaksana Tugas (Plt.) saat pejabat definitif berhalangan sementara atau kosong.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 2,
                'skema_form_json' => [
                    [
                        'key' => 'jenis_penunjukan',
                        'label' => 'Jenis Penunjukan',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['Pelaksana Harian (Plh.)', 'Pelaksana Tugas (Plt.)'],
                    ],
                    ['key' => 'menimbang', 'label' => 'Menimbang', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Bahwa untuk kelancaran pelaksanaan tugas selama pejabat definitif berhalangan, perlu menunjuk pelaksana harian/pelaksana tugas'],
                    ['key' => 'dasar_penunjukan', 'label' => 'Dasar Penunjukan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Surat izin cuti / surat tugas pejabat definitif atau kekosongan jabatan struktural'],
                    ['key' => 'nama', 'label' => 'Nama Pegawai yang Ditunjuk', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama lengkap pegawai'],
                    ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'Nomor Induk Pegawai'],
                    ['key' => 'pangkat_golongan', 'label' => 'Pangkat / Golongan', 'type' => 'text', 'required' => true, 'autofill' => 'pangkat_golongan', 'placeholder' => 'Pangkat dan golongan'],
                    ['key' => 'jabatan', 'label' => 'Jabatan Definitif', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan saat ini'],
                    ['key' => 'jabatan_dirangkap', 'label' => 'Jabatan yang Dirangkap', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Kepala Bagian Tata Usaha dan Umum'],
                    ['key' => 'tanggal_mulai', 'label' => 'Berlaku Mulai Tanggal', 'type' => 'date', 'required' => true],
                    ['key' => 'tanggal_selesai', 'label' => 'Berlaku Sampai Tanggal', 'type' => 'date', 'required' => true],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">SURAT PERINTAH</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<p style="text-align: center; text-transform: uppercase; margin: 14px 0;">{{jabatan_penandatangan}},</p>

<table class="surat-bagian-table">
    <tr>
        <td style="width: 19%;">Menimbang</td>
        <td style="width: 3%;">:</td>
        <td style="text-align: justify;">{{menimbang}}</td>
    </tr>
    <tr>
        <td style="padding-top: 8px; width: 19%;">Dasar</td>
        <td style="padding-top: 8px; width: 3%;">:</td>
        <td style="padding-top: 8px; text-align: justify;">{{dasar_penunjukan}}</td>
    </tr>
</table>

<p style="text-align: center; margin: 14px 0 10px 0;">MEMERINTAHKAN:</p>

<table class="surat-bagian-table">
    <tr>
        <td style="width: 19%; vertical-align: top;">Kepada</td>
        <td style="width: 3%; vertical-align: top;">:</td>
        <td>
            <table class="surat-identitas-table">
                <tr>
                    <td style="width: 32%;">Nama</td>
                    <td style="width: 4%;">:</td>
                    <td>{{nama}}</td>
                </tr>
                <tr>
                    <td>NIP</td>
                    <td>:</td>
                    <td>{{nip}}</td>
                </tr>
                <tr>
                    <td>Pangkat/Gol</td>
                    <td>:</td>
                    <td>{{pangkat_golongan}}</td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>{{jabatan}}</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="vertical-align: top; padding-top: 10px;">Untuk</td>
        <td style="vertical-align: top; padding-top: 10px;">:</td>
        <td style="text-align: justify; padding-top: 10px;">
            <ol>
                <li>Terhitung mulai tanggal {{tanggal_mulai}} sampai dengan {{tanggal_selesai}}, di samping jabatannya sebagai {{jabatan}}, juga melaksanakan tugas sebagai {{jenis_penunjukan}} {{jabatan_dirangkap}} pada {{sub_instansi}}.</li>
                <li>Melaksanakan perintah ini dengan saksama dan penuh tanggung jawab sesuai ketentuan peraturan perundang-undangan yang berlaku.</li>
                <li>Melaporkan pelaksanaan tugas secara tertulis kepada Kepala Kantor Wilayah setelah masa penugasan berakhir.</li>
            </ol>
        </td>
    </tr>
</table>
HTML,
            ],
            [
                'kode_surat' => 'OT.01.02',
                'nama_template' => 'Surat Keputusan (SK) Kepala Kantor Wilayah',
                'kategori' => 'Penugasan & Arahan',
                'jenis_naskah' => 'penetapan',
                'deskripsi' => 'Naskah dinas penetapan resmi seperti pembentukan tim kerja, panitia kegiatan, atau kelompok kerja di lingkungan Kanwil Kementerian Hukum Lampung.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'format_nomor_override' => '{{kode_wilayah}}-{{nomor_urut}}.{{kode_surat}} TAHUN {{tahun}}',
                'status_aktif' => true,
                'urutan' => 3,
                'skema_form_json' => [
                    ['key' => 'tentang', 'label' => 'Tentang (Judul Keputusan)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: PEMBENTUKAN TIM PENYELENGGARA KEGIATAN HARMONISASI HUKUM'],
                    ['key' => 'menimbang', 'label' => 'Konsiderans Menimbang', 'type' => 'textarea', 'required' => true, 'placeholder' => 'a. bahwa dalam rangka ...; b. bahwa berdasarkan pertimbangan sebagaimana dimaksud pada huruf a ...'],
                    ['key' => 'mengingat', 'label' => 'Dasar Hukum Mengingat', 'type' => 'textarea', 'required' => true, 'placeholder' => '1. Undang-Undang Nomor ...; 2. Peraturan Menteri Hukum Nomor 16 Tahun 2026 tentang Organisasi dan Tata Kerja di Lingkungan Kementerian Hukum'],
                    ['key' => 'diktum_kesatu', 'label' => 'Diktum KESATU', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Membentuk Tim Kerja ... dengan susunan keanggotaan sebagaimana tercantum dalam lampiran keputusan ini.'],
                    ['key' => 'diktum_kedua', 'label' => 'Diktum KEDUA (Tugas & Tanggung Jawab)', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Tim sebagaimana dimaksud dalam Diktum KESATU bertugas merencanakan, melaksanakan, dan melaporkan kegiatan kepada Kepala Kantor Wilayah.'],
                    ['key' => 'diktum_ketiga', 'label' => 'Diktum KETIGA (Anggaran / Masa Berlaku)', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Segala biaya yang timbul akibat pelaksanaan keputusan ini dibebankan pada DIPA Kantor Wilayah Kementerian Hukum Lampung Tahun Anggaran Berjalan.'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">KEPUTUSAN KEPALA KANTOR WILAYAH KEMENTERIAN HUKUM LAMPUNG</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
    <p style="margin: 10px 0 4px 0;">TENTANG</p>
    <p style="margin: 0; text-transform: uppercase;">{{tentang}}</p>
    <p style="margin: 12px 0 6px 0;">KEPALA KANTOR WILAYAH KEMENTERIAN HUKUM LAMPUNG,</p>
</div>

<table class="surat-bagian-table">
    <tr>
        <td style="width: 19%; vertical-align: top;">Menimbang</td>
        <td style="width: 3%; vertical-align: top;">:</td>
        <td style="text-align: justify;">{{menimbang}}</td>
    </tr>
    <tr>
        <td style="vertical-align: top; padding-top: 8px;">Mengingat</td>
        <td style="vertical-align: top; padding-top: 8px;">:</td>
        <td style="text-align: justify; padding-top: 8px;">{{mengingat}}</td>
    </tr>
</table>

<p style="text-align: center; margin: 14px 0 10px 0;">MEMUTUSKAN:</p>

<table class="surat-bagian-table">
    <tr>
        <td style="width: 19%; vertical-align: top;">Menetapkan</td>
        <td style="width: 3%; vertical-align: top;">:</td>
        <td style="text-align: justify;">KEPUTUSAN KEPALA KANTOR WILAYAH KEMENTERIAN HUKUM LAMPUNG TENTANG <span style="text-transform: uppercase;">{{tentang}}</span>.</td>
    </tr>
    <tr>
        <td style="vertical-align: top; padding-top: 8px;">KESATU</td>
        <td style="vertical-align: top; padding-top: 8px;">:</td>
        <td style="text-align: justify; padding-top: 8px;">{{diktum_kesatu}}</td>
    </tr>
    <tr>
        <td style="vertical-align: top; padding-top: 8px;">KEDUA</td>
        <td style="vertical-align: top; padding-top: 8px;">:</td>
        <td style="text-align: justify; padding-top: 8px;">{{diktum_kedua}}</td>
    </tr>
    <tr>
        <td style="vertical-align: top; padding-top: 8px;">KETIGA</td>
        <td style="vertical-align: top; padding-top: 8px;">:</td>
        <td style="text-align: justify; padding-top: 8px;">{{diktum_ketiga}}</td>
    </tr>
    <tr>
        <td style="vertical-align: top; padding-top: 8px;">KEEMPAT</td>
        <td style="vertical-align: top; padding-top: 8px;">:</td>
        <td style="text-align: justify; padding-top: 8px;">Keputusan ini mulai berlaku sejak tanggal ditetapkan, dengan ketentuan apabila di kemudian hari terdapat kekeliruan akan dilakukan perbaikan sebagaimana mestinya.</td>
    </tr>
</table>
HTML,
            ],
            [
                'kode_surat' => 'UM.01.01',
                'nama_template' => 'Surat Edaran (SE)',
                'kategori' => 'Penugasan & Arahan',
                'jenis_naskah' => 'pengaturan',
                'deskripsi' => 'Naskah dinas arahan berisi pemberitahuan, petunjuk teknis, atau pedoman kerja untuk seluruh jajaran Kanwil Kementerian Hukum Lampung.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 4,
                'format_nomor_override' => '{{kode_wilayah}}-{{nomor_urut}}.{{kode_surat}} TAHUN {{tahun}}',
                'skema_form_json' => [
                    ['key' => 'sasaran_edaran', 'label' => 'Yth. (Sasaran Edaran)', 'type' => 'textarea', 'required' => true, 'placeholder' => '1. Kepala Divisi di lingkungan Kantor Wilayah Kementerian Hukum Lampung\n2. Seluruh Pejabat Fungsional dan Pelaksana'],
                    ['key' => 'tentang', 'label' => 'Tentang (Judul Surat Edaran)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: DISIPLIN JAM KERJA DAN PENGGUNAAN PAKAIAN DINAS PEGAWAI'],
                    ['key' => 'latar_belakang', 'label' => '1. Latar Belakang', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan alasan dan pertimbangan diterbitkannya surat edaran'],
                    ['key' => 'maksud_tujuan', 'label' => '2. Maksud dan Tujuan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan maksud serta tujuan pelaksanaan pedoman edaran'],
                    ['key' => 'ruang_lingkup', 'label' => '3. Ruang Lingkup', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Berlaku bagi seluruh satuan kerja / pegawai di lingkungan Kanwil Kementerian Hukum Lampung'],
                    ['key' => 'dasar_hukum', 'label' => '4. Dasar', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Peraturan perundang-undangan atau surat edaran pusat yang menjadi dasar'],
                    ['key' => 'isi_edaran', 'label' => '5. Isi Edaran / Ketentuan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Tuliskan butir arahan atau ketentuan yang wajib dilaksanakan'],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<p style="margin-bottom: 14px;">Yth. {{sasaran_edaran}}</p>

<div class="surat-judul-tengah">
    <p class="surat-judul-utama">SURAT EDARAN</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
    <p style="margin: 10px 0 4px 0;">TENTANG</p>
    <p style="margin: 0; text-transform: uppercase;">{{tentang}}</p>
</div>

<ol>
    <li style="margin-bottom: 8px; text-align: justify;">Latar Belakang<br>{{latar_belakang}}</li>
    <li style="margin-bottom: 8px; text-align: justify;">Maksud dan Tujuan<br>{{maksud_tujuan}}</li>
    <li style="margin-bottom: 8px; text-align: justify;">Ruang Lingkup<br>{{ruang_lingkup}}</li>
    <li style="margin-bottom: 8px; text-align: justify;">Dasar<br>{{dasar_hukum}}</li>
    <li style="margin-bottom: 8px; text-align: justify;">Isi Surat Edaran<br>{{isi_edaran}}</li>
    <li style="text-align: justify;">Penutup<br>Demikian Surat Edaran ini disampaikan untuk diketahui dan dilaksanakan dengan penuh tanggung jawab.</li>
</ol>
HTML,
            ],
            [
                'kode_surat' => 'UM.01.01',
                'nama_template' => 'Surat Dinas Resmi',
                'kategori' => 'Korespondensi',
                'jenis_naskah' => 'korespondensi',
                'deskripsi' => 'Surat dinas eksternal dan lintas instansi sesuai format Permenkum Nomor 3 Tahun 2025 (Yth. tanpa kata Kepada, sifat surat, dan tembusan).',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 5,
                'skema_form_json' => [
                    [
                        'key' => 'sifat_surat',
                        'label' => 'Sifat Surat',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['Biasa', 'Penting', 'Segera', 'Sangat Segera', 'Rahasia'],
                    ],
                    ['key' => 'lampiran', 'label' => 'Lampiran', 'type' => 'text', 'required' => true, 'placeholder' => '- atau 1 (satu) berkas'],
                    ['key' => 'hal', 'label' => 'Hal / Perihal', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Penyampaian Laporan Kinerja Triwulan'],
                    ['key' => 'tujuan_jabatan', 'label' => 'Tujuan Jabatan (tanpa kata Kepada / Bapak / Ibu)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Kepala Biro Hukum Sekretariat Daerah Provinsi Lampung'],
                    ['key' => 'tujuan_tempat', 'label' => 'Tempat Tujuan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Bandar Lampung atau Tempat'],
                    ['key' => 'isi_pembuka', 'label' => 'Paragraf Pembuka / Dasar', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Menindaklanjuti surat ... tentang ...'],
                    ['key' => 'isi_utama', 'label' => 'Isi Pokok Surat', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan maksud, jadwal, atau hal yang disampaikan'],
                    ['key' => 'isi_penutup', 'label' => 'Paragraf Penutup', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Demikian disampaikan, atas perhatian dan kerja sama yang baik diucapkan terima kasih.'],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<table class="surat-meta-table">
    <tr>
        <td style="width: 14%;">Nomor</td>
        <td style="width: 3%;">:</td>
        <td style="width: 48%;">{{nomor_surat}}</td>
        <td style="width: 35%; text-align: right;">{{tanggal_surat}}</td>
    </tr>
    <tr>
        <td>Sifat</td>
        <td>:</td>
        <td>{{sifat_surat}}</td>
        <td></td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>{{lampiran}}</td>
        <td></td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>{{hal}}</td>
        <td></td>
    </tr>
</table>

<p style="margin-top: 16px;">Yth. {{tujuan_jabatan}}<br>di {{tujuan_tempat}}</p>

<p style="margin-top: 14px; text-align: justify;">{{isi_pembuka}}</p>
<p style="text-align: justify;">{{isi_utama}}</p>
<p style="text-align: justify;">{{isi_penutup}}</p>
HTML,
            ],
            [
                'kode_surat' => 'UM.01.01',
                'nama_template' => 'Nota Dinas Internal',
                'kategori' => 'Korespondensi',
                'jenis_naskah' => 'internal',
                'deskripsi' => 'Komunikasi kedinasan internal antar divisi, bagian, atau pejabat di lingkungan Kantor Wilayah Kementerian Hukum Lampung.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 6,
                'skema_form_json' => [
                    ['key' => 'tujuan_jabatan', 'label' => 'Yth. (Pejabat Tujuan)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Kepala Kantor Wilayah'],
                    ['key' => 'dari_jabatan', 'label' => 'Dari (Jabatan Pengirim)', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Contoh: Kepala Bagian Tata Usaha dan Umum'],
                    ['key' => 'nama', 'label' => 'Nama Pengirim (tanpa gelar)', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pejabat atau pegawai pengirim'],
                    ['key' => 'hal', 'label' => 'Hal', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Laporan Kesiapan Pelaksanaan Kegiatan'],
                    ['key' => 'lampiran', 'label' => 'Lampiran', 'type' => 'text', 'required' => true, 'placeholder' => '- atau 1 (satu) berkas'],
                    ['key' => 'isi_nota', 'label' => 'Isi Nota Dinas', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Tuliskan uraian laporan, usulan, atau koordinasi internal'],
                    ['key' => 'penutup_nota', 'label' => 'Penutup', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Demikian disampaikan, atas perhatian dan arahan diucapkan terima kasih.'],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">NOTA DINAS</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<table class="surat-meta-table" style="border-bottom: 1px solid #000000; padding-bottom: 8px; margin-bottom: 14px;">
    <tr>
        <td style="width: 16%;">Yth.</td>
        <td style="width: 3%;">:</td>
        <td>{{tujuan_jabatan}}</td>
    </tr>
    <tr>
        <td>Dari</td>
        <td>:</td>
        <td>{{dari_jabatan}}</td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>{{hal}}</td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>{{lampiran}}</td>
    </tr>
    <tr>
        <td>Tanggal</td>
        <td>:</td>
        <td>{{tanggal_surat}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">{{isi_nota}}</p>
<p style="text-align: justify;">{{penutup_nota}}</p>

<div class="surat-ttd-block">
    <div class="surat-ttd-single">
        <p style="margin: 0;">{{dari_jabatan}},</p>
        <div class="surat-ttd-space"></div>
        <p style="margin: 0;">{{nama}}</p>
    </div>
</div>
HTML,
            ],
            [
                'kode_surat' => 'PR.05.05',
                'nama_template' => 'Surat Undangan Rapat / Kegiatan',
                'kategori' => 'Korespondensi',
                'jenis_naskah' => 'korespondensi',
                'deskripsi' => 'Undangan resmi rapat koordinasi, sosialisasi, upacara, atau pertemuan luring maupun daring lengkap dengan waktu, tempat, dan ketentuan pakaian.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 7,
                'skema_form_json' => [
                    [
                        'key' => 'sifat_surat',
                        'label' => 'Sifat Surat',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['Penting', 'Segera', 'Biasa', 'Sangat Segera'],
                    ],
                    ['key' => 'lampiran', 'label' => 'Lampiran', 'type' => 'text', 'required' => true, 'placeholder' => '- atau 1 (satu) lembar daftar undangan'],
                    ['key' => 'hal', 'label' => 'Hal / Nama Undangan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Undangan Rapat Koordinasi Pelayanan Hukum'],
                    ['key' => 'tujuan_undangan', 'label' => 'Yth. (Daftar / Pejabat yang Diundang)', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Contoh: Kepala Bagian Hukum Pemerintah Kabupaten/Kota se-Provinsi Lampung'],
                    ['key' => 'tujuan_tempat', 'label' => 'Tempat Tujuan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Tempat atau Bandar Lampung'],
                    ['key' => 'dasar_undangan', 'label' => 'Paragraf Pengantar Undangan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Dalam rangka meningkatkan kualitas pelayanan hukum di wilayah Provinsi Lampung, kami mengundang Saudara untuk hadir pada kegiatan yang akan dilaksanakan pada:'],
                    ['key' => 'hari_tanggal', 'label' => 'Hari / Tanggal Pelaksanaan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Kamis, 25 Desember 2026'],
                    ['key' => 'waktu_pelaksanaan', 'label' => 'Pukul / Waktu', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: 09.00 WIB s.d. selesai'],
                    ['key' => 'tempat_pelaksanaan', 'label' => 'Tempat / Tautan Rapat', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Aula Kantor Wilayah Kementerian Hukum Lampung / Zoom Meeting'],
                    ['key' => 'acara', 'label' => 'Agenda / Acara', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Rapat Koordinasi dan Evaluasi Layanan'],
                    ['key' => 'pakaian', 'label' => 'Pakaian Dinas', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: PDH / Batik Nasional'],
                    ['key' => 'narahubung', 'label' => 'Konfirmasi / Narahubung (Opsional)', 'type' => 'text', 'required' => false, 'placeholder' => 'Contoh: Bagian TU & Umum (0812-xxxx-xxxx)'],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<table class="surat-meta-table">
    <tr>
        <td style="width: 14%;">Nomor</td>
        <td style="width: 3%;">:</td>
        <td style="width: 48%;">{{nomor_surat}}</td>
        <td style="width: 35%; text-align: right;">{{tanggal_surat}}</td>
    </tr>
    <tr>
        <td>Sifat</td>
        <td>:</td>
        <td>{{sifat_surat}}</td>
        <td></td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>{{lampiran}}</td>
        <td></td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>{{hal}}</td>
        <td></td>
    </tr>
</table>

<p style="margin-top: 14px;">Yth. {{tujuan_undangan}}<br>di {{tujuan_tempat}}</p>

<p style="margin-top: 12px; text-align: justify;">{{dasar_undangan}}</p>

<table class="surat-identitas-table" style="margin-top: 10px;">
    <tr>
        <td style="width: 24%;">Hari / Tanggal</td>
        <td style="width: 3%;">:</td>
        <td>{{hari_tanggal}}</td>
    </tr>
    <tr>
        <td>Waktu</td>
        <td>:</td>
        <td>{{waktu_pelaksanaan}}</td>
    </tr>
    <tr>
        <td>Tempat</td>
        <td>:</td>
        <td>{{tempat_pelaksanaan}}</td>
    </tr>
    <tr>
        <td>Acara</td>
        <td>:</td>
        <td>{{acara}}</td>
    </tr>
    <tr>
        <td>Pakaian</td>
        <td>:</td>
        <td>{{pakaian}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">Mengingat pentingnya acara tersebut, dimohon kehadiran tepat pada waktunya. Untuk informasi dan konfirmasi kehadiran dapat menghubungi {{narahubung}}.</p>
<p style="text-align: justify;">Demikian disampaikan, atas perhatian dan kehadiran Saudara diucapkan terima kasih.</p>
HTML,
            ],
            [
                'kode_surat' => 'UM.01.01',
                'nama_template' => 'Memorandum Internal',
                'kategori' => 'Korespondensi',
                'jenis_naskah' => 'internal',
                'deskripsi' => 'Naskah dinas korespondensi internal yang bersifat mengingatkan suatu masalah, menyampaikan arahan, atau permintaan tindak lanjut cepat antar pejabat.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 8,
                'skema_form_json' => [
                    ['key' => 'tujuan_jabatan', 'label' => 'Yth. (Pejabat Tujuan)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Kepala Divisi Pelayanan Hukum'],
                    ['key' => 'dari_jabatan', 'label' => 'Dari (Jabatan Pengirim)', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan pengirim'],
                    ['key' => 'nama', 'label' => 'Nama Pengirim (tanpa gelar)', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pengirim'],
                    ['key' => 'hal', 'label' => 'Hal', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Pengingat Batas Akhir Pelaporan SKP'],
                    ['key' => 'isi_memo', 'label' => 'Isi Memorandum', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Tuliskan pokok pengingat atau tindak lanjut yang diminta'],
                    ['key' => 'batas_waktu', 'label' => 'Batas Waktu Tindak Lanjut', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Jumat, 26 Desember 2026 pukul 15.00 WIB'],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">MEMORANDUM</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<table class="surat-meta-table">
    <tr>
        <td style="width: 16%;">Yth.</td>
        <td style="width: 3%;">:</td>
        <td>{{tujuan_jabatan}}</td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>{{hal}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">{{isi_memo}}</p>
<p style="text-align: justify;">Diharapkan tindak lanjut atas hal tersebut dapat disampaikan paling lambat pada {{batas_waktu}}.</p>
<p style="text-align: justify;">Demikian disampaikan untuk menjadi perhatian dan dilaksanakan sebagaimana mestinya.</p>

<div class="surat-ttd-block">
    <div class="surat-ttd-single">
        <p style="margin: 0;">{{kota_instansi}}, {{tanggal_surat}}</p>
        <p style="margin: 2px 0 0 0;">{{dari_jabatan}},</p>
        <div class="surat-ttd-space"></div>
        <p style="margin: 0;">{{nama}}</p>
    </div>
</div>
HTML,
            ],
            [
                'kode_surat' => 'UM.01.01',
                'nama_template' => 'Surat Pengantar Dokumen / Berkas',
                'kategori' => 'Korespondensi',
                'jenis_naskah' => 'pengantar',
                'deskripsi' => 'Naskah dinas berbentuk daftar tabel untuk mengantarkan berkas, laporan, dokumen, atau barang kedinasan ke unit pusat maupun instansi lain.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 9,
                'skema_form_json' => [
                    ['key' => 'tujuan_jabatan', 'label' => 'Yth. (Pejabat Tujuan)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Kepala Biro Umum Sekretariat Jenderal Kementerian Hukum RI'],
                    ['key' => 'tujuan_tempat', 'label' => 'Tempat Tujuan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Jakarta'],
                    ['key' => 'uraian_berkas_1', 'label' => 'Uraian Naskah / Berkas Utama', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Contoh: Laporan Kinerja Instansi Pemerintah (LKjIP) Kanwil Kemenkum Lampung'],
                    ['key' => 'jumlah_berkas_1', 'label' => 'Banyaknya Berkas Utama', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: 1 (satu) berkas'],
                    ['key' => 'keterangan_berkas_1', 'label' => 'Keterangan Berkas Utama', 'type' => 'text', 'required' => true, 'placeholder' => 'Disampaikan dengan hormat untuk ditindaklanjuti'],
                    ['key' => 'uraian_berkas_2', 'label' => 'Uraian Berkas Tambahan (Opsional)', 'type' => 'text', 'required' => false, 'placeholder' => 'Kosongkan atau isi "-" jika hanya satu berkas'],
                    ['key' => 'jumlah_berkas_2', 'label' => 'Banyaknya Berkas Tambahan (Opsional)', 'type' => 'text', 'required' => false, 'placeholder' => '-'],
                    ['key' => 'keterangan_berkas_2', 'label' => 'Keterangan Berkas Tambahan (Opsional)', 'type' => 'text', 'required' => false, 'placeholder' => '-'],
                ],
                'isi_template_html' => <<<'HTML'
<p style="text-align: right; margin-bottom: 12px;">{{tanggal_surat}}</p>

<p style="margin-bottom: 14px;">Yth. {{tujuan_jabatan}}<br>di {{tujuan_tempat}}</p>

<div class="surat-judul-tengah">
    <p class="surat-judul-utama">SURAT PENGANTAR</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<table class="surat-pegawai-table">
    <thead>
        <tr>
            <th style="width: 8%;">No</th>
            <th style="width: 46%;">Jenis yang dikirim</th>
            <th style="width: 18%;">Banyaknya</th>
            <th style="width: 28%;">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="text-align: center;">1</td>
            <td>{{uraian_berkas_1}}</td>
            <td style="text-align: center;">{{jumlah_berkas_1}}</td>
            <td>{{keterangan_berkas_1}}</td>
        </tr>
        <tr>
            <td style="text-align: center;">2</td>
            <td>{{uraian_berkas_2}}</td>
            <td style="text-align: center;">{{jumlah_berkas_2}}</td>
            <td>{{keterangan_berkas_2}}</td>
        </tr>
    </tbody>
</table>
HTML,
            ],
            [
                'kode_surat' => 'KP.08.05',
                'nama_template' => 'Surat Izin Tidak Masuk Kerja',
                'kategori' => 'Kepegawaian',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Permohonan izin ketidakhadiran pegawai Kanwil Kementerian Hukum Lampung untuk keperluan mendesak, sakit, atau urusan keluarga.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 10,
                'skema_form_json' => [
                    ['key' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pegawai'],
                    ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'Nomor Induk Pegawai'],
                    ['key' => 'pangkat_golongan', 'label' => 'Pangkat / Golongan', 'type' => 'text', 'required' => true, 'autofill' => 'pangkat_golongan', 'placeholder' => 'Contoh: Penata Tingkat I (III/d)'],
                    ['key' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan pegawai'],
                    ['key' => 'unit_kerja', 'label' => 'Unit Kerja / Divisi / Bagian', 'type' => 'text', 'required' => true, 'autofill' => 'unit_kerja', 'placeholder' => 'Divisi / Bagian'],
                    [
                        'key' => 'jenis_izin',
                        'label' => 'Jenis Izin',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['Sakit', 'Keperluan Keluarga', 'Urusan Pribadi Mendesak', 'Lainnya'],
                    ],
                    ['key' => 'tanggal_mulai', 'label' => 'Tanggal Mulai Izin', 'type' => 'date', 'required' => true],
                    ['key' => 'tanggal_selesai', 'label' => 'Tanggal Selesai Izin', 'type' => 'date', 'required' => true],
                    ['key' => 'lama_hari', 'label' => 'Lama Izin (Hari Kerja)', 'type' => 'number', 'required' => true, 'placeholder' => '1'],
                    ['key' => 'alasan_izin', 'label' => 'Alasan Ketidakhadiran', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Tuliskan alasan ketidakhadiran secara jelas'],
                    ['key' => 'alamat_selama_izin', 'label' => 'Alamat Selama Izin', 'type' => 'text', 'required' => true, 'placeholder' => 'Alamat domisili atau lokasi saat izin'],
                    ['key' => 'no_hp_darurat', 'label' => 'Nomor Telepon Aktif', 'type' => 'text', 'required' => true, 'autofill' => 'telepon', 'placeholder' => '08xxxxxxxxxx'],
                ],
                'isi_template_html' => <<<'HTML'
<table class="surat-meta-table">
    <tr>
        <td style="width: 14%;">Nomor</td>
        <td style="width: 3%;">:</td>
        <td style="width: 48%;">{{nomor_surat}}</td>
        <td style="width: 35%; text-align: right;">{{tanggal_surat}}</td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>-</td>
        <td></td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>Permohonan Izin Tidak Masuk Kerja</td>
        <td></td>
    </tr>
</table>

<p style="margin-top: 14px;">Yth. {{jabatan_penandatangan}}<br>{{sub_instansi}}<br>di {{kota_instansi}}</p>

<p style="margin-top: 14px;">Dengan hormat,</p>
<p>Saya yang bertanda tangan di bawah ini:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip}}</td>
    </tr>
    <tr>
        <td>Pangkat / Golongan</td>
        <td>:</td>
        <td>{{pangkat_golongan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan}}</td>
    </tr>
    <tr>
        <td>Unit Kerja</td>
        <td>:</td>
        <td>{{unit_kerja}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">Dengan ini mengajukan permohonan izin tidak masuk kerja selama {{lama_hari}} hari kerja, terhitung mulai tanggal {{tanggal_mulai}} sampai dengan tanggal {{tanggal_selesai}}, karena {{jenis_izin}} dengan keterangan: {{alasan_izin}}.</p>

<p style="text-align: justify;">Selama menjalankan izin tersebut, saya berada di {{alamat_selama_izin}} dan dapat dihubungi melalui nomor telepon {{no_hp_darurat}}. Tugas kedinasan yang bersifat mendesak telah dikoordinasikan pada unit kerja terkait.</p>

<p style="text-align: justify;">Demikian permohonan izin ini disampaikan. Atas perhatian dan persetujuan yang diberikan, diucapkan terima kasih.</p>

<div class="surat-ttd-block">
    <table class="surat-ttd-dual">
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <p>Mengetahui / Menyetujui,<br>{{jabatan_penandatangan}}</p>
                <div class="surat-ttd-space"></div>
                <p>{{nama_penandatangan}}<br>NIP {{nip_penandatangan}}</p>
            </td>
            <td style="width: 50%; vertical-align: top; text-align: left; padding-left: 36px;">
                <p>Hormat saya,<br>Pemohon</p>
                <div class="surat-ttd-space"></div>
                <p>{{nama}}<br>NIP {{nip}}</p>
            </td>
        </tr>
    </table>
</div>
HTML,
            ],
            [
                'kode_surat' => 'KP.09.04',
                'nama_template' => 'Surat Permohonan Cuti ASN',
                'kategori' => 'Kepegawaian',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Formulir pengajuan cuti tahunan, cuti besar, cuti sakit, cuti melahirkan, cuti alasan penting, atau cuti di luar tanggungan negara.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 11,
                'skema_form_json' => [
                    ['key' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pegawai'],
                    ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'Nomor Induk Pegawai'],
                    ['key' => 'pangkat_golongan', 'label' => 'Pangkat / Golongan', 'type' => 'text', 'required' => true, 'autofill' => 'pangkat_golongan', 'placeholder' => 'Pangkat dan golongan'],
                    ['key' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan saat ini'],
                    ['key' => 'unit_kerja', 'label' => 'Unit Kerja / Divisi / Bagian', 'type' => 'text', 'required' => true, 'autofill' => 'unit_kerja', 'placeholder' => 'Unit kerja pegawai'],
                    [
                        'key' => 'jenis_cuti',
                        'label' => 'Jenis Cuti yang Diajukan',
                        'type' => 'select',
                        'required' => true,
                        'options' => [
                            'Cuti Tahunan',
                            'Cuti Besar',
                            'Cuti Sakit',
                            'Cuti Melahirkan',
                            'Cuti Karena Alasan Penting',
                            'Cuti di Luar Tanggungan Negara',
                        ],
                    ],
                    ['key' => 'lama_hari', 'label' => 'Lama Cuti (Hari Kerja)', 'type' => 'number', 'required' => true, 'placeholder' => '3'],
                    ['key' => 'tanggal_mulai', 'label' => 'Tanggal Mulai Cuti', 'type' => 'date', 'required' => true],
                    ['key' => 'tanggal_selesai', 'label' => 'Tanggal Selesai Cuti', 'type' => 'date', 'required' => true],
                    ['key' => 'alasan_cuti', 'label' => 'Alasan Cuti', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Jelaskan keperluan pengajuan cuti'],
                    ['key' => 'alamat_selama_cuti', 'label' => 'Alamat Selama Menjalankan Cuti', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Alamat lengkap selama cuti'],
                    ['key' => 'telepon_cuti', 'label' => 'Nomor Telepon Aktif', 'type' => 'text', 'required' => true, 'autofill' => 'telepon', 'placeholder' => '08xxxxxxxxxx'],
                ],
                'isi_template_html' => <<<'HTML'
<table class="surat-meta-table">
    <tr>
        <td style="width: 14%;">Nomor</td>
        <td style="width: 3%;">:</td>
        <td style="width: 48%;">{{nomor_surat}}</td>
        <td style="width: 35%; text-align: right;">{{tanggal_surat}}</td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>Permohonan {{jenis_cuti}}</td>
        <td></td>
    </tr>
</table>

<p style="margin-top: 14px;">Yth. {{jabatan_penandatangan}}<br>{{sub_instansi}}<br>di {{kota_instansi}}</p>

<p style="margin-top: 14px;">Dengan hormat,</p>
<p>Yang bertanda tangan di bawah ini:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip}}</td>
    </tr>
    <tr>
        <td>Pangkat / Golongan</td>
        <td>:</td>
        <td>{{pangkat_golongan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan}}</td>
    </tr>
    <tr>
        <td>Unit Kerja</td>
        <td>:</td>
        <td>{{unit_kerja}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">Dengan ini mengajukan permohonan {{jenis_cuti}} selama {{lama_hari}} hari kerja, terhitung mulai tanggal {{tanggal_mulai}} sampai dengan tanggal {{tanggal_selesai}}, dengan alasan: {{alasan_cuti}}.</p>

<p style="text-align: justify;">Selama menjalankan cuti, alamat saya adalah di {{alamat_selama_cuti}} dengan nomor telepon yang dapat dihubungi {{telepon_cuti}}.</p>

<p style="text-align: justify;">Demikian permohonan cuti ini diajukan untuk dapat menjadi bahan pertimbangan. Atas persetujuan yang diberikan, diucapkan terima kasih.</p>

<div class="surat-ttd-block">
    <table class="surat-ttd-dual">
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <p>Menyetujui,<br>{{jabatan_penandatangan}}</p>
                <div class="surat-ttd-space"></div>
                <p>{{nama_penandatangan}}<br>NIP {{nip_penandatangan}}</p>
            </td>
            <td style="width: 50%; vertical-align: top; text-align: left; padding-left: 36px;">
                <p>Hormat saya,<br>Pemohon</p>
                <div class="surat-ttd-space"></div>
                <p>{{nama}}<br>NIP {{nip}}</p>
            </td>
        </tr>
    </table>
</div>
HTML,
            ],
            [
                'kode_surat' => 'KP.08.01',
                'nama_template' => 'Surat Keterangan Aktif Bekerja',
                'kategori' => 'Kepegawaian',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Surat keterangan resmi Kanwil Kementerian Hukum Lampung yang menyatakan pegawai aktif bekerja untuk keperluan administrasi, studi, atau perbankan.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 12,
                'skema_form_json' => [
                    ['key' => 'nama', 'label' => 'Nama Lengkap Pegawai', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pegawai'],
                    ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'Nomor Induk Pegawai'],
                    ['key' => 'pangkat_golongan', 'label' => 'Pangkat / Golongan', 'type' => 'text', 'required' => true, 'autofill' => 'pangkat_golongan', 'placeholder' => 'Pangkat dan golongan'],
                    ['key' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan saat ini'],
                    ['key' => 'unit_kerja', 'label' => 'Unit Kerja / Divisi / Bagian', 'type' => 'text', 'required' => true, 'autofill' => 'unit_kerja', 'placeholder' => 'Unit kerja pegawai'],
                    [
                        'key' => 'status_kepegawaian',
                        'label' => 'Status Kepegawaian',
                        'type' => 'select',
                        'required' => true,
                        'options' => [
                            'Pegawai Negeri Sipil (PNS)',
                            'Pegawai Pemerintah dengan Perjanjian Kerja (PPPK)',
                            'Calon Pegawai Negeri Sipil (CPNS)',
                        ],
                    ],
                    ['key' => 'terhitung_mulai', 'label' => 'Aktif Bekerja Sejak (TMT)', 'type' => 'date', 'required' => true],
                    ['key' => 'keperluan', 'label' => 'Keperluan Surat Keterangan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Contoh: Kelengkapan persyaratan pengajuan tugas belajar / perbankan'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">SURAT KETERANGAN AKTIF BEKERJA</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<p>Yang bertanda tangan di bawah ini:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama_penandatangan}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip_penandatangan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan_penandatangan}}</td>
    </tr>
    <tr>
        <td>Instansi</td>
        <td>:</td>
        <td>{{sub_instansi}}, {{nama_instansi}}</td>
    </tr>
</table>

<p style="margin-top: 12px;">Dengan ini menerangkan bahwa:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip}}</td>
    </tr>
    <tr>
        <td>Pangkat / Golongan</td>
        <td>:</td>
        <td>{{pangkat_golongan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan}}</td>
    </tr>
    <tr>
        <td>Unit Kerja</td>
        <td>:</td>
        <td>{{unit_kerja}}</td>
    </tr>
    <tr>
        <td>Status Kepegawaian</td>
        <td>:</td>
        <td>{{status_kepegawaian}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">Adalah benar pegawai yang masih aktif bekerja pada {{sub_instansi}}, {{nama_instansi}}, terhitung mulai tanggal {{terhitung_mulai}} hingga surat keterangan ini diterbitkan, serta melaksanakan tugas kedinasan dengan baik.</p>

<p style="text-align: justify;">Surat keterangan ini dibuat untuk keperluan: {{keperluan}}.</p>

<p style="text-align: justify;">Demikian surat keterangan ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.</p>
HTML,
            ],
            [
                'kode_surat' => 'KP.12',
                'nama_template' => 'Surat Pernyataan Melaksanakan Tugas (SPMT)',
                'kategori' => 'Kepegawaian',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Pernyataan resmi Kepala Kantor Wilayah bahwa CPNS, PNS, PPPK, atau pejabat mutasi telah nyata melaksanakan tugas berdasarkan SK pengangkatan/mutasi.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 13,
                'skema_form_json' => [
                    ['key' => 'nama', 'label' => 'Nama Pegawai', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama lengkap pegawai'],
                    ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'Nomor Induk Pegawai'],
                    ['key' => 'pangkat_golongan', 'label' => 'Pangkat / Golongan', 'type' => 'text', 'required' => true, 'autofill' => 'pangkat_golongan', 'placeholder' => 'Pangkat dan golongan'],
                    ['key' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan yang diemban'],
                    ['key' => 'unit_kerja', 'label' => 'Unit Kerja Penempatan', 'type' => 'text', 'required' => true, 'autofill' => 'unit_kerja', 'placeholder' => 'Divisi / Bagian penempatan'],
                    ['key' => 'nomor_sk', 'label' => 'Nomor SK Pengangkatan / Mutasi', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: SEK-KP.03.03-123 Tahun 2026'],
                    ['key' => 'tanggal_sk', 'label' => 'Tanggal SK', 'type' => 'date', 'required' => true],
                    ['key' => 'tanggal_mulai_tugas', 'label' => 'Nyata Melaksanakan Tugas Mulai Tanggal', 'type' => 'date', 'required' => true],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">SURAT PERNYATAAN MELAKSANAKAN TUGAS</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<p>Yang bertanda tangan di bawah ini:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama_penandatangan}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip_penandatangan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan_penandatangan}}</td>
    </tr>
</table>

<p style="margin-top: 12px;">Dengan ini menyatakan dengan sesungguhnya bahwa:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip}}</td>
    </tr>
    <tr>
        <td>Pangkat / Golongan</td>
        <td>:</td>
        <td>{{pangkat_golongan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan}}</td>
    </tr>
    <tr>
        <td>Unit Kerja</td>
        <td>:</td>
        <td>{{unit_kerja}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">Berdasarkan Keputusan Nomor {{nomor_sk}} tanggal {{tanggal_sk}}, yang bersangkutan telah nyata melaksanakan tugas pada {{unit_kerja}}, {{sub_instansi}} terhitung mulai tanggal {{tanggal_mulai_tugas}}.</p>

<p style="text-align: justify;">Demikian surat pernyataan melaksanakan tugas ini dibuat dengan sesungguhnya untuk dipergunakan sebagaimana mestinya.</p>
HTML,
            ],
            [
                'kode_surat' => 'KP.08.03',
                'nama_template' => 'Surat Rekomendasi Tugas Belajar / Pengembangan Kompetensi',
                'kategori' => 'Kepegawaian',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Rekomendasi resmi pimpinan Kanwil untuk pengajuan tugas belajar, izin belajar, pelatihan, atau seleksi pengembangan kompetensi pegawai ASN.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 14,
                'skema_form_json' => [
                    ['key' => 'nama', 'label' => 'Nama Pegawai', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama lengkap pegawai'],
                    ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'Nomor Induk Pegawai'],
                    ['key' => 'pangkat_golongan', 'label' => 'Pangkat / Golongan', 'type' => 'text', 'required' => true, 'autofill' => 'pangkat_golongan', 'placeholder' => 'Pangkat dan golongan'],
                    ['key' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan saat ini'],
                    ['key' => 'unit_kerja', 'label' => 'Unit Kerja', 'type' => 'text', 'required' => true, 'autofill' => 'unit_kerja', 'placeholder' => 'Divisi / Bagian'],
                    [
                        'key' => 'jenis_program',
                        'label' => 'Jenis Program',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['Tugas Belajar', 'Izin Belajar Mandiri', 'Pelatihan Kepemimpinan / Fungsional', 'Seleksi Beasiswa ASN'],
                    ],
                    ['key' => 'institusi_tujuan', 'label' => 'Institusi Pendidikan / Penyelenggara', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Universitas Lampung / BPSDM Hukum'],
                    ['key' => 'program_studi', 'label' => 'Program Studi / Nama Pelatihan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Magister Ilmu Hukum (S2)'],
                    ['key' => 'pertimbangan', 'label' => 'Catatan Penilaian Kinerja', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Yang bersangkutan memiliki penilaian kinerja sangat baik, berintegritas, dan tidak sedang menjalani hukuman disiplin.'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">SURAT REKOMENDASI</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<p>Yang bertanda tangan di bawah ini:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama_penandatangan}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip_penandatangan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan_penandatangan}}</td>
    </tr>
</table>

<p style="margin-top: 12px;">Dengan ini memberikan rekomendasi kepada:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip}}</td>
    </tr>
    <tr>
        <td>Pangkat / Golongan</td>
        <td>:</td>
        <td>{{pangkat_golongan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan}}</td>
    </tr>
    <tr>
        <td>Unit Kerja</td>
        <td>:</td>
        <td>{{unit_kerja}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">Untuk mengikuti program {{jenis_program}} pada {{institusi_tujuan}} untuk bidang/program {{program_studi}}.</p>

<p style="text-align: justify;">{{pertimbangan}} Program tersebut selaras dengan kebutuhan peningkatan kompetensi sumber daya manusia di lingkungan {{sub_instansi}}.</p>

<p style="text-align: justify;">Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
HTML,
            ],
            [
                'kode_surat' => 'UM.01.01',
                'nama_template' => 'Surat Kuasa Kedinasan',
                'kategori' => 'Naskah Dinas Khusus',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Pelimpahan wewenang resmi dari pejabat pemberi kuasa kepada pegawai penerima kuasa untuk bertindak atas nama instansi dalam urusan kedinasan tertentu.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 15,
                'skema_form_json' => [
                    ['key' => 'nama', 'label' => 'Nama Penerima Kuasa', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pegawai penerima kuasa'],
                    ['key' => 'nip', 'label' => 'NIP Penerima Kuasa', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'NIP penerima kuasa'],
                    ['key' => 'jabatan', 'label' => 'Jabatan Penerima Kuasa', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan penerima kuasa'],
                    ['key' => 'alamat_penerima', 'label' => 'Alamat Penerima Kuasa', 'type' => 'text', 'required' => true, 'placeholder' => 'Alamat kantor atau tempat tinggal penerima kuasa'],
                    ['key' => 'ruang_lingkup_kuasa', 'label' => 'Ruang Lingkup Wewenang yang Dikuasakan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Contoh: Menghadiri sidang / menandatangani berita acara verifikasi / mengurus administrasi perbankan dinas'],
                    ['key' => 'masa_berlaku', 'label' => 'Masa Berlaku Kuasa', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Berlaku sampai urusan tersebut selesai dilaksanakan'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">SURAT KUASA</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<p>Yang bertanda tangan di bawah ini:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama_penandatangan}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip_penandatangan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan_penandatangan}}</td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td>{{alamat_instansi}}</td>
    </tr>
</table>

<p style="margin-top: 10px;">memberi kuasa kepada:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan}}</td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td>{{alamat_penerima}}</td>
    </tr>
</table>

<p style="margin-top: 10px; text-align: justify;">Untuk {{ruang_lingkup_kuasa}}.</p>
<p style="text-align: justify;">Kuasa ini diberikan tanpa hak substitusi dan {{masa_berlaku}}.</p>
<p style="text-align: justify;">Surat kuasa ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>

<div class="surat-ttd-block">
    <table class="surat-ttd-dual">
        <tr>
            <td style="width: 52%; vertical-align: top;">
                <p><br>Penerima Kuasa,</p>
                <div class="surat-ttd-space"></div>
                <p>{{nama}}</p>
            </td>
            <td style="width: 48%; vertical-align: top;">
                <p>{{kota_instansi}}, {{tanggal_surat}}<br>Pemberi Kuasa,</p>
                <div class="surat-ttd-space"></div>
                <p>{{nama_penandatangan}}</p>
            </td>
        </tr>
    </table>
</div>
HTML,
            ],
            [
                'kode_surat' => 'PB.04.01',
                'nama_template' => 'Berita Acara Serah Terima (BAST) / Kegiatan',
                'kategori' => 'Naskah Dinas Khusus',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Naskah dinas autentik untuk serah terima barang milik negara (BMN), dokumen, hasil pekerjaan, atau pelaksanaan kegiatan resmi antar dua pihak.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 16,
                'skema_form_json' => [
                    ['key' => 'judul_ba', 'label' => 'Judul Berita Acara', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: SERAH TERIMA BARANG MILIK NEGARA / DOKUMEN ARSIP'],
                    ['key' => 'uraian_waktu', 'label' => 'Hari, Tanggal, Bulan, Tahun (Kalimat)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Selasa tanggal dua puluh dua bulan Desember tahun dua ribu dua puluh enam'],
                    ['key' => 'pihak_pertama_nama', 'label' => 'Nama Pihak Pertama (Menyerahkan)', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pihak pertama'],
                    ['key' => 'pihak_pertama_nip', 'label' => 'NIP Pihak Pertama', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'NIP pihak pertama'],
                    ['key' => 'pihak_pertama_jabatan', 'label' => 'Jabatan Pihak Pertama', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan pihak pertama'],
                    ['key' => 'pihak_kedua_nama', 'label' => 'Nama Pihak Kedua (Menerima)', 'type' => 'text', 'required' => true, 'placeholder' => 'Nama pihak kedua'],
                    ['key' => 'pihak_kedua_nip', 'label' => 'NIP / Identitas Pihak Kedua', 'type' => 'text', 'required' => true, 'placeholder' => 'NIP atau nomor identitas'],
                    ['key' => 'pihak_kedua_jabatan', 'label' => 'Jabatan / Instansi Pihak Kedua', 'type' => 'text', 'required' => true, 'placeholder' => 'Jabatan dan unit kerja pihak kedua'],
                    ['key' => 'objek_serah_terima', 'label' => 'Uraian Objek / Hasil Kegiatan yang Diserahterimakan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Rincikan jenis barang, jumlah, kondisi, atau hasil pemeriksaan kegiatan'],
                    ['key' => 'catatan_kondisi', 'label' => 'Keterangan Kondisi / Kesepakatan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Seluruh objek telah diperiksa bersama dan diterima dalam keadaan baik serta lengkap.'],
                    ['key' => 'dasar_ba', 'label' => 'Dasar Berita Acara', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Surat Perjanjian Nomor ... tanggal ...'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">BERITA ACARA</p>
    <p style="margin: 2px 0; text-transform: uppercase;">{{judul_ba}}</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<p style="text-align: justify;">Pada hari ini, {{uraian_waktu}}, bertempat di {{sub_instansi}}, kami masing-masing:</p>
<table class="surat-identitas-table">
    <tr>
        <td style="width: 6%;">1.</td>
        <td style="width: 24%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{pihak_pertama_nama}}</td>
    </tr>
    <tr>
        <td style="width: 6%;"></td>
        <td style="width: 24%;">NIP / Identitas</td>
        <td style="width: 3%;">:</td>
        <td>{{pihak_pertama_nip}}</td>
    </tr>
    <tr>
        <td style="width: 6%;"></td>
        <td style="width: 24%;">Jabatan</td>
        <td style="width: 3%;">:</td>
        <td>{{pihak_pertama_jabatan}}</td>
    </tr>
</table>
<p style="margin-left: 24px;">selanjutnya disebut Pihak Pertama; dan</p>
<table class="surat-identitas-table">
    <tr>
        <td style="width: 6%;">2.</td>
        <td style="width: 24%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{pihak_kedua_nama}}</td>
    </tr>
    <tr>
        <td style="width: 6%;"></td>
        <td style="width: 24%;">NIP / Identitas</td>
        <td style="width: 3%;">:</td>
        <td>{{pihak_kedua_nip}}</td>
    </tr>
    <tr>
        <td style="width: 6%;"></td>
        <td style="width: 24%;">Jabatan</td>
        <td style="width: 3%;">:</td>
        <td>{{pihak_kedua_jabatan}}</td>
    </tr>
</table>
<p style="margin-left: 24px;">selanjutnya disebut Pihak Kedua.</p>
<p style="text-align: justify;">Pihak Pertama telah menyerahkan kepada Pihak Kedua, dan Pihak Kedua menyatakan telah menerima dari Pihak Pertama berupa: {{objek_serah_terima}}.</p>
<p style="text-align: justify;">{{catatan_kondisi}}</p>
<p style="text-align: justify;">Berita acara ini dibuat dengan sesungguhnya berdasarkan {{dasar_ba}}.</p>

<div class="surat-ttd-block">
    <table class="surat-ttd-dual">
        <tr>
            <td style="width: 52%; vertical-align: top;">
                <p><br>PIHAK KEDUA,</p>
                <div class="surat-ttd-space"></div>
                <p>{{pihak_kedua_nama}}</p>
            </td>
            <td style="width: 48%; vertical-align: top;">
                <p>Dibuat di {{kota_instansi}}<br>PIHAK PERTAMA,</p>
                <div class="surat-ttd-space"></div>
                <p>{{pihak_pertama_nama}}</p>
            </td>
        </tr>
    </table>
</div>

<div class="surat-ttd-block" style="text-align: center;">
    <p style="text-align: center;">Mengetahui/Mengesahkan<br>{{jabatan_penandatangan}},</p>
    <div class="surat-ttd-space"></div>
    <p style="text-align: center;">{{nama_penandatangan}}</p>
</div>
HTML,
            ],
            [
                'kode_surat' => 'HH.01.02',
                'nama_template' => 'Pengumuman Resmi',
                'kategori' => 'Naskah Dinas Khusus',
                'jenis_naskah' => 'pengumuman',
                'deskripsi' => 'Pemberitahuan resmi yang ditujukan kepada seluruh pegawai maupun masyarakat luas mengenai jadwal layanan, seleksi, atau kebijakan Kanwil Lampung.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 17,
                'skema_form_json' => [
                    ['key' => 'tentang', 'label' => 'Tentang (Judul Pengumuman)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: JADWAL PENYELENGGARAAN LAYANAN HUKUM TERPADU'],
                    ['key' => 'isi_pembuka', 'label' => 'Paragraf Pembuka', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Berdasarkan ..., dengan ini diumumkan kepada seluruh pegawai / masyarakat di wilayah Provinsi Lampung hal-hal sebagai berikut:'],
                    ['key' => 'dasar_pengumuman', 'label' => 'Peraturan yang Menjadi Dasar', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Contoh: Peraturan ... Nomor ... Tahun ... tentang ...'],
                    ['key' => 'butir_pengumuman', 'label' => 'Isi Pokok Pengumuman', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Tuliskan rincian jadwal, persyaratan, mekanisme, atau ketentuan yang diumumkan'],
                    ['key' => 'informasi_kontak', 'label' => 'Informasi Layanan / Kontak', 'type' => 'text', 'required' => false, 'placeholder' => 'Contoh: Informasi lebih lanjut melalui laman lampung.kemenkum.go.id'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">PENGUMUMAN</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
    <p style="margin: 10px 0 4px 0;">TENTANG</p>
    <p style="margin: 0; text-transform: uppercase;">{{tentang}}</p>
</div>

<p style="margin-top: 14px; text-align: justify;">{{isi_pembuka}}</p>
<p style="text-align: justify;">Pengumuman ini didasarkan pada {{dasar_pengumuman}}.</p>
<p style="text-align: justify;">{{butir_pengumuman}}</p>
<p style="text-align: justify;">{{informasi_kontak}}</p>
<p style="text-align: justify;">Demikian pengumuman ini disampaikan untuk diketahui dan diperhatikan bersama.</p>
HTML,
            ],
            [
                'kode_surat' => 'UM.01.01',
                'nama_template' => 'Telaahan Staf',
                'kategori' => 'Naskah Dinas Khusus',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Naskah dinas analisis resmi untuk pimpinan yang memuat Persoalan, Praanggapan, Fakta yang Mempengaruhi, Analisis, Kesimpulan, dan Saran.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 18,
                'skema_form_json' => [
                    ['key' => 'dari_jabatan', 'label' => 'Dari (Jabatan Pembuat Telaahan)', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan pembuat telaahan'],
                    ['key' => 'nama', 'label' => 'Nama Pembuat Telaahan (tanpa gelar)', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pembuat telaahan'],
                    ['key' => 'hal', 'label' => 'Tentang (Judul Telaahan)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Usulan Optimalisasi Layanan Harmonisasi Raperda'],
                    ['key' => 'persoalan', 'label' => 'I. Persoalan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Rumuskan persoalan utama yang perlu diputuskan pimpinan'],
                    ['key' => 'praanggapan', 'label' => 'II. Praanggapan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Asumsi rasional yang berhubungan dengan situasi persoalan'],
                    ['key' => 'fakta', 'label' => 'III. Fakta yang Mempengaruhi', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Data, aturan, dan fakta lapangan yang relevan'],
                    ['key' => 'analisis', 'label' => 'IV. Analisis', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraian kajian untung-rugi dan dampak kebijakan'],
                    ['key' => 'kesimpulan', 'label' => 'Simpulan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Intisari hasil analisis'],
                    ['key' => 'saran', 'label' => 'VI. Saran / Tindakan yang Diusulkan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Rekomendasi langkah konkret bagi pimpinan'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">TELAAHAN STAF</p>
    <p style="margin: 4px 0;">TENTANG</p>
    <p style="margin: 0; text-transform: uppercase;">{{hal}}</p>
</div>
<p style="margin-bottom: 4px;">A. Persoalan</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{persoalan}}</p>
<p style="margin-bottom: 4px;">B. Praanggapan</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{praanggapan}}</p>
<p style="margin-bottom: 4px;">C. Fakta yang Mempengaruhi</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{fakta}}</p>
<p style="margin-bottom: 4px;">D. Analisis</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{analisis}}</p>
<p style="margin-bottom: 4px;">E. Simpulan</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{kesimpulan}}</p>
<p style="margin-bottom: 4px;">F. Saran</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{saran}}</p>

<div class="surat-ttd-block">
    <div class="surat-ttd-single">
        <p style="margin: 0;">{{dari_jabatan}},</p>
        <div class="surat-ttd-space"></div>
        <p style="margin: 0;">{{nama}}</p>
    </div>
</div>
HTML,
            ],
            [
                'kode_surat' => 'UM.03.07',
                'nama_template' => 'Laporan Pelaksanaan Kegiatan / Perjalanan Dinas',
                'kategori' => 'Naskah Dinas Khusus',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Laporan baku hasil pelaksanaan tugas kedinasan, rapat, atau perjalanan dinas pegawai lengkap dengan pendahuluan, hasil, dan saran tindak lanjut.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 19,
                'skema_form_json' => [
                    ['key' => 'judul_laporan', 'label' => 'Judul Laporan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: PELAKSANAAN PENDAMPINGAN LAYANAN HUKUM DI KABUPATEN LAMPUNG SELATAN'],
                    ['key' => 'nama', 'label' => 'Nama Pembuat Laporan (tanpa gelar)', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pegawai pelapor'],
                    ['key' => 'jabatan', 'label' => 'Jabatan Pelapor', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan pelapor'],
                    ['key' => 'dasar_spt', 'label' => 'Dasar Pelaksanaan (Nomor Surat Tugas)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Surat Perintah Tugas Nomor W.9-UM.01.01-1 tanggal ...'],
                    ['key' => 'pendahuluan', 'label' => 'Pendahuluan: Umum', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan latar belakang, maksud, dan tujuan pelaksanaan kegiatan'],
                    ['key' => 'maksud_tujuan', 'label' => 'Pendahuluan: Maksud dan Tujuan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Maksud dan tujuan kegiatan'],
                    ['key' => 'ruang_lingkup', 'label' => 'Pendahuluan: Ruang Lingkup', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Batasan kegiatan yang dilaporkan'],
                    ['key' => 'kegiatan_dilaksanakan', 'label' => 'B. Kegiatan yang Dilaksanakan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan waktu, tempat, peserta, dan rangkaian kegiatan yang dilaksanakan'],
                    ['key' => 'hasil_dicapai', 'label' => 'Hasil yang Dicapai dan Hambatan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan keluaran, capaian, dan kendala lapangan bila ada'],
                    ['key' => 'kesimpulan_saran', 'label' => 'Simpulan dan Saran', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Tuliskan simpulan serta rekomendasi tindak lanjut'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">LAPORAN</p>
    <p style="margin: 4px 0;">TENTANG</p>
    <p style="margin: 0; text-transform: uppercase;">{{judul_laporan}}</p>
</div>
<p style="margin-bottom: 4px;">A. Pendahuluan</p>
<ol>
    <li style="text-align: justify;">Umum<br>{{pendahuluan}}</li>
    <li style="text-align: justify;">Maksud dan Tujuan<br>{{maksud_tujuan}}</li>
    <li style="text-align: justify;">Ruang Lingkup<br>{{ruang_lingkup}}</li>
    <li style="text-align: justify;">Dasar<br>{{dasar_spt}}</li>
</ol>
<p style="margin-bottom: 4px;">B. Kegiatan yang Dilaksanakan</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{kegiatan_dilaksanakan}}</p>
<p style="margin-bottom: 4px;">C. Hasil yang Dicapai</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{hasil_dicapai}}</p>
<p style="margin-bottom: 4px;">D. Simpulan dan Saran</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{kesimpulan_saran}}</p>
<p style="margin-bottom: 4px;">E. Penutup</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">Demikian laporan ini disampaikan sebagai bahan pertanggungjawaban dan pertimbangan pimpinan.</p>

<div class="surat-ttd-block">
    <div class="surat-ttd-single">
        <p style="margin: 0;">Dikeluarkan di {{kota_instansi}}</p>
        <p style="margin: 2px 0 0 0;">pada tanggal {{tanggal_surat}}</p>
        <p style="margin: 2px 0 0 0;">{{jabatan}},</p>
        <div class="surat-ttd-space"></div>
        <p style="margin: 0;">{{nama}}</p>
    </div>
</div>
HTML,
            ],
            [
                'kode_surat' => 'PP.04.02',
                'nama_template' => 'Surat Penyampaian Hasil Harmonisasi Raperda / Raperkada',
                'kategori' => 'Layanan Hukum Kanwil',
                'jenis_naskah' => 'korespondensi',
                'deskripsi' => 'Naskah dinas Divisi Peraturan Perundang-undangan dan Pembinaan Hukum Kanwil Lampung untuk menyampaikan hasil pengharmonisasian rancangan produk hukum daerah.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 20,
                'skema_form_json' => [
                    ['key' => 'tujuan_pemda', 'label' => 'Yth. (Kepala Daerah / Pimpinan DPRD / Sekda)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Bupati Lampung Tengah c.q. Sekretaris Daerah Kabupaten Lampung Tengah'],
                    ['key' => 'tujuan_tempat', 'label' => 'Kota / Kabupaten Tujuan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Gunung Sugih'],
                    ['key' => 'nomor_surat_permohonan', 'label' => 'Nomor & Tanggal Surat Permohonan Pemda', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: 180/412/SETDA/2026 tanggal 15 Desember 2026'],
                    ['key' => 'judul_rancangan', 'label' => 'Judul Raperda / Raperkada', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Contoh: Rancangan Peraturan Daerah tentang Penyelenggaraan Bantuan Hukum bagi Masyarakat Miskin'],
                    [
                        'key' => 'status_harmonisasi',
                        'label' => 'Status Hasil Harmonisasi',
                        'type' => 'select',
                        'required' => true,
                        'options' => [
                            'Selesai diharmonisasi dan dapat dilanjutkan ke tahap berikutnya',
                            'Dikembalikan untuk penyempurnaan substansi dan teknik penyusunan',
                        ],
                    ],
                    ['key' => 'catatan_harmonisasi', 'label' => 'Ringkasan Catatan Tim Perancang PUU', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan pokok penyesuaian terhadap peraturan lebih tinggi dan teknik penyusunan UU 12/2011'],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<table class="surat-meta-table">
    <tr>
        <td style="width: 14%;">Nomor</td>
        <td style="width: 3%;">:</td>
        <td style="width: 48%;">{{nomor_surat}}</td>
        <td style="width: 35%; text-align: right;">{{tanggal_surat}}</td>
    </tr>
    <tr>
        <td>Sifat</td>
        <td>:</td>
        <td>Penting</td>
        <td></td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>1 (satu) berkas berita acara dan draf hasil harmonisasi</td>
        <td></td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>Penyampaian Hasil Pengharmonisasian, Pembulatan, dan Pemantapan Konsepsi Rancangan Produk Hukum Daerah</td>
        <td></td>
    </tr>
</table>

<p style="margin-top: 14px;">Yth. {{tujuan_pemda}}<br>di {{tujuan_tempat}}</p>

<p style="margin-top: 12px; text-align: justify;">Menindaklanjuti surat permohonan Saudara Nomor {{nomor_surat_permohonan}} perihal permohonan pengharmonisasian rancangan produk hukum daerah, bersama ini disampaikan bahwa Tim Perancang Peraturan Perundang-undangan pada {{sub_instansi}} telah melaksanakan rapat pengharmonisasian, pembulatan, dan pemantapan konsepsi terhadap:</p>

<p style="margin-left: 18px; font-weight: bold; text-align: justify;">{{judul_rancangan}}</p>

<p style="text-align: justify;">Berdasarkan hasil pemeriksaan substansi, keselarasan dengan peraturan perundang-undangan yang lebih tinggi, serta teknik penyusunan peraturan perundang-undangan, rancangan dimaksud dinyatakan: <strong>{{status_harmonisasi}}</strong>.</p>

<p style="text-align: justify;"><strong>Catatan Pokok Harmonisasi:</strong> {{catatan_harmonisasi}}</p>

<p style="text-align: justify;">Demikian disampaikan, atas perhatian dan kerja sama yang baik diucapkan terima kasih.</p>
HTML,
            ],
            [
                'kode_surat' => 'AH.02',
                'nama_template' => 'Surat Layanan Administrasi Hukum Umum (AHU & Kenotariatan)',
                'kategori' => 'Layanan Hukum Kanwil',
                'jenis_naskah' => 'korespondensi',
                'deskripsi' => 'Surat dinas Divisi Pelayanan Hukum terkait layanan kenotariatan/MPD, badan hukum, fidusia, kewarganegaraan, atau apostille di wilayah Lampung.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 21,
                'skema_form_json' => [
                    [
                        'key' => 'bidang_ahu',
                        'label' => 'Jenis Layanan AHU',
                        'type' => 'select',
                        'required' => true,
                        'options' => [
                            'Kenotariatan / Majelis Pengawas Daerah (MPD)',
                            'Badan Hukum (PT / Yayasan / Perkumpulan)',
                            'Jaminan Fidusia',
                            'Kewarganegaraan dan Pewarganegaraan',
                            'Legalisasi / Apostille Dokumen',
                        ],
                    ],
                    ['key' => 'hal', 'label' => 'Hal / Perihal Surat', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Rekomendasi / Tindak Lanjut Permohonan Cuti Notaris'],
                    ['key' => 'tujuan_pihak', 'label' => 'Yth. (Pemohon / Instansi / Ketua MPD)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Ketua Majelis Pengawas Daerah Notaris Kota Bandar Lampung'],
                    ['key' => 'tujuan_tempat', 'label' => 'Tempat Tujuan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Bandar Lampung'],
                    ['key' => 'nomor_permohonan', 'label' => 'Dasar / Nomor Berkas Permohonan', 'type' => 'text', 'required' => true, 'placeholder' => 'Nomor surat permohonan atau nomor registrasi AHU'],
                    ['key' => 'uraian_tindak_lanjut', 'label' => 'Uraian Keterangan / Tindak Lanjut Layanan AHU', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Jelaskan hasil verifikasi berkas, rekomendasi, atau tindak lanjut layanan AHU'],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<table class="surat-meta-table">
    <tr>
        <td style="width: 14%;">Nomor</td>
        <td style="width: 3%;">:</td>
        <td style="width: 48%;">{{nomor_surat}}</td>
        <td style="width: 35%; text-align: right;">{{tanggal_surat}}</td>
    </tr>
    <tr>
        <td>Sifat</td>
        <td>:</td>
        <td>Biasa</td>
        <td></td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>-</td>
        <td></td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>{{hal}}</td>
        <td></td>
    </tr>
</table>

<p style="margin-top: 14px;">Yth. {{tujuan_pihak}}<br>di {{tujuan_tempat}}</p>

<p style="margin-top: 12px; text-align: justify;">Menindaklanjuti berkas permohonan Nomor {{nomor_permohonan}} pada lingkup layanan {{bidang_ahu}}, bersama ini disampaikan hasil verifikasi dan tindak lanjut dari Divisi Pelayanan Hukum {{sub_instansi}} sebagai berikut:</p>

<p style="text-align: justify;">{{uraian_tindak_lanjut}}</p>

<p style="text-align: justify;">Demikian disampaikan untuk dapat ditindaklanjuti dan dipergunakan sebagaimana mestinya. Atas perhatian dan kerja sama yang baik diucapkan terima kasih.</p>
HTML,
            ],
            [
                'kode_surat' => 'KI.09',
                'nama_template' => 'Surat Fasilitasi & Pendampingan Kekayaan Intelektual (KI)',
                'kategori' => 'Layanan Hukum Kanwil',
                'jenis_naskah' => 'korespondensi',
                'deskripsi' => 'Surat resmi Divisi Pelayanan Hukum untuk fasilitasi pendaftaran, konsultasi, atau pendampingan Merek, Hak Cipta, Paten, Desain Industri, dan Indikasi Geografis Lampung.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 22,
                'skema_form_json' => [
                    [
                        'key' => 'jenis_ki',
                        'label' => 'Jenis Kekayaan Intelektual',
                        'type' => 'select',
                        'required' => true,
                        'options' => [
                            'Merek (UMKM / Kolektif)',
                            'Hak Cipta',
                            'Paten / Paten Sederhana',
                            'Desain Industri',
                            'Indikasi Geografis (IG)',
                            'Kekayaan Intelektual Komunal (KIK)',
                        ],
                    ],
                    ['key' => 'hal', 'label' => 'Hal / Perihal Surat', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Fasilitasi Pendampingan Pendaftaran Merek UMKM Provinsi Lampung'],
                    ['key' => 'tujuan_pihak', 'label' => 'Yth. (Dinas / Pemda / Perguruan Tinggi / Pemohon)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Kepala Dinas Koperasi dan UKM Provinsi Lampung'],
                    ['key' => 'tujuan_tempat', 'label' => 'Tempat Tujuan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Bandar Lampung'],
                    ['key' => 'objek_ki', 'label' => 'Nama Produk / Karya / Objek KI', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Kopi Robusta Lampung Barat / Tapis Lampung'],
                    ['key' => 'uraian_fasilitasi', 'label' => 'Uraian Pendampingan / Rekomendasi KI', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Jelaskan jadwal klinik KI, kelengkapan dokumen pendaftaran, atau rekomendasi perlindungan KI'],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<table class="surat-meta-table">
    <tr>
        <td style="width: 14%;">Nomor</td>
        <td style="width: 3%;">:</td>
        <td style="width: 48%;">{{nomor_surat}}</td>
        <td style="width: 35%; text-align: right;">{{tanggal_surat}}</td>
    </tr>
    <tr>
        <td>Sifat</td>
        <td>:</td>
        <td>Biasa</td>
        <td></td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>-</td>
        <td></td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>{{hal}}</td>
        <td></td>
    </tr>
</table>

<p style="margin-top: 14px;">Yth. {{tujuan_pihak}}<br>di {{tujuan_tempat}}</p>

<p style="margin-top: 12px; text-align: justify;">Dalam rangka mendorong perlindungan dan pemanfaatan Kekayaan Intelektual di Provinsi Lampung, Divisi Pelayanan Hukum {{sub_instansi}} menyampaikan fasilitasi layanan {{jenis_ki}} terkait objek <strong>{{objek_ki}}</strong> sebagai berikut:</p>

<p style="text-align: justify;">{{uraian_fasilitasi}}</p>

<p style="text-align: justify;">Demikian disampaikan sebagai wujud sinergi perlindungan Kekayaan Intelektual di wilayah Provinsi Lampung. Atas perhatian dan kerja sama yang baik diucapkan terima kasih.</p>
HTML,
            ],
            [
                'kode_surat' => 'OT.04',
                'nama_template' => 'Instruksi Kepala Kantor Wilayah',
                'kategori' => 'Penugasan & Arahan',
                'jenis_naskah' => 'pengaturan',
                'deskripsi' => 'Naskah dinas arahan berisi perintah atau petunjuk pelaksanaan kebijakan operasional kepada seluruh jajaran unit kerja di lingkungan Kanwil Lampung.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                // Permenkum 3/2025 Pasal 9 ayat (2): instruksi hanya ditetapkan Menteri dan tidak dapat dilimpahkan.
                'status_aktif' => false,
                'urutan' => 23,
                'skema_form_json' => [
                    ['key' => 'tentang', 'label' => 'Tentang (Judul Instruksi)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: PERCEPATAN PENYELESAIAN LAYANAN HUKUM BERBASIS DIGITAL'],
                    ['key' => 'pertimbangan', 'label' => 'Kalimat Pertimbangan Pembuka', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Dalam rangka meningkatkan kualitas tata kelola dan kinerja pelayanan publik di lingkungan Kantor Wilayah Kementerian Hukum Lampung, dengan ini menginstruksikan:'],
                    ['key' => 'kepada', 'label' => 'Kepada (Pihak yang Diinstruksikan)', 'type' => 'textarea', 'required' => true, 'placeholder' => '1. Kepala Divisi Pelayanan Hukum\n2. Kepala Divisi Peraturan Perundang-undangan dan Pembinaan Hukum\n3. Kepala Bagian Tata Usaha dan Umum'],
                    ['key' => 'instruksi_kesatu', 'label' => 'KESATU', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Melaksanakan percepatan tindak lanjut seluruh permohonan layanan hukum sesuai standar pelayanan.'],
                    ['key' => 'instruksi_kedua', 'label' => 'KEDUA', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Melakukan pemantauan, evaluasi berkala, serta pelaporan capaian kinerja setiap akhir bulan.'],
                    ['key' => 'instruksi_ketiga', 'label' => 'KETIGA', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Melaksanakan instruksi ini dengan penuh tanggung jawab dan berlaku sejak tanggal dikeluarkan.'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">INSTRUKSI KEPALA KANTOR WILAYAH KEMENTERIAN HUKUM LAMPUNG</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
    <p style="margin: 10px 0 4px 0; font-weight: bold;">TENTANG</p>
    <p style="margin: 0; font-weight: bold; text-transform: uppercase;">{{tentang}}</p>
    <p style="margin: 12px 0 6px 0; font-weight: bold;">KEPALA KANTOR WILAYAH KEMENTERIAN HUKUM LAMPUNG,</p>
</div>

<p style="text-align: justify;">{{pertimbangan}}</p>

<table class="surat-bagian-table">
    <tr>
        <td style="width: 19%; vertical-align: top;">Kepada</td>
        <td style="width: 3%; vertical-align: top;">:</td>
        <td style="text-align: justify;">{{kepada}}</td>
    </tr>
    <tr>
        <td style="vertical-align: top; padding-top: 8px;">Untuk</td>
        <td style="vertical-align: top; padding-top: 8px;">:</td>
        <td style="padding-top: 8px;"></td>
    </tr>
    <tr>
        <td style="vertical-align: top; padding-top: 6px;">KESATU</td>
        <td style="vertical-align: top; padding-top: 6px;">:</td>
        <td style="text-align: justify; padding-top: 6px;">{{instruksi_kesatu}}</td>
    </tr>
    <tr>
        <td style="vertical-align: top; padding-top: 6px;">KEDUA</td>
        <td style="vertical-align: top; padding-top: 6px;">:</td>
        <td style="text-align: justify; padding-top: 6px;">{{instruksi_kedua}}</td>
    </tr>
    <tr>
        <td style="vertical-align: top; padding-top: 6px;">KETIGA</td>
        <td style="vertical-align: top; padding-top: 6px;">:</td>
        <td style="text-align: justify; padding-top: 6px;">{{instruksi_ketiga}}</td>
    </tr>
</table>
HTML,
            ],
            [
                'kode_surat' => 'KP.05.02',
                'nama_template' => 'Surat Keterangan Tidak Pernah Dijatuhi Hukuman Disiplin',
                'kategori' => 'Kepegawaian',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Surat pernyataan resmi kepegawaian yang menerangkan ASN tidak pernah dijatuhi hukuman disiplin sedang/berat untuk syarat kenaikan pangkat, mutasi, atau seleksi.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 24,
                'skema_form_json' => [
                    ['key' => 'nama', 'label' => 'Nama Lengkap Pegawai', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pegawai'],
                    ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'Nomor Induk Pegawai'],
                    ['key' => 'pangkat_golongan', 'label' => 'Pangkat / Golongan', 'type' => 'text', 'required' => true, 'autofill' => 'pangkat_golongan', 'placeholder' => 'Pangkat dan golongan'],
                    ['key' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan saat ini'],
                    ['key' => 'unit_kerja', 'label' => 'Unit Kerja / Divisi / Bagian', 'type' => 'text', 'required' => true, 'autofill' => 'unit_kerja', 'placeholder' => 'Divisi / Bagian'],
                    ['key' => 'jangka_waktu', 'label' => 'Rentang Waktu Pernyataan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: dalam 2 (dua) tahun terakhir'],
                    ['key' => 'keperluan', 'label' => 'Keperluan Surat', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Contoh: Kelengkapan persyaratan usul kenaikan pangkat / seleksi terbuka jabatan'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">SURAT PERNYATAAN</p>
    <p style="margin: 2px 0;">TIDAK PERNAH DIJATUHI HUKUMAN DISIPLIN TINGKAT SEDANG ATAU BERAT</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<p>Yang bertanda tangan di bawah ini:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama_penandatangan}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip_penandatangan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan_penandatangan}}</td>
    </tr>
</table>

<p style="margin-top: 12px;">Dengan ini menyatakan dengan sesungguhnya bahwa pegawai:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip}}</td>
    </tr>
    <tr>
        <td>Pangkat / Golongan</td>
        <td>:</td>
        <td>{{pangkat_golongan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan}}</td>
    </tr>
    <tr>
        <td>Unit Kerja</td>
        <td>:</td>
        <td>{{unit_kerja}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">Bahwa yang bersangkutan {{jangka_waktu}} tidak pernah dijatuhi hukuman disiplin tingkat sedang maupun berat serta tidak sedang menjalani proses pemeriksaan dugaan pelanggaran disiplin sesuai ketentuan peraturan perundang-undangan tentang Disiplin Pegawai Negeri Sipil.</p>

<p style="text-align: justify;">Surat pernyataan ini dibuat dengan sesungguhnya untuk keperluan: {{keperluan}}. Apabila di kemudian hari pernyataan ini tidak benar, saya bersedia menanggung akibatnya sesuai peraturan perundang-undangan.</p>
HTML,
            ],
            [
                'kode_surat' => 'KP.12',
                'nama_template' => 'Surat Pernyataan Masih Menduduki Jabatan (SPMJ)',
                'kategori' => 'Kepegawaian',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Pernyataan resmi Kepala Kantor Wilayah bahwa pejabat struktural atau fungsional masih aktif menduduki jabatannya untuk administrasi tunjangan dan kepegawaian.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 25,
                'skema_form_json' => [
                    ['key' => 'nama', 'label' => 'Nama Pegawai / Pejabat', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama lengkap pegawai'],
                    ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'Nomor Induk Pegawai'],
                    ['key' => 'pangkat_golongan', 'label' => 'Pangkat / Golongan', 'type' => 'text', 'required' => true, 'autofill' => 'pangkat_golongan', 'placeholder' => 'Pangkat dan golongan'],
                    ['key' => 'jabatan', 'label' => 'Jabatan yang Diduduki', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan struktural / fungsional'],
                    ['key' => 'unit_kerja', 'label' => 'Unit Kerja', 'type' => 'text', 'required' => true, 'autofill' => 'unit_kerja', 'placeholder' => 'Divisi / Bagian'],
                    ['key' => 'nomor_sk', 'label' => 'Nomor SK Pengangkatan Jabatan', 'type' => 'text', 'required' => true, 'placeholder' => 'Nomor SK pengangkatan jabatan'],
                    ['key' => 'tanggal_pelantikan', 'label' => 'Tanggal Pelantikan / TMT Jabatan', 'type' => 'date', 'required' => true],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">SURAT PERNYATAAN MASIH MENDUDUKI JABATAN</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
</div>

<p>Yang bertanda tangan di bawah ini:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama_penandatangan}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip_penandatangan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan_penandatangan}}</td>
    </tr>
</table>

<p style="margin-top: 12px;">Dengan ini menyatakan dengan sesungguhnya bahwa:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 28%;">Nama</td>
        <td style="width: 3%;">:</td>
        <td>{{nama}}</td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td>{{nip}}</td>
    </tr>
    <tr>
        <td>Pangkat / Golongan</td>
        <td>:</td>
        <td>{{pangkat_golongan}}</td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>{{jabatan}}</td>
    </tr>
    <tr>
        <td>Unit Kerja</td>
        <td>:</td>
        <td>{{unit_kerja}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">Berdasarkan Keputusan Nomor {{nomor_sk}}, hingga tanggal diterbitkannya surat pernyataan ini masih aktif menduduki jabatan sebagai {{jabatan}} pada {{unit_kerja}}, {{sub_instansi}} terhitung mulai tanggal {{tanggal_pelantikan}}.</p>

<p style="text-align: justify;">Demikian surat pernyataan masih menduduki jabatan ini dibuat dengan sesungguhnya untuk dipergunakan sebagaimana mestinya.</p>
HTML,
            ],
            [
                'kode_surat' => 'HH.04.05',
                'nama_template' => 'Perjanjian Kerja Sama (PKS) / Surat Perjanjian',
                'kategori' => 'Naskah Dinas Khusus',
                'jenis_naskah' => 'perjanjian',
                'deskripsi' => 'Naskah dinas kesepakatan mengikat antara Kanwil Kementerian Hukum Lampung dengan pemerintah daerah, perguruan tinggi, atau mitra kelembagaan.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 26,
                'skema_form_json' => [
                    ['key' => 'nomor_mitra', 'label' => 'Nomor Perjanjian dari Mitra', 'type' => 'text', 'required' => true, 'placeholder' => 'Diisi - jika belum ada'],
                    ['key' => 'tentang', 'label' => 'Tentang (Judul Kerja Sama)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: SINERGI PEMBINAAN HUKUM DAN PERLINDUNGAN KEKAYAAN INTELEKTUAL'],
                    ['key' => 'uraian_waktu', 'label' => 'Hari, Tanggal, Bulan, Tahun (Kalimat)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Selasa tanggal dua puluh dua bulan Desember tahun dua ribu dua puluh enam'],
                    ['key' => 'mitra_instansi', 'label' => 'Nama Instansi Mitra (Pihak Kedua)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Universitas Lampung / Pemerintah Kabupaten Lampung Selatan'],
                    ['key' => 'mitra_nama', 'label' => 'Nama Pejabat Pihak Kedua', 'type' => 'text', 'required' => true, 'placeholder' => 'Nama lengkap pejabat penandatangan mitra'],
                    ['key' => 'mitra_jabatan', 'label' => 'Jabatan Pihak Kedua', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Rektor / Bupati / Kepala Dinas'],
                    ['key' => 'mitra_alamat', 'label' => 'Alamat Instansi Mitra', 'type' => 'text', 'required' => true, 'placeholder' => 'Alamat kantor mitra'],
                    ['key' => 'dasar_hukum', 'label' => 'Dasar Hukum Perjanjian', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Peraturan atau nota kesepahaman yang menjadi dasar'],
                    ['key' => 'maksud_tujuan', 'label' => 'Pasal 1 (Maksud dan Tujuan)', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan maksud dan tujuan sinergi kerja sama para pihak'],
                    ['key' => 'ruang_lingkup', 'label' => 'Pasal 2 (Ruang Lingkup Kerja Sama)', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan ruang lingkup kegiatan, pertukaran data, pendampingan, dan sosialisasi'],
                    ['key' => 'pelaksanaan', 'label' => 'Pelaksanaan Kegiatan dan Unit Pelaksana', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Tahapan kegiatan dan unit kerja pelaksana'],
                    ['key' => 'hak_kewajiban', 'label' => 'Hak dan Kewajiban Para Pihak', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Hak dan kewajiban masing-masing pihak'],
                    ['key' => 'pembiayaan', 'label' => 'Pembiayaan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Sumber dan pembagian biaya'],
                    ['key' => 'jangka_waktu', 'label' => 'Pasal 3 (Jangka Waktu Berlaku)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: 3 (tiga) tahun terhitung sejak tanggal ditandatangani dan dapat diperpanjang berdasarkan kesepakatan PARA PIHAK'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">PERJANJIAN KERJA SAMA</p>
    <p style="margin: 0;">ANTARA</p>
    <p style="margin: 0; text-transform: uppercase;">{{sub_instansi}}</p>
    <p style="margin: 0;">DAN</p>
    <p style="margin: 0; text-transform: uppercase;">{{mitra_instansi}}</p>
    <p style="margin: 10px 0 4px 0;">TENTANG</p>
    <p style="margin: 0 0 10px 0; text-transform: uppercase;">{{tentang}}</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_surat}}</p>
    <p class="surat-judul-nomor">NOMOR {{nomor_mitra}}</p>
</div>

<p style="text-align: justify;">Pada hari ini, {{uraian_waktu}}, bertempat di {{kota_instansi}}, yang bertanda tangan di bawah ini:</p>
<ol>
    <li style="text-align: justify;">{{nama_penandatangan}}, selaku {{jabatan_penandatangan}}, berkedudukan di {{alamat_instansi}}, bertindak untuk dan atas nama {{sub_instansi}}, selanjutnya disebut sebagai Pihak I.</li>
    <li style="text-align: justify;">{{mitra_nama}}, selaku {{mitra_jabatan}}, berkedudukan di {{mitra_alamat}}, bertindak untuk dan atas nama {{mitra_instansi}}, selanjutnya disebut sebagai Pihak II.</li>
</ol>
<p style="text-align: justify;">Dengan berdasarkan {{dasar_hukum}}, Pihak I dan Pihak II, selanjutnya disebut Para Pihak, bersepakat untuk melakukan kerja sama yang diatur dalam ketentuan sebagai berikut:</p>
<p style="text-align: center; margin: 12px 0 4px 0;">Pasal 1<br>TUJUAN KERJA SAMA</p>
<p style="text-align: justify;">{{maksud_tujuan}}</p>
<p style="text-align: center; margin: 12px 0 4px 0;">Pasal 2<br>RUANG LINGKUP KERJA SAMA</p>
<p style="text-align: justify;">{{ruang_lingkup}}</p>
<p style="text-align: center; margin: 12px 0 4px 0;">Pasal 3<br>PELAKSANAAN KEGIATAN</p>
<p style="text-align: justify;">{{pelaksanaan}}</p>
<p style="text-align: center; margin: 12px 0 4px 0;">Pasal 4<br>HAK DAN KEWAJIBAN</p>
<p style="text-align: justify;">{{hak_kewajiban}}</p>
<p style="text-align: center; margin: 12px 0 4px 0;">Pasal 5<br>PEMBIAYAAN</p>
<p style="text-align: justify;">{{pembiayaan}}</p>
<p style="text-align: center; margin: 12px 0 4px 0;">Pasal 6<br>JANGKA WAKTU</p>
<p style="text-align: justify;">Perjanjian Kerja Sama ini berlaku untuk jangka waktu {{jangka_waktu}}.</p>
<p style="text-align: center; margin: 12px 0 4px 0;">Pasal 7<br>PENYELESAIAN PERSELISIHAN</p>
<p style="text-align: justify;">Perselisihan yang timbul dari pelaksanaan Perjanjian Kerja Sama ini diselesaikan secara musyawarah untuk mufakat oleh Para Pihak.</p>
<p style="text-align: center; margin: 12px 0 4px 0;">Pasal 8<br>LAIN-LAIN</p>
<ol>
    <li style="text-align: justify;">Apabila terjadi hal-hal yang di luar kekuasaan Para Pihak atau <em>force majeure</em>, dapat dipertimbangkan kemungkinan perubahan tempat dan waktu pelaksanaan kegiatan dengan persetujuan Para Pihak.</li>
    <li style="text-align: justify;">Yang termasuk <em>force majeure</em> adalah bencana alam, tindakan pemerintah di bidang fiskal dan moneter, serta keadaan keamanan yang tidak mengizinkan.</li>
    <li style="text-align: justify;">Segala perubahan dan/atau pembatalan terhadap Perjanjian Kerja Sama ini akan diatur dan disepakati bersama kemudian oleh Para Pihak.</li>
</ol>
<p style="text-align: center; margin: 12px 0 4px 0;">Pasal 9<br>PENUTUP</p>
<p style="text-align: justify;">Perjanjian Kerja Sama ini dibuat dalam rangkap 2 (dua), dibubuhi meterai sesuai ketentuan peraturan perundang-undangan, dan masing-masing mempunyai kekuatan hukum yang sama bagi Para Pihak.</p>

<div class="surat-ttd-block">
    <table class="surat-ttd-dual">
        <tr>
            <td style="width: 52%; vertical-align: top;">
                <p>Pihak I,<br>{{jabatan_penandatangan}}</p>
                <div class="surat-ttd-space"></div>
                <p>{{nama_penandatangan}}</p>
            </td>
            <td style="width: 48%; vertical-align: top;">
                <p>Pihak II,<br>{{mitra_jabatan}}</p>
                <div class="surat-ttd-space"></div>
                <p>{{mitra_nama}}</p>
            </td>
        </tr>
    </table>
</div>
HTML,
            ],
            [
                'kode_surat' => 'KP.05.02',
                'nama_template' => 'Surat Panggilan Kedinasan',
                'kategori' => 'Naskah Dinas Khusus',
                'jenis_naskah' => 'korespondensi',
                'deskripsi' => 'Naskah dinas khusus untuk memanggil pegawai atau pihak terkait agar menghadap pejabat yang berwenang guna klarifikasi, pemeriksaan, atau urusan dinas.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 27,
                'skema_form_json' => [
                    [
                        'key' => 'sifat_surat',
                        'label' => 'Sifat Surat',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['Penting', 'Rahasia', 'Segera', 'Sangat Segera'],
                    ],
                    ['key' => 'nama', 'label' => 'Nama yang Dipanggil', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama lengkap pegawai atau pihak yang dipanggil'],
                    ['key' => 'nip', 'label' => 'NIP / Nomor Identitas', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'NIP atau identitas'],
                    ['key' => 'jabatan', 'label' => 'Jabatan / Keterangan', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan saat ini'],
                    ['key' => 'unit_kerja', 'label' => 'Unit Kerja / Alamat', 'type' => 'text', 'required' => true, 'autofill' => 'unit_kerja', 'placeholder' => 'Unit kerja atau alamat'],
                    ['key' => 'hari_tanggal', 'label' => 'Hari / Tanggal Menghadap', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Rabu, 24 Desember 2026'],
                    ['key' => 'waktu_menghadap', 'label' => 'Pukul', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: 10.00 WIB'],
                    ['key' => 'tempat_menghadap', 'label' => 'Tempat Menghadap', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Ruang Rapat Bagian TU & Umum Kanwil Kemenkum Lampung'],
                    ['key' => 'menghadap_pejabat', 'label' => 'Menghadap Kepada (Pejabat / Tim)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Tim Pemeriksa / Kepala Bagian Tata Usaha dan Umum'],
                    ['key' => 'keperluan_panggilan', 'label' => 'Keperluan Panggilan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan maksud panggilan klarifikasi atau pemeriksaan kedinasan'],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<table class="surat-meta-table">
    <tr>
        <td style="width: 14%;">Nomor</td>
        <td style="width: 3%;">:</td>
        <td style="width: 48%;">{{nomor_surat}}</td>
        <td style="width: 35%; text-align: right;">{{tanggal_surat}}</td>
    </tr>
    <tr>
        <td>Sifat</td>
        <td>:</td>
        <td>{{sifat_surat}}</td>
        <td></td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>-</td>
        <td></td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>Panggilan Kedinasan</td>
        <td></td>
    </tr>
</table>

<p style="margin-top: 14px;">Yth. {{nama}}<br>{{jabatan}} ({{unit_kerja}})<br>di Tempat</p>

<p style="margin-top: 12px; text-align: justify;">Dengan ini diminta kehadiran Saudara ({{nama}}, NIP/Identitas {{nip}}) untuk menghadap pada:</p>

<table class="surat-identitas-table">
    <tr>
        <td style="width: 24%;">Hari / Tanggal</td>
        <td style="width: 3%;">:</td>
        <td>{{hari_tanggal}}</td>
    </tr>
    <tr>
        <td>Waktu</td>
        <td>:</td>
        <td>{{waktu_menghadap}}</td>
    </tr>
    <tr>
        <td>Tempat</td>
        <td>:</td>
        <td>{{tempat_menghadap}}</td>
    </tr>
    <tr>
        <td>Menghadap</td>
        <td>:</td>
        <td>{{menghadap_pejabat}}</td>
    </tr>
    <tr>
        <td>Keperluan</td>
        <td>:</td>
        <td style="text-align: justify;">{{keperluan_panggilan}}</td>
    </tr>
</table>

<p style="margin-top: 12px; text-align: justify;">Demikian surat panggilan ini disampaikan untuk dilaksanakan sebagaimana mestinya.</p>
HTML,
            ],
            [
                'kode_surat' => 'PR.05.05',
                'nama_template' => 'Notula Rapat Resmi',
                'kategori' => 'Naskah Dinas Khusus',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Catatan resmi jalannya rapat atau sidang kedinasan mencakup pimpinan rapat, notulis, peserta, pokok bahasan, kesimpulan, dan rencana tindak lanjut.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 28,
                'skema_form_json' => [
                    ['key' => 'dasar_rapat', 'label' => 'Dasar Rapat (Surat Undangan)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Surat Undangan Nomor ... tanggal ...'],
                    ['key' => 'nama_rapat', 'label' => 'Acara (Agenda Rapat)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Rapat Evaluasi Kinerja Layanan Hukum Triwulan IV'],
                    ['key' => 'hari_tanggal', 'label' => 'Hari / Tanggal', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Selasa, 22 Desember 2026'],
                    ['key' => 'waktu_rapat', 'label' => 'Waktu Pelaksanaan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: 09.00 s.d. 11.30 WIB'],
                    ['key' => 'tempat_rapat', 'label' => 'Tempat', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Ruang Rapat Legal Drafter Kanwil Kemenkum Lampung'],
                    ['key' => 'pimpinan_rapat', 'label' => 'Pimpinan Rapat', 'type' => 'text', 'required' => true, 'placeholder' => 'Nama dan jabatan pimpinan rapat'],
                    ['key' => 'jabatan_pimpinan', 'label' => 'Jabatan Pimpinan Rapat', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Kepala Bagian Tata Usaha dan Umum'],
                    ['key' => 'nama', 'label' => 'Nama Notulis (tanpa gelar)', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pegawai pencatat rapat'],
                    ['key' => 'peserta_rapat', 'label' => 'Peserta yang Hadir', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Daftar jabatan / unit kerja yang hadir (terlampir daftar hadir)'],
                    ['key' => 'peserta_berhalangan', 'label' => 'Peserta yang Berhalangan Hadir', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Diisi - jika semua hadir'],
                    ['key' => 'pengarahan_pimpinan', 'label' => 'Pengarahan Umum Pimpinan Rapat', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Pokok pengarahan saat pembukaan rapat'],
                    ['key' => 'pokok_bahasan', 'label' => 'Jalannya Rapat (laporan, tanggapan, masukan)', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Uraikan poin diskusi, masukan peserta, dan data yang dibahas'],
                    ['key' => 'kesimpulan_tindak_lanjut', 'label' => 'Kesimpulan dan Tindak Lanjut', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Tuliskan keputusan rapat, penanggung jawab, dan tenggat waktu tindak lanjut'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">NOTULA</p>
</div>

<table class="surat-bagian-table">
    <tr>
        <td style="width: 30%;">Dasar</td>
        <td style="width: 3%;">:</td>
        <td>{{dasar_rapat}}</td>
    </tr>
    <tr>
        <td>Hari, Tanggal</td>
        <td>:</td>
        <td>{{hari_tanggal}}</td>
    </tr>
    <tr>
        <td>Pukul</td>
        <td>:</td>
        <td>{{waktu_rapat}}</td>
    </tr>
    <tr>
        <td>Tempat</td>
        <td>:</td>
        <td>{{tempat_rapat}}</td>
    </tr>
    <tr>
        <td>Pimpinan Rapat</td>
        <td>:</td>
        <td>{{pimpinan_rapat}}</td>
    </tr>
</table>

<p style="margin-top: 12px;">Peserta Rapat</p>
<table class="surat-bagian-table">
    <tr>
        <td style="width: 30%;">a. Hadir</td>
        <td style="width: 3%;">:</td>
        <td>{{peserta_rapat}}</td>
    </tr>
    <tr>
        <td>b. Berhalangan hadir</td>
        <td>:</td>
        <td>{{peserta_berhalangan}}</td>
    </tr>
    <tr>
        <td>Acara</td>
        <td>:</td>
        <td>{{nama_rapat}}</td>
    </tr>
</table>

<p style="margin-bottom: 4px;">Pengarahan umum pimpinan rapat:</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{pengarahan_pimpinan}}</p>
<p style="margin-bottom: 4px;">Jalannya rapat:</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{pokok_bahasan}}</p>
<p style="margin-bottom: 4px;">Kesimpulan:</p>
<p style="text-align: justify; margin-top: 0; margin-left: 20px;">{{kesimpulan_tindak_lanjut}}</p>

<div class="surat-ttd-block">
    <table class="surat-ttd-dual">
        <tr>
            <td style="width: 52%; vertical-align: top;">
                <p>{{kota_instansi}}, {{tanggal_surat}}<br>Notulis,</p>
                <div class="surat-ttd-space"></div>
                <p>{{nama}}</p>
            </td>
            <td style="width: 48%; vertical-align: top;">
                <p>Disahkan oleh,<br>{{jabatan_pimpinan}},</p>
                <div class="surat-ttd-space"></div>
                <p>{{pimpinan_rapat}}</p>
            </td>
        </tr>
    </table>
</div>
HTML,
            ],
            [
                'kode_surat' => 'PR.05.05',
                'nama_template' => 'Daftar Hadir Rapat / Kegiatan',
                'kategori' => 'Naskah Dinas Khusus',
                'jenis_naskah' => 'umum',
                'deskripsi' => 'Lembar daftar hadir resmi siap cetak sebagai kelengkapan administrasi rapat, sosialisasi, atau kegiatan dinas Kanwil Kementerian Hukum Lampung.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => false,
                'status_aktif' => true,
                'urutan' => 29,
                'skema_form_json' => [
                    ['key' => 'nama_kegiatan', 'label' => 'Nama Rapat / Kegiatan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Rapat Harmonisasi Raperda Kabupaten Lampung Utara'],
                    ['key' => 'hari_tanggal', 'label' => 'Hari / Tanggal', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Selasa, 22 Desember 2026'],
                    ['key' => 'waktu_kegiatan', 'label' => 'Waktu', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: 09.00 WIB s.d. selesai'],
                    ['key' => 'tempat_kegiatan', 'label' => 'Tempat', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Aula Kantor Wilayah Kementerian Hukum Lampung'],
                    ['key' => 'daftar_pegawai', 'label' => 'Daftar Peserta / Pegawai (Opsional Auto Tabel)', 'type' => 'pegawai_multi', 'required' => true],
                    ['key' => 'penanggung_jawab', 'label' => 'Pejabat Penanggung Jawab Kegiatan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Kepala Bagian Tata Usaha dan Umum'],
                ],
                'isi_template_html' => <<<'HTML'
<div class="surat-judul-tengah">
    <p class="surat-judul-utama">DAFTAR HADIR</p>
    <p style="margin: 2px 0; text-transform: uppercase;">{{nama_kegiatan}}</p>
</div>

<table class="surat-identitas-table" style="margin-bottom: 12px;">
    <tr>
        <td style="width: 20%;">Hari / Tanggal</td>
        <td style="width: 3%;">:</td>
        <td>{{hari_tanggal}}</td>
    </tr>
    <tr>
        <td>Waktu</td>
        <td>:</td>
        <td>{{waktu_kegiatan}}</td>
    </tr>
    <tr>
        <td>Tempat</td>
        <td>:</td>
        <td>{{tempat_kegiatan}}</td>
    </tr>
</table>

<p style="margin-bottom: 6px;">Peserta Terdaftar:</p>
{{daftar_pegawai}}

<table class="surat-pegawai-table" style="margin-top: 12px;">
    <thead>
        <tr>
            <th style="width: 8%;">No</th>
            <th style="width: 34%;">Nama Tambahan</th>
            <th style="width: 34%;">Jabatan / Instansi</th>
            <th style="width: 24%;">Tanda Tangan</th>
        </tr>
    </thead>
    <tbody>
        <tr><td style="text-align:center; height: 28px;">1</td><td></td><td></td><td>1.</td></tr>
        <tr><td style="text-align:center; height: 28px;">2</td><td></td><td></td><td>2.</td></tr>
        <tr><td style="text-align:center; height: 28px;">3</td><td></td><td></td><td>3.</td></tr>
        <tr><td style="text-align:center; height: 28px;">4</td><td></td><td></td><td>4.</td></tr>
        <tr><td style="text-align:center; height: 28px;">5</td><td></td><td></td><td>5.</td></tr>
    </tbody>
</table>

<div class="surat-ttd-block">
    <div class="surat-ttd-single">
        <p style="margin: 0;">{{kota_instansi}}, {{tanggal_surat}}</p>
        <p style="margin: 2px 0 0 0;">Penanggung Jawab Kegiatan,</p>
        <div class="surat-ttd-space"></div>
        <p style="margin: 0;">{{penanggung_jawab}}</p>
    </div>
</div>
HTML,
            ],
            [
                'kode_surat' => 'HN.04.03',
                'nama_template' => 'Surat Pembinaan & Rekomendasi Bantuan Hukum (OBH / Posbankum)',
                'kategori' => 'Layanan Hukum Kanwil',
                'jenis_naskah' => 'korespondensi',
                'deskripsi' => 'Naskah dinas Divisi Peraturan Perundang-undangan dan Pembinaan Hukum Kanwil Lampung terkait Organisasi Bantuan Hukum (OBH), Posbankum Desa/Kelurahan, dan Penyuluhan Hukum.',
                'tampilkan_kop' => true,
                'tampilkan_ttd' => true,
                'status_aktif' => true,
                'urutan' => 30,
                'skema_form_json' => [
                    [
                        'key' => 'bidang_pembinaan',
                        'label' => 'Lingkup Pembinaan Hukum',
                        'type' => 'select',
                        'required' => true,
                        'options' => [
                            'Verifikasi / Akreditasi Organisasi Bantuan Hukum (OBH)',
                            'Pembentukan & Pembinaan Pos Bantuan Hukum (Posbankum) Desa/Kelurahan',
                            'Penyuluhan Hukum dan Keluarga Sadar Hukum (Kadarkum)',
                            'Pengelolaan Jaringan Dokumentasi dan Informasi Hukum (JDIH)',
                        ],
                    ],
                    ['key' => 'hal', 'label' => 'Hal / Perihal Surat', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Pembinaan dan Monitoring Pelaksanaan Bantuan Hukum'],
                    ['key' => 'tujuan_pihak', 'label' => 'Yth. (Ketua OBH / Kepala Desa / Bagian Hukum Pemda)', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Ketua Lembaga Bantuan Hukum / Kepala Bagian Hukum Kabupaten'],
                    ['key' => 'tujuan_tempat', 'label' => 'Tempat Tujuan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Bandar Lampung'],
                    ['key' => 'dasar_pembinaan', 'label' => 'Dasar Pelaksanaan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Undang-Undang Nomor 16 Tahun 2011 tentang Bantuan Hukum dan program kerja pembinaan hukum wilayah Lampung'],
                    ['key' => 'uraian_pembinaan', 'label' => 'Uraian Rekomendasi / Pembinaan', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Jelaskan pokok kegiatan pembinaan, hasil verifikasi, atau tindak lanjut yang disampaikan'],
                    ['key' => 'tembusan', 'label' => 'Tembusan (opsional, satu penerima per baris)', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Contoh: Sekretaris Jenderal Kementerian Hukum'],
                ],
                'isi_template_html' => <<<'HTML'
<table class="surat-meta-table">
    <tr>
        <td style="width: 14%;">Nomor</td>
        <td style="width: 3%;">:</td>
        <td style="width: 48%;">{{nomor_surat}}</td>
        <td style="width: 35%; text-align: right;">{{tanggal_surat}}</td>
    </tr>
    <tr>
        <td>Sifat</td>
        <td>:</td>
        <td>Penting</td>
        <td></td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>:</td>
        <td>-</td>
        <td></td>
    </tr>
    <tr>
        <td>Hal</td>
        <td>:</td>
        <td>{{hal}}</td>
        <td></td>
    </tr>
</table>

<p style="margin-top: 14px;">Yth. {{tujuan_pihak}}<br>di {{tujuan_tempat}}</p>

<p style="margin-top: 12px; text-align: justify;">Berdasarkan {{dasar_pembinaan}}, Divisi Peraturan Perundang-undangan dan Pembinaan Hukum {{sub_instansi}} menyampaikan hal-hal terkait pelaksanaan {{bidang_pembinaan}} sebagai berikut:</p>

<p style="text-align: justify;">{{uraian_pembinaan}}</p>

<p style="text-align: justify;">Demikian disampaikan untuk dapat ditindaklanjuti dalam rangka memperluas akses keadilan dan kesadaran hukum masyarakat di Provinsi Lampung. Atas perhatian dan kerja sama yang baik diucapkan terima kasih.</p>
HTML,
            ],
        ];

        foreach ($templates as $template) {
            TemplateSurat::query()->updateOrCreate(
                ['nama_template' => $template['nama_template']],
                $template
            );
        }
    }
}
