<?php

namespace App\Services;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImporPegawaiService
{
    public const BATAS_BARIS = 1000;

    /** Kolom => [wajib, penjelasan di halaman impor]. */
    public const KOLOM = [
        'nip' => [true, 'Pegawai dengan NIP yang sudah ada diperbarui, NIP baru ditambahkan.'],
        'nama' => [true, 'Nama lengkap dengan gelar.'],
        'pangkat_golongan' => [true, 'Contoh: Penata Muda (III/a).'],
        'jabatan' => [true, ''],
        'unit_kerja' => [true, ''],
        'email' => [false, ''],
        'telepon' => [false, ''],
        'status' => [false, 'Isi aktif atau nonaktif. Jika kosong, pegawai baru aktif dan status pegawai lama tidak berubah.'],
    ];

    private const BATAS_PESAN = 20;

    public function __construct(
        private readonly PegawaiService $pegawaiService
    ) {
    }

    public function contoh(): string
    {
        return "\xEF\xBB\xBF" . implode(';', array_keys(self::KOLOM)) . "\r\n";
    }

    /**
     * Semua baris diperiksa lebih dulu. Satu baris salah membatalkan seluruh impor.
     *
     * @return array{ditambah: int, diperbarui: int}
     */
    public function impor(UploadedFile $berkas, User $pelaku): array
    {
        $baris = $this->baca($berkas);
        $masalah = [];
        $data = [];
        $nomorPertama = [];

        foreach ($baris as $nomor => $isi) {
            [$siap, $pesan] = $this->periksa($isi, $pelaku);
            $nip = $siap['nip'] ?? '';
            if ($nip !== '' && isset($nomorPertama[$nip])) {
                $pesan[] = "NIP {$nip} sudah ada di baris {$nomorPertama[$nip]}.";
            }
            $nomorPertama[$nip] ??= $nomor;
            foreach ($pesan as $satu) {
                $masalah[] = "Baris {$nomor}: {$satu}";
            }
            $data[] = $siap;
        }

        if ($masalah !== []) {
            $sisa = count($masalah) - self::BATAS_PESAN;
            $masalah = array_slice($masalah, 0, self::BATAS_PESAN);
            if ($sisa > 0) {
                $masalah[] = "Masih ada {$sisa} masalah lain di baris berikutnya.";
            }
            throw ValidationException::withMessages(['berkas' => $masalah]);
        }

        return DB::transaction(function () use ($data): array {
            $hasil = ['ditambah' => 0, 'diperbarui' => 0];
            foreach ($data as $isi) {
                $pegawai = Pegawai::query()->where('nip', $isi['nip'])->first();
                if ($pegawai) {
                    $this->pegawaiService->update($pegawai, $isi);
                    $hasil['diperbarui']++;
                } else {
                    $this->pegawaiService->create($isi + ['status_aktif' => true]);
                    $hasil['ditambah']++;
                }
            }

            return $hasil;
        });
    }

    /** @return array<int, array<string, string>> Kunci adalah nomor baris di berkas. */
    private function baca(UploadedFile $berkas): array
    {
        $isi = (string) file_get_contents($berkas->getRealPath());
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', $isi);
        if (! mb_check_encoding($isi, 'UTF-8')) {
            $isi = mb_convert_encoding($isi, 'UTF-8', 'Windows-1252');
        }

        $aliran = fopen('php://temp', 'r+b');
        fwrite($aliran, $isi);
        rewind($aliran);
        $pemisah = $this->pemisah((string) strtok($isi, "\r\n"));

        $kepala = array_map(
            static fn (?string $judul): string => Str::slug(str_replace('/', ' ', (string) $judul), '_'),
            fgetcsv($aliran, null, $pemisah, '"', '') ?: []
        );
        $kurang = array_diff(array_keys(array_filter(self::KOLOM, static fn (array $kolom): bool => $kolom[0])), $kepala);
        if ($kurang !== []) {
            throw ValidationException::withMessages([
                'berkas' => 'Baris pertama belum memuat kolom: ' . implode(', ', $kurang) . '. Pakai berkas contoh supaya nama kolomnya cocok.',
            ]);
        }

        $baris = [];
        $nomor = 1;
        while (($nilai = fgetcsv($aliran, null, $pemisah, '"', '')) !== false) {
            $nomor++;
            if (trim(implode('', $nilai)) === '') {
                continue;
            }
            if (count($baris) >= self::BATAS_BARIS) {
                throw ValidationException::withMessages([
                    'berkas' => 'Satu berkas paling banyak ' . self::BATAS_BARIS . ' pegawai. Bagi datanya ke beberapa berkas.',
                ]);
            }
            foreach (array_keys(self::KOLOM) as $kolom) {
                $letak = array_search($kolom, $kepala, true);
                $baris[$nomor][$kolom] = $letak === false ? '' : trim((string) ($nilai[$letak] ?? ''));
            }
        }
        fclose($aliran);

        if ($baris === []) {
            throw ValidationException::withMessages(['berkas' => 'Berkas ini belum berisi data pegawai.']);
        }

        return $baris;
    }

    private function pemisah(string $barisPertama): string
    {
        $jumlah = [];
        foreach ([';', ',', "\t"] as $calon) {
            $jumlah[$calon] = substr_count($barisPertama, $calon);
        }
        arsort($jumlah);

        return (string) array_key_first($jumlah);
    }

    /** @return array{0: array<string, mixed>, 1: array<int, string>} */
    private function periksa(array $isi, User $pelaku): array
    {
        // Excel kadang menyimpan teks angka sebagai ="1985..." agar tidak diubah menjadi bilangan.
        $isi['nip'] = preg_replace('/^="?(.*?)"?$/', '$1', $isi['nip']);
        if (preg_match('/^[\d\s]+$/', $isi['nip']) === 1) {
            $isi['nip'] = preg_replace('/\s+/', '', $isi['nip']);
        }

        $pesan = [];
        if (preg_match('/^\d+([.,]\d+)?E\+?\d+$/i', $isi['nip']) === 1) {
            $pesan[] = "NIP terbaca {$isi['nip']} karena Excel mengubahnya menjadi bilangan. Atur kolom NIP ke format Teks, ketik ulang NIP-nya, lalu simpan lagi.";
        }

        $status = Str::lower($isi['status']);
        unset($isi['status']);
        if (! in_array($status, ['', 'aktif', 'nonaktif'], true)) {
            $pesan[] = 'Status harus aktif atau nonaktif.';
        } elseif ($status !== '') {
            $isi['status_aktif'] = $status === 'aktif';
        }
        if ($status === 'nonaktif' && $isi['nip'] !== '' && $isi['nip'] === $pelaku->pegawai?->nip) {
            $pesan[] = 'Data ini terhubung dengan akun Anda, jadi tidak bisa dinonaktifkan.';
        }

        $isi['email'] = $isi['email'] ?: null;
        $isi['telepon'] = $isi['telepon'] ?: null;
        $aturan = PegawaiService::aturan();
        unset($aturan['status_aktif']);

        return [$isi, [...$pesan, ...Validator::make($isi, $aturan, PegawaiService::pesan())->errors()->all()]];
    }
}
