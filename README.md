# SI-NADIN (Sistem Informasi Naskah Dinas Kanwil Kementerian Hukum Lampung)

Aplikasi web pembuatan, persetujuan, pengarsipan, dan cetak naskah dinas pegawai untuk **Kantor Wilayah Kementerian Hukum Republik Indonesia Provinsi Lampung** yang mengacu pada [Permenkum RI Nomor 3 Tahun 2025 tentang Tata Naskah Dinas Kementerian Hukum](https://peraturan.bpk.go.id/Details/314768) dan [Permenkum RI Nomor 16 Tahun 2026 tentang Organisasi dan Tata Kerja di Lingkungan Kementerian Hukum](https://peraturan.bpk.go.id/Details/359713).

## Fitur Utama
- **Katalog Template Dinamis (29 template aktif dalam 5 kategori):** antara lain Surat Tugas multi-pegawai (`UM.01.01`), Surat Dinas Resmi (`UM.01.01`), Nota Dinas Internal (`UM.01.01`), Surat Izin Tidak Masuk Kerja (`KP.08.05`), Surat Permohonan Cuti ASN (`KP.09.04`), dan Surat Keterangan Aktif Bekerja (`KP.08.01`). Kode klasifikasi mengikuti [Permenkumham Nomor 5 Tahun 2022](https://peraturan.bpk.go.id/Details/203714).
- **Auto-Fill Data Pegawai & Multi-Pegawai:** pengisian identitas otomatis dari master pegawai serta tabel penugasan multi-pegawai.
- **Pratinjau Kertas Langsung (Live Preview):** tampilan real-time kertas A4/F4 lengkap dengan kop surat Kanwil Lampung, huruf Arial 12pt (Bookman Old Style untuk surat edaran), dan margin resmi (`2 cm / 2,5 cm / 3 cm / 2 cm`).
- **Alur Persetujuan Admin TU & Tanda Tangan Otomatis:** pengajuan pegawai masuk antrean persetujuan; setelah disetujui Admin TU, nomor resmi `W.9-...` dan blok tanda tangan langsung diterbitkan (ruang TTD basah sebagai bawaan, gambar tanda tangan, atau kode verifikasi internal yang bukan TTE tersertifikasi).
- **Draf, Notifikasi, dan Perbaikan:** isian bisa disimpan sebagai draf, Admin TU diberi tahu saat ada pengajuan, dan pegawai diberi tahu saat suratnya disetujui atau ditolak. Surat yang ditolak diperbaiki langsung pada pengajuan yang sama.
- **Pesan dan Konfirmasi:** pesan singkat setelah setiap tindakan, dialog konfirmasi sebelum menghapus, dan peringatan saat meninggalkan isian yang belum disimpan.
- **Akun Masuk:** Admin TU membuat akun dengan kata sandi sementara yang wajib diganti. Pengguna bisa mengganti kata sandi sendiri dan mengeluarkan perangkat lain.
- **Surat Terhapus dan Log Aktivitas:** surat yang dihapus bisa dipulihkan dengan nomor yang sama, dan kegiatan penting tercatat di halaman Log Aktivitas.
- **Impor dan Unduh CSV:** data pegawai bisa diimpor dari CSV, dan daftar arsip bisa diunduh sebagai CSV.
- **Verifikasi Surat (`/verifikasi`):** penerima surat memeriksa kode verifikasi tanpa perlu masuk.
- **Khusus Komputer:** di ponsel, aplikasi menampilkan peringatan untuk membuka lewat komputer. Hanya halaman verifikasi yang tetap bisa dipakai.
- **Editor Template Visual Admin:** 2 kolom dengan 3 tab (`Editor Isi Surat`, `Kolom Form`, `Info & Pengaturan`) dan pratinjau kertas langsung.
- **Cetak Langsung & Ekspor Dokumen:** cetak langsung dari browser (`@media print`), ekspor PDF (DomPDF), ekspor DOCX editable (PhpWord), serta arsip surat dengan filter lengkap dan fitur **Buat Serupa**.
- **Keamanan Aplikasi:** proteksi sesi & anti-cache tombol Back pasca logout, rate limiter brute-force login, pencabutan sesi otomatis akun nonaktif, HTML sanitizer anti Stored XSS, HTTP Security Headers (CSP, X-Frame-Options, nosniff), validasi MIME unggahan, penguncian arsip terbit, halaman error khusus (`403/404/419/429/500`), dan log audit keamanan di `storage/logs/security-*.log`.

## Menjalankan Secara Lokal (Laragon)
1. Salin `.env.example` ke `.env` dan pastikan database MySQL `si_nadin` sudah dibuat di Laragon.
2. Jalankan instalasi & migrasi:
   ```bash
   composer install
   npm install && npm run build
   php artisan migrate --seed
   php artisan storage:link
   ```
3. Jalankan server lokal (`php artisan serve` atau melalui virtual host Laragon).

Jangan jalankan `php artisan migrate:fresh` pada database yang sudah dipakai, karena perintah itu menghapus semua surat. Untuk memperbarui aplikasi, cadangkan database lalu jalankan `php artisan migrate`.

Sebelum dipakai di jaringan kantor, isi `APP_URL` di `.env` dengan alamat yang dibuka pengguna. Alamat itu tercetak di kaki surat sebagai tempat memeriksa kode verifikasi.

## Akun Contoh Bawaan (Seeder)
- **Admin Tata Usaha:** `admin@instansi.local` / `password123`
- **Pegawai:** `pegawai@instansi.local` / `password123`

Ganti kedua kata sandi ini sebelum aplikasi dipakai.

Dokumentasi arsitektur dan status modul terbaru tersedia di [PROJECT_STATUS.md](PROJECT_STATUS.md).
