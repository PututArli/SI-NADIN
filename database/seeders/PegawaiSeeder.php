<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $daftarPegawai = [
            [
                'nip' => '198503122010121001',
                'nama' => 'Budi Santoso, S.H., M.H.',
                'pangkat_golongan' => 'Penata Tingkat I (III/d)',
                'jabatan' => 'Perancang Peraturan Perundang-undangan Ahli Muda',
                'unit_kerja' => 'Divisi Peraturan Perundang-undangan dan Pembinaan Hukum',
                'email' => 'pegawai@instansi.local',
                'telepon' => '081272000001',
                'status_aktif' => true,
            ],
            [
                'nip' => '198211242008012002',
                'nama' => 'Rina Kartika, S.E., M.M.',
                'pangkat_golongan' => 'Pembina (IV/a)',
                'jabatan' => 'Kepala Bagian Tata Usaha dan Umum',
                'unit_kerja' => 'Bagian Tata Usaha dan Umum',
                'email' => 'admin@instansi.local',
                'telepon' => '081272000002',
                'status_aktif' => true,
            ],
            [
                'nip' => '199106182017121003',
                'nama' => 'Dimas Pratama, S.H.',
                'pangkat_golongan' => 'Penata Muda Tingkat I (III/b)',
                'jabatan' => 'Analis Hukum Ahli Pertama',
                'unit_kerja' => 'Bidang Pelayanan Administrasi Hukum Umum (AHU)',
                'email' => 'dimas.pratama@lampung.kemenkum.local',
                'telepon' => '081272000003',
                'status_aktif' => true,
            ],
            [
                'nip' => '199309052019012004',
                'nama' => 'Siti Rahmawati, S.H.',
                'pangkat_golongan' => 'Penata Muda Tingkat I (III/b)',
                'jabatan' => 'Analis Kekayaan Intelektual Ahli Pertama',
                'unit_kerja' => 'Bidang Pelayanan Kekayaan Intelektual (KI)',
                'email' => 'siti.rahmawati@lampung.kemenkum.local',
                'telepon' => '081272000004',
                'status_aktif' => true,
            ],
            [
                'nip' => '199502272020121005',
                'nama' => 'Arif Nugroho, A.Md.Kom.',
                'pangkat_golongan' => 'Pengatur Tingkat I (II/d)',
                'jabatan' => 'Pengelola Kepegawaian dan Persuratan',
                'unit_kerja' => 'Bagian Tata Usaha dan Umum',
                'email' => 'arif.nugroho@lampung.kemenkum.local',
                'telepon' => '081272000005',
                'status_aktif' => true,
            ],
        ];

        $tersimpan = [];
        foreach ($daftarPegawai as $item) {
            $tersimpan[$item['nip']] = Pegawai::query()->updateOrCreate(
                ['nip' => $item['nip']],
                $item
            );
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@instansi.local'],
            [
                'name' => $tersimpan['198211242008012002']->nama,
                'password' => Hash::make(User::KATA_SANDI_CONTOH),
                'role' => 'admin',
                'pegawai_id' => $tersimpan['198211242008012002']->id,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'pegawai@instansi.local'],
            [
                'name' => $tersimpan['198503122010121001']->nama,
                'password' => Hash::make(User::KATA_SANDI_CONTOH),
                'role' => 'pegawai',
                'pegawai_id' => $tersimpan['198503122010121001']->id,
            ]
        );
    }
}
