@extends('layouts.app')

@section('title', 'Akun Saya | SI-NADIN')
@section('section_label', $akun->labelPeran())
@section('page_title', 'Akun Saya')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start max-w-5xl">
        <section class="bg-white border border-neutral-200 rounded-xl p-6 sm:p-7">
            <h2 class="text-base font-bold text-[#111827]">Ganti Kata Sandi</h2>
            <p class="mt-1 text-sm text-[#52525B]">Setelah diganti, perangkat lain yang memakai akun ini harus masuk lagi.</p>

            <form method="POST" action="{{ route('akun-saya.sandi') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                {{-- Pengelola kata sandi peramban memakai kolom ini untuk memperbarui akun yang benar. --}}
                <input type="text" name="email" value="{{ $akun->email }}" autocomplete="username" readonly hidden>
                <x-isian-sandi nama="sandi_lama" label="Kata Sandi Saat Ini" autocomplete="current-password" />
                <x-isian-sandi nama="sandi_baru" label="Kata Sandi Baru" autocomplete="new-password" bantuan="Minimal 8 karakter, berisi huruf dan angka." />
                <x-isian-sandi nama="sandi_baru_confirmation" label="Ulangi Kata Sandi Baru" autocomplete="new-password" />
                <button type="submit" class="btn-primary">Ganti Kata Sandi</button>
            </form>
        </section>

        <div class="space-y-6">
            <section class="bg-white border border-neutral-200 rounded-xl p-6 sm:p-7">
                <h2 class="text-base font-bold text-[#111827]">Data Akun</h2>
                <dl class="mt-3 daftar-rincian">
                    <div><dt>Nama</dt><dd>{{ $akun->name }}</dd></div>
                    <div><dt>Email</dt><dd class="break-all">{{ $akun->email }}</dd></div>
                    @if ($akun->pegawai)
                        <div><dt>NIP</dt><dd class="font-mono">{{ $akun->pegawai->nip }}</dd></div>
                        <div><dt>Pangkat / Golongan</dt><dd>{{ $akun->pegawai->pangkat_golongan }}</dd></div>
                        <div><dt>Jabatan</dt><dd>{{ $akun->pegawai->jabatan }}</dd></div>
                        <div><dt>Unit Kerja</dt><dd>{{ $akun->pegawai->unit_kerja }}</dd></div>
                    @endif
                </dl>
                <p class="mt-3 text-sm text-[#52525B]">
                    @if ($akun->isAdmin() && $akun->pegawai)
                        Data ini diambil dari Data Pegawai.
                        <a href="{{ route('admin.pegawai.edit', $akun->pegawai) }}" class="tautan-aksi">Ubah data pegawai</a>
                    @elseif (! $akun->isAdmin())
                        Jika ada yang keliru, minta Admin Tata Usaha memperbaikinya.
                    @endif
                </p>
            </section>

            @if ($jumlahSesiLain > 0)
                <section class="bg-white border border-neutral-200 rounded-xl p-6 sm:p-7">
                    <h2 class="text-base font-bold text-[#111827]">Perangkat Lain</h2>
                    <p class="mt-1 text-sm text-[#52525B]">Akun ini juga tercatat masuk di {{ $jumlahSesiLain }} perangkat atau peramban lain.</p>
                    <form
                        method="POST"
                        action="{{ route('akun-saya.tutup-sesi') }}"
                        class="mt-4"
                        data-konfirmasi-judul="Keluarkan perangkat lain?"
                        data-konfirmasi="Isian surat yang belum disimpan di perangkat itu akan hilang."
                        data-konfirmasi-tombol="Keluarkan"
                    >
                        @csrf
                        <button type="submit" class="btn-secondary">Keluarkan Perangkat Lain</button>
                    </form>
                </section>
            @endif
        </div>
    </div>
@endsection
