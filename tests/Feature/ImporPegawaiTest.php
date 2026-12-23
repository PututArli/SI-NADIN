<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use Illuminate\Http\UploadedFile;
use Illuminate\Testing\TestResponse;
use Tests\KantorTestCase;

class ImporPegawaiTest extends KantorTestCase
{
    private const KEPALA = 'nip;nama;pangkat_golongan;jabatan;unit_kerja;email;telepon;status';

    private function impor(string $isi, string $nama = 'pegawai.csv'): TestResponse
    {
        return $this->actingAs($this->admin)
            ->from(route('admin.pegawai.impor'))
            ->post(route('admin.pegawai.impor.proses'), ['berkas' => UploadedFile::fake()->createWithContent($nama, $isi)]);
    }

    public function test_file_adds_new_employees_and_updates_existing_ones(): void
    {
        $lama = $this->pegawai->pegawai;
        $this->impor("\xEF\xBB\xBF" . self::KEPALA . "\r\n"
            . "=\"199001012015031001\";Ani Lestari;Penata Muda (III/a);Analis;Bagian Umum;;;\r\n"
            . "{$lama->nip};Budi Santoso, S.H.;{$lama->pangkat_golongan};Jabatan Baru;{$lama->unit_kerja};;;\r\n"
            . ";;;;;;;\r\n")
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.pegawai.index'))
            ->assertSessionHas('status', '1 pegawai ditambahkan, 1 diperbarui.');

        $this->assertTrue(Pegawai::query()->where('nip', '199001012015031001')->sole()->status_aktif);
        $this->assertSame('Jabatan Baru', $lama->fresh()->jabatan);
        $this->assertTrue($lama->fresh()->status_aktif);
        $this->assertSame('Budi Santoso, S.H.', $this->pegawai->fresh()->name);
    }

    public function test_comma_separated_windows_file_with_loose_headers_is_understood(): void
    {
        $isi = "NIP,Nama,Pangkat/Golongan,Jabatan,Unit Kerja,Status\n19900101 201503 1 002,\"Ren\xE9, S.H.\",III/a,Analis,Umum,Nonaktif\n";
        $this->impor($isi)->assertSessionHasNoErrors();
        $baru = Pegawai::query()->where('nip', '199001012015031002')->sole();
        $this->assertSame('René, S.H.', $baru->nama);
        $this->assertFalse($baru->status_aktif);
    }

    public function test_one_bad_row_stops_the_whole_import_and_names_the_row(): void
    {
        $jumlah = Pegawai::query()->count();
        $isi = self::KEPALA . "\n"
            . "199001012015031001;Ani;III/a;Analis;Umum;;;\n"
            . "1,99E+17;Beni;III/a;Analis;Umum;;;\n"
            . "199001012015031001;;III/a;Analis;Umum;salah;;mungkin\n"
            . "{$this->admin->pegawai->nip};Rina;IV/a;Kabag;Umum;;;nonaktif\n";
        $this->impor($isi);
        $this->get(route('admin.pegawai.impor'))->assertOk()->assertSee('Baris 3:');

        $this->impor($isi)
            ->assertRedirect(route('admin.pegawai.impor'))
            ->assertSessionHasErrors('berkas');

        $pesan = implode("\n", session('errors')->get('berkas'));
        foreach (['Baris 3: NIP terbaca', 'Baris 4: NIP 199001012015031001 sudah ada di baris 2', 'Baris 4: Nama lengkap', 'Baris 4: Format email', 'Baris 4: Status harus', 'Baris 5: Data ini terhubung'] as $bagian) {
            $this->assertStringContainsString($bagian, $pesan);
        }
        $this->assertSame($jumlah, Pegawai::query()->count());
    }

    public function test_wrong_files_are_explained(): void
    {
        $this->impor("kolom satu;kolom dua\n1;2\n")->assertSessionHasErrors('berkas');
        $this->assertStringContainsString('Baris pertama belum memuat kolom: nip', session('errors')->first('berkas'));
        $this->impor(self::KEPALA . "\n")->assertSessionHasErrors(['berkas' => 'Berkas ini belum berisi data pegawai.']);
        $this->impor('')->assertSessionHasErrors('berkas');
        $this->impor('PK', 'pegawai.xlsx')->assertSessionHasErrors('berkas');

        $contoh = $this->get(route('admin.pegawai.impor.contoh'))->assertOk()->getContent();
        $this->impor($contoh)->assertSessionHasErrors(['berkas' => 'Berkas ini belum berisi data pegawai.']);
    }
}
