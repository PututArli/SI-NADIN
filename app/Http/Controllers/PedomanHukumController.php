<?php

namespace App\Http\Controllers;

use App\Models\TemplateSurat;
use App\Services\PengaturanInstansiService;
use Illuminate\View\View;

class PedomanHukumController extends Controller
{
    public function __construct(
        private readonly PengaturanInstansiService $instansiService
    ) {
    }

    public function index(): View
    {
        $instansi = $this->instansiService->get();
        $kodeWilayah = $instansi->kode_wilayah ?: 'W.9';
        $activeTemplates = TemplateSurat::query()
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->get(['kode_surat', 'nama_template', 'kategori']);

        // 'kunci' merujuk ke config/regulasi.php, tempat judul dan tautan resmi disimpan.
        $dasarHukum = [
            [
                'kunci' => 'uu-43-2009',
                'tingkat' => 'Undang-Undang',
                'relevansi' => 'Dasar hukum penyelenggaraan kearsipan nasional mencakup penciptaan, penggunaan, pemeliharaan, dan pengamanan arsip dinamis hasil korespondensi instansi.',
            ],
            [
                'kunci' => 'uu-20-2023',
                'tingkat' => 'Undang-Undang',
                'relevansi' => 'Landasan pengelolaan administrasi kepegawaian ASN, termasuk hak cuti, izin, pembinaan disiplin, pengembangan kompetensi, serta digitalisasi manajemen ASN.',
            ],
            [
                'kunci' => 'perpres-95-2018',
                'tingkat' => 'Peraturan Presiden',
                'relevansi' => 'Mandat penyelenggaraan tata kelola dan administrasi pemerintahan berbasis elektronik yang efektif, efisien, transparan, dan akuntabel.',
            ],
            [
                'kunci' => 'perpres-155-2024',
                'tingkat' => 'Peraturan Presiden',
                'relevansi' => 'Dasar kelembagaan Kementerian Hukum Republik Indonesia (ditetapkan 5 November 2024) sebagai penyelenggara urusan pemerintahan di bidang hukum.',
            ],
            [
                'kunci' => 'permenkum-16-2026',
                'tingkat' => 'Peraturan Menteri',
                'relevansi' => 'Menggantikan Permenkum Nomor 2 Tahun 2024. Pasal 535 menetapkan susunan Kantor Wilayah: Divisi Pelayanan Hukum, Divisi Peraturan Perundang-undangan dan Pembinaan Hukum, serta Bagian Tata Usaha dan Umum.',
            ],
            [
                'kunci' => 'permenkum-3-2025',
                'tingkat' => 'Peraturan Menteri',
                'relevansi' => 'Acuan teknis utama (BNRI Tahun 2025 Nomor 99) bagi jenis naskah dinas, kop surat, huruf, ruang tepi, penulisan tujuan, penomoran, dan pengesahan di SI-NADIN.',
            ],
            [
                'kunci' => 'permenkumham-5-2022',
                'tingkat' => 'Peraturan Menteri',
                'relevansi' => 'Lampirannya memuat kode unit kerja kantor wilayah (W.9 untuk Lampung) dan daftar kode masalah untuk klasifikasi arsip.',
            ],
            [
                'kunci' => 'anri-5-2021',
                'tingkat' => 'Peraturan Lembaga',
                'relevansi' => 'Pedoman umum nasional untuk menjamin penciptaan naskah dinas pemerintahan yang autentik, seragam, dan terpercaya.',
            ],
            [
                'kunci' => 'bssn-4-2021',
                'tingkat' => 'Peraturan Lembaga',
                'relevansi' => 'Pasal 26 memuat standar teknis keamanan aplikasi berbasis web, antara lain autentikasi, manajemen sesi, validasi input, dan pencatatan log.',
            ],
            [
                'kunci' => 'kepmenpanrb-679-2020',
                'tingkat' => 'Keputusan Menteri',
                'relevansi' => 'Menetapkan SRIKANDI sebagai aplikasi umum kearsipan dinamis. SI-NADIN membantu penyusunan naskah dan tidak menggantikan SRIKANDI.',
            ],
        ];

        $standarTeknis = [
            [
                'aspek' => 'Jenis dan Ukuran Huruf',
                'ketentuan' => 'Arial 12 pt untuk naskah penetapan, penugasan, korespondensi, dan khusus; Bookman Old Style 12 pt untuk naskah pengaturan.',
                'sumber' => [['permenkum-3-2025', 'Pasal 94']],
            ],
            [
                'aspek' => 'Ukuran Kertas dan Ruang Tepi',
                'ketentuan' => 'Naskah korespondensi memakai kertas HVS A4 paling sedikit 70 gram. F4 tersedia untuk naskah khusus sesuai kebutuhan. Ruang tepi atas dan bawah paling sedikit 2 cm dan 2,5 cm, kiri 3 cm, kanan 2 cm.',
                'sumber' => [['permenkum-3-2025', 'Pasal 87, 88, dan 96']],
            ],
            [
                'aspek' => 'Susunan Kop Surat Kanwil',
                'ketentuan' => 'Memuat Logo Pengayoman, nama kementerian, nama Kantor Wilayah Lampung, dan alamat resmi.',
                'sumber' => [['permenkum-3-2025', 'Pasal 75, Pasal 76, dan Lampiran']],
            ],
            [
                'aspek' => 'Penulisan Tujuan Surat',
                'ketentuan' => 'Diawali "Yth." dan ditujukan kepada nama jabatan pimpinan instansi, bukan nama orang atau nama instansi.',
                'sumber' => [['permenkum-3-2025', 'Pasal 79 serta Lampiran halaman 61 dan 68']],
            ],
            [
                'aspek' => 'Kode Wilayah dan Penomoran',
                'ketentuan' => "Kode Kantor Wilayah Lampung adalah {$kodeWilayah}. Nomor surat memuat kode unit, kode klasifikasi, dan nomor urut tanpa angka 0 di depan, misalnya {$kodeWilayah}-UM.01.01-1. Surat keputusan memakai urutan nomor, kode, lalu tahun.",
                'sumber' => [
                    ['permenkum-3-2025', 'Pasal 81 sampai 83 dan Lampiran halaman 142'],
                    ['permenkumham-5-2022', 'Lampiran halaman 10'],
                ],
            ],
            [
                'aspek' => 'Verifikasi dan Pengesahan',
                'ketentuan' => 'Bagian Tata Usaha dan Umum mengelola nomor surat Kepala Kantor Wilayah. Surat yang disetujui dicetak untuk tanda tangan basah dan cap dinas.',
                'sumber' => [['permenkum-3-2025', 'Pasal 102, Pasal 106, dan Lampiran halaman 143']],
            ],
        ];

        // Nama kode dan rincian mengikuti Lampiran Permenkumham Nomor 5 Tahun 2022.
        $klasifikasiArsip = [
            [
                'kode' => 'UM',
                'nama' => 'Umum',
                'kelompok' => 'Fasilitatif',
                'uraian' => 'Surat perintah tugas, surat edaran, surat dinas, nota dinas, memorandum, surat pengantar, surat kuasa, telaahan staf, dan laporan perjalanan dinas.',
                'rincian' => [
                    'UM.01.01' => 'Persuratan',
                    'UM.03.07' => 'Perjalanan Dinas',
                ],
            ],
            [
                'kode' => 'KP',
                'nama' => 'Kepegawaian',
                'kelompok' => 'Fasilitatif',
                'uraian' => 'Penunjukan Plh./Plt., cuti, izin tidak masuk, keterangan aktif bekerja, SPMT, SPMJ, tugas belajar, keterangan disiplin, dan surat panggilan.',
                'rincian' => [
                    'KP.04.02' => 'Pelaksana Harian/Pelaksana Tugas',
                    'KP.05.02' => 'Pembinaan Disiplin dan Kode Etik',
                    'KP.08.01' => 'Data Pegawai',
                    'KP.08.03' => 'Izin Kepegawaian (Izin Belajar, Tugas Belajar)',
                    'KP.08.05' => 'Daftar Hadir/Absensi Pegawai',
                    'KP.09.04' => 'Cuti',
                    'KP.12' => 'Berkas PNS/ASN (termasuk SPMT dan SPMJ)',
                ],
            ],
            [
                'kode' => 'OT',
                'nama' => 'Organisasi dan Tata Laksana',
                'kelompok' => 'Fasilitatif',
                'uraian' => 'Surat Keputusan (SK) Kepala Kantor Wilayah.',
                'rincian' => [
                    'OT.01.02' => 'Organisasi dan Tata Kerja Kantor Wilayah',
                ],
            ],
            [
                'kode' => 'PR',
                'nama' => 'Perencanaan',
                'kelompok' => 'Fasilitatif',
                'uraian' => 'Undangan rapat, notula rapat, dan daftar hadir rapat.',
                'rincian' => [
                    'PR.05.05' => 'Rapat Pimpinan dan Rapat Staf',
                ],
            ],
            [
                'kode' => 'PB',
                'nama' => 'Penatausahaan Barang Milik Negara',
                'kelompok' => 'Fasilitatif',
                'uraian' => 'Berita Acara Serah Terima (BAST).',
                'rincian' => [
                    'PB.04.01' => 'Pencatatan Barang Milik Negara',
                ],
            ],
            [
                'kode' => 'HH',
                'nama' => 'Kehumasan dan Hukum',
                'kelompok' => 'Fasilitatif',
                'uraian' => 'Pengumuman resmi dan Perjanjian Kerja Sama (PKS).',
                'rincian' => [
                    'HH.01.02' => 'Sosialisasi dan Diseminasi',
                    'HH.04.05' => 'Penyusunan Dokumen Kerja Sama',
                ],
            ],
            [
                'kode' => 'PP',
                'nama' => 'Peraturan Perundang-undangan',
                'kelompok' => 'Substantif',
                'uraian' => 'Penyampaian hasil harmonisasi Raperda dan Raperkada.',
                'rincian' => [
                    'PP.04.02' => 'Fasilitasi Perancangan Peraturan Daerah',
                ],
            ],
            [
                'kode' => 'AH',
                'nama' => 'Administrasi Hukum Umum',
                'kelompok' => 'Substantif',
                'uraian' => 'Layanan kenotariatan, badan hukum, fidusia, kewarganegaraan, dan apostille.',
                'rincian' => [
                    'AH.02' => 'Notariat',
                ],
            ],
            [
                'kode' => 'KI',
                'nama' => 'Kekayaan Intelektual',
                'kelompok' => 'Substantif',
                'uraian' => 'Fasilitasi dan pendampingan Merek, Hak Cipta, Paten, Desain Industri, dan Indikasi Geografis.',
                'rincian' => [
                    'KI.09' => 'Kerja Sama dan Pemberdayaan Kekayaan Intelektual',
                ],
            ],
            [
                'kode' => 'HN',
                'nama' => 'Pembinaan Hukum Nasional',
                'kelompok' => 'Substantif',
                'uraian' => 'Pembinaan dan rekomendasi bantuan hukum (OBH dan Posbankum).',
                'rincian' => [
                    'HN.04.03' => 'Konsultasi dan Bantuan Hukum',
                ],
            ],
        ];

        $prefixCounts = [];
        foreach ($activeTemplates as $tpl) {
            $prefix = strtoupper(strtok((string) $tpl->kode_surat, '.'));
            $prefixCounts[$prefix] = ($prefixCounts[$prefix] ?? 0) + 1;
        }

        return view('pedoman.index', [
            'instansi' => $instansi,
            'dasarHukum' => $dasarHukum,
            'standarTeknis' => $standarTeknis,
            'klasifikasiArsip' => $klasifikasiArsip,
            'prefixCounts' => $prefixCounts,
            'totalTemplateAktif' => $activeTemplates->count(),
        ]);
    }
}
