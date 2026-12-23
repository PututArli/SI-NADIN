# PROJECT_STATUS.md

Catatan status dan arsitektur **SI-NADIN (Sistem Informasi Naskah Dinas Kanwil Kementerian Hukum Lampung)**.

## Ringkasan Proyek
- Instansi bawaan: **Kementerian Hukum Republik Indonesia - Kantor Wilayah Lampung** (`Jl. R.W. Monginsidi No. 184, Teluk Betung Utara, Bandar Lampung 35215`, Telp. `(0721) 474813`, `lampung.kemenkum.go.id`).
- Acuan Tata Naskah Dinas: [Permenkum RI Nomor 3 Tahun 2025](https://peraturan.bpk.go.id/Details/314768) (huruf korespondensi `Arial 12pt`, ruang tepi atas `2 cm`, bawah `2,5 cm`, kiri `3 cm`, kanan `2 cm`, tujuan langsung `Yth.` tanpa kata "Kepada", kode wilayah `W.9`, pola nomor `W.9-{{kode_surat}}-{{nomor_urut}}`) dan [Permenkum Nomor 16 Tahun 2026](https://peraturan.bpk.go.id/Details/359713) (struktur unit Kanwil, menggantikan Permenkum 2/2024).
- Framework: Laravel 13, Blade, Tailwind CSS v4, Alpine.js (Vite).
- Database: MySQL Laragon (`si_nadin`, charset `utf8mb4_unicode_ci`), seluruh migrasi dan seeder aktif di MySQL.
- Export & Cetak: Cetak langsung web (`@media print` A4/F4), DomPDF (`barryvdh/laravel-dompdf` ^3.1) untuk PDF, dan PhpWord (`phpoffice/phpword` ^1.1 dengan fallback PCLZip otomatis) untuk DOCX.

## Fitur yang Sudah Berjalan
- [x] Autentikasi peran (`admin` / `pegawai`), navigasi atas minimalis simple modern, pengalih tema terang/gelap (kertas dokumen tetap putih), beranda dengan antrean persetujuan Admin dan ringkasan landasan hukum.
- [x] Halaman **Pedoman & Dasar Hukum** (`GET /pedoman-hukum`): menampilkan 10 dasar hukum resmi ([UU 43/2009](https://peraturan.bpk.go.id/Details/38788), [UU 20/2023](https://peraturan.bpk.go.id/Details/269470), [Perpres 95/2018](https://peraturan.bpk.go.id/Details/96913), [Perpres 155/2024](https://peraturan.bpk.go.id/Details/306674), [Permenkum 16/2026](https://peraturan.bpk.go.id/Details/359713), [Permenkum 3/2025](https://peraturan.bpk.go.id/Details/314768), [Permenkumham 5/2022](https://peraturan.bpk.go.id/Details/203714), [Peraturan ANRI 5/2021](https://peraturan.bpk.go.id/Details/173489), [Peraturan BSSN 4/2021](https://peraturan.bpk.go.id/Details/174275), [Kepmen PANRB 679/2020](https://jdih.menpan.go.id/dokumen-hukum/keputusan-menteri-pendayagunaan-aparatur-negara-dan-reformasi-birokrasi-nomor-679-tahun-2020-tentan-1137); judul dan tautan disimpan di `config/regulasi.php`), ketentuan teknis Tata Naskah Dinas, dan panduan kode klasifikasi arsip yang terhubung langsung ke katalog.
- [x] Pengaturan Instansi & Tata Naskah: kop surat dengan logo Pengayoman (`public/images/pengayoman.png`), kode wilayah `W.9`, pilihan huruf (`Arial`, `Bookman Old Style`, `Times New Roman`), ukuran kertas A4/F4, pola nomor otomatis, alur persetujuan wajib Admin, mode tanda tangan bawaan **Tanda Tangan Basah / Manual** (dengan opsi gambar TTD atau kode verifikasi internal), serta footer resmi instansi.
- [x] Master Data Pegawai: CRUD, pencarian dan filter unit kerja otomatis real-time, serta auto-fill formulir surat.
- [x] Manajemen Template Surat (Admin): layout 2 kolom dengan 3 tab ringkas (`Editor Isi Surat`, `Kolom Form`, `Info & Pengaturan`), preset paket identitas pegawai sekali klik, tombol sisip placeholder, serta **Pratinjau Langsung** profesional (pembungkus proporsional tanpa ruang kosong/scroll hantu, kontrol zoom `-` / `+` / `Pas` / `100%`, dan tampilan **Layar Penuh**).
- [x] Generator Surat Pegawai: katalog surat dengan filter langsung, form dinamis, auto-fill data pegawai, dukungan multi-pegawai, pratinjau kertas A4/F4 real-time dengan kontrol zoom dan **Layar Penuh**.
- [x] Alur Persetujuan (ACC) & Tanda Tangan Otomatis: pengajuan pegawai masuk status `menunggu_persetujuan` (`DRAFT-...`), cetak/PDF/DOCX terkunci hingga disetujui Admin TU. Saat Admin menyetujui, nomor resmi `W.9-...` diterbitkan otomatis, blok tanda tangan terpasang (ruang TTD basah, gambar TTD, atau kode verifikasi internal yang bukan TTE tersertifikasi), dan fitur Cetak Langsung / PDF / DOCX terbuka. Jika ditolak, pegawai menerima catatan perbaikan dan bisa klik "Perbaiki & Ajukan Ulang".
- [x] Cetak Langsung Web (`GET /arsip/{riwayat}/print`), Export PDF, Export DOCX, detail arsip dengan pratinjau proporsional (zoom & Layar Penuh), serta Arsip Surat dengan filter jenis, status, rentang tanggal, pencarian otomatis real-time, dan "Buat Serupa".
- [x] Pengamanan Maksimal & Error Handler: middleware `SecurityHeaders` (CSP, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`), `PreventBackHistory` (`Cache-Control: no-store` pasca logout), `EnsureAccountActive` (otomatis keluarkan sesi bila pegawai dinonaktifkan), rate limiter brute-force login (5x/menit per email+IP), `HtmlSanitizerService` (allowlist anti Stored XSS), validasi MIME & dimensi unggahan, kunci integritas arsip yang sudah disetujui, halaman error ramah (`403`, `404`, `419`, `429`, `500`), dan audit log keamanan di `storage/logs/security.log`.
- [x] Pesan singkat (toast), dialog konfirmasi, dan peringatan isian belum disimpan di semua formulir.
- [x] Draf surat (hanya terlihat pemiliknya), serta ubah dan ajukan ulang pada pengajuan yang sama.
- [x] Notifikasi dalam aplikasi dengan jumlah belum dibaca: pengajuan masuk untuk Admin, keputusan untuk pegawai.
- [x] Akun Masuk: buat, ubah, nonaktifkan, hapus, kata sandi sementara yang wajib diganti. Akun yang sudah punya surat tidak bisa dihapus.
- [x] Akun Saya: ganti kata sandi dan keluarkan perangkat lain.
- [x] Surat Terhapus: pulihkan atau hapus selamanya. Nomor surat terhapus tetap terpakai sampai dihapus selamanya.
- [x] Log Aktivitas untuk Admin, impor pegawai dari CSV (dicocokkan lewat NIP, semua atau tidak sama sekali), unduh daftar arsip CSV (tanpa NIP), dan verifikasi surat publik (`/verifikasi`).
- [x] Khusus komputer: ponsel melihat peringatan (`x-khusus-desktop`), kecuali di halaman verifikasi. Penentunya layar sentuh kecil di `app.css`, bukan lebar jendela, supaya browser yang diperbesar tidak terhalang.

## Daftar Tabel Database
1. `pegawai`: `id`, `nip`, `nama`, `pangkat_golongan`, `jabatan`, `unit_kerja`, `email`, `telepon`, `status_aktif`, timestamps.
2. `users`: bawaan Laravel ditambah `role` (`admin` / `pegawai`), `pegawai_id` (FK ke `pegawai`), `status_aktif`, `wajib_ganti_sandi`, `terakhir_masuk`.
3. `pengaturan_instansi`: `nama_instansi`, `sub_instansi`, `alamat`, `kontak`, `kota_instansi`, `logo`, `ukuran_kertas`, `kode_wilayah`, `font_dokumen`, `format_nomor_default`, `nama_penandatangan`, `nip_penandatangan`, `jabatan_penandatangan`, `gambar_ttd`, `mode_ttd`, `wajib_persetujuan_admin`.
4. `template_surat`: `kode_surat`, `nama_template`, `kategori`, `jenis_naskah`, `deskripsi`, `isi_template_html`, `skema_form_json`, `format_nomor_override`, `ukuran_kertas_override`, `tampilkan_kop`, `tampilkan_ttd`, `status_aktif`, `urutan`.
5. `riwayat_surat`: `nomor_surat`, `nomor_urut`, `kode_surat`, `bulan_surat`, `tahun_surat`, `template_id`, `user_id`, `pegawai_id`, `judul_ringkas`, `data_input_json`, `hasil_html`, `tanggal_surat`, `ukuran_kertas`, `status_surat`, `disetujui_oleh`, `disetujui_pada`, `catatan_persetujuan`, `kode_verifikasi`, `catatan`, `deleted_at`, `dihapus_oleh`.
6. `notifications`: tabel notifikasi bawaan Laravel.
7. `log_aktivitas`: `user_id`, `nama_pelaku`, `peristiwa`, `kelompok`, `keterangan`, `rincian`, `ip`, `created_at`.

## Panduan Maintenance & Pengembangan Lanjutan
Seluruh logika domain dipisahkan per fitur agar perubahan di satu modul tidak mengganggu modul lain:
- `app/Services/PengaturanInstansiService.php`: konfigurasi kop, logo, TTD, mode persetujuan.
- `app/Services/PegawaiService.php`: master pegawai dan filter unit kerja.
- `app/Services/TemplateSuratService.php`: template dinamis dan normalisasi `skema_form_json`.
- `app/Services/NomorSuratService.php`: generator nomor berurutan `W.9` (hanya menghitung surat dengan `nomor_urut > 0` agar draf tidak membuang nomor).
- `app/Services/SuratGeneratorService.php`: render placeholder, tabel multi-pegawai, pembuatan draf/terbit, dan duplikasi.
- `app/Services/PersetujuanSuratService.php`: logika ACC/tolak dan aturan izin cetak/ekspor (titik perluasan utama bila nanti ditambah persetujuan berjenjang Kasubbag -> Kabag TU -> Kakanwil atau integrasi BSrE/QR).
- `app/Services/ArsipSuratService.php`: kueri arsip sesuai peran dan prioritas antrean persetujuan.
- `app/Services/AkunService.php`: akun masuk, kata sandi sementara, dan penutupan sesi.
- `app/Services/KabarSuratService.php`: notifikasi pengajuan dan keputusan.
- `app/Services/ImporPegawaiService.php` dan `EksporArsipService.php`: impor dan unduh CSV.
- `app/Models/LogAktivitas.php`: daftar peristiwa yang dicatat dan kalimat yang ditampilkan.
- `resources/js/`: `toast.js` (pesan), `dialog.js` (konfirmasi), `jaga-isian.js` (isian belum disimpan), `navigasi.js` (tombol kembali), `alat.js` (salin dan alat kecil).
- `tests/KantorTestCase.php`: data awal dan langkah bersama untuk tes fitur. Jalankan `php artisan test`.
- `app/Services/Export/PdfExportService.php` & `DocxExportService.php`: ekspor dokumen presisi A4/F4.
- `app/Support/BentukNaskah.php`: kop, kaki surat, dan huruf tiap jenis naskah menurut Lampiran dan Pasal 94 Permenkum 3/2025. Dipakai pratinjau, cetak, PDF, dan DOCX.
- `config/naskah.php`: folder berkas Bookman Old Style untuk PDF (`FOLDER_FONT_BOOKMAN`, bawaan `C:/Windows/Fonts`). Tanpa berkas ini PDF surat edaran memakai Times.
- `resources/views/surat/partials/document-sheet.blade.php`: satu sumber tampilan kop + isi + blok tanda tangan untuk detail arsip, cetak langsung, dan PDF.

## Daftar Template Surat Bawaan (29 aktif dan 1 nonaktif, Naskah Dinas Permenkum 3/2025 - Kanwil Lampung `W.9`)
**Penugasan & Arahan:**
1. `UM.01.01` - Surat Tugas (multi-pegawai)
2. `KP.04.02` - Surat Perintah Pelaksana Harian (Plh.) / Pelaksana Tugas (Plt.)
3. `OT.01.02` - Surat Keputusan (SK) Kepala Kantor Wilayah (pola nomor `W.9-1.OT.01.02 TAHUN 2026`)
4. `UM.01.01` - Surat Edaran (SE)
5. `OT.04` - Instruksi Kepala Kantor Wilayah (nonaktif: Permenkum 3/2025 Pasal 9 ayat (2) hanya memberi kewenangan instruksi kepada Menteri)

**Korespondensi:**
6. `UM.01.01` - Surat Dinas Resmi
7. `UM.01.01` - Nota Dinas Internal
8. `PR.05.05` - Surat Undangan Rapat / Kegiatan
9. `UM.01.01` - Memorandum Internal
10. `UM.01.01` - Surat Pengantar Dokumen / Berkas

**Kepegawaian:**
11. `KP.08.05` - Surat Izin Tidak Masuk Kerja
12. `KP.09.04` - Surat Permohonan Cuti ASN
13. `KP.08.01` - Surat Keterangan Aktif Bekerja
14. `KP.12` - Surat Pernyataan Melaksanakan Tugas (SPMT)
15. `KP.08.03` - Surat Rekomendasi Tugas Belajar / Pengembangan Kompetensi
16. `KP.05.02` - Surat Keterangan Tidak Pernah Dijatuhi Hukuman Disiplin
17. `KP.12` - Surat Pernyataan Masih Menduduki Jabatan (SPMJ)

**Naskah Dinas Khusus:**
18. `UM.01.01` - Surat Kuasa Kedinasan
19. `PB.04.01` - Berita Acara Serah Terima (BAST) / Kegiatan
20. `HH.01.02` - Pengumuman Resmi
21. `UM.01.01` - Telaahan Staf
22. `UM.03.07` - Laporan Pelaksanaan Kegiatan / Perjalanan Dinas
23. `HH.04.05` - Perjanjian Kerja Sama (PKS) / Surat Perjanjian
24. `KP.05.02` - Surat Panggilan Kedinasan
25. `PR.05.05` - Notula Rapat Resmi
26. `PR.05.05` - Daftar Hadir Rapat / Kegiatan

**Layanan Hukum Kanwil:**
27. `PP.04.02` - Surat Penyampaian Hasil Harmonisasi Raperda / Raperkada
28. `AH.02` - Surat Layanan Administrasi Hukum Umum (AHU & Kenotariatan)
29. `KI.09` - Surat Fasilitasi & Pendampingan Kekayaan Intelektual (KI)
30. `HN.04.03` - Surat Pembinaan & Rekomendasi Bantuan Hukum (OBH / Posbankum)

## Akun Contoh (Seeder)
- Admin / Tata Usaha: `admin@instansi.local` / `password123`
- Pegawai: `pegawai@instansi.local` / `password123`
