@extends('layouts.app')

@section('title', ($isEdit ? 'Ubah Pegawai' : 'Tambah Pegawai') . ' | SI-NADIN')
@section('section_label', 'Data Pegawai')
@section('page_title', $isEdit ? 'Ubah Data Pegawai' : 'Tambah Data Pegawai')

@section('header_actions')
    <a href="{{ route('admin.pegawai.index') }}" data-kembali class="btn-secondary">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    <form
        data-halaman-formulir
        data-jaga-isian="{{ $errors->any() ? 'gagal' : '' }}"
        method="POST"
        action="{{ $isEdit ? route('admin.pegawai.update', $pegawai) : route('admin.pegawai.store') }}"
        class="max-w-3xl bg-white border border-neutral-200 rounded-xl p-6 sm:p-7 space-y-5"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="min-w-0">
                <label for="nip" class="field-label">NIP</label>
                <input
                    id="nip"
                    name="nip"
                    type="text"
                    required
                    value="{{ old('nip', $pegawai->nip) }}"
                    placeholder="Contoh: 198801012015031001"
                    @error('nip') aria-invalid="true" @enderror
                    class="field-input"
                >
                <x-galat untuk="nip" />
            </div>
            <div class="min-w-0">
                <label for="nama" class="field-label">Nama Lengkap beserta Gelar</label>
                <input
                    id="nama"
                    name="nama"
                    type="text"
                    required
                    value="{{ old('nama', $pegawai->nama) }}"
                    placeholder="Nama lengkap pegawai"
                    @error('nama') aria-invalid="true" @enderror
                    class="field-input"
                >
                <x-galat untuk="nama" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="min-w-0">
                <label for="pangkat_golongan" class="field-label">Pangkat / Golongan</label>
                <input
                    id="pangkat_golongan"
                    name="pangkat_golongan"
                    type="text"
                    required
                    value="{{ old('pangkat_golongan', $pegawai->pangkat_golongan) }}"
                    placeholder="Contoh: Penata Muda (III/a)"
                    @error('pangkat_golongan') aria-invalid="true" @enderror
                    class="field-input"
                >
                <x-galat untuk="pangkat_golongan" />
            </div>
            <div class="min-w-0">
                <label for="jabatan" class="field-label">Jabatan</label>
                <input
                    id="jabatan"
                    name="jabatan"
                    type="text"
                    required
                    value="{{ old('jabatan', $pegawai->jabatan) }}"
                    placeholder="Jabatan resmi"
                    @error('jabatan') aria-invalid="true" @enderror
                    class="field-input"
                >
                <x-galat untuk="jabatan" />
            </div>
        </div>

        <div class="min-w-0">
            <label for="unit_kerja" class="field-label">Unit Kerja / Bidang</label>
            <input
                id="unit_kerja"
                name="unit_kerja"
                type="text"
                required
                value="{{ old('unit_kerja', $pegawai->unit_kerja) }}"
                placeholder="Nama bidang atau bagian"
                @error('unit_kerja') aria-invalid="true" @enderror
                class="field-input"
            >
            <x-galat untuk="unit_kerja" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="min-w-0">
                <label for="email" class="field-label">Email (Opsional)</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $pegawai->email) }}"
                    placeholder="nama@instansi.local"
                    @error('email') aria-invalid="true" @enderror
                    class="field-input"
                >
                <x-galat untuk="email" />
            </div>
            <div class="min-w-0">
                <label for="telepon" class="field-label">Nomor Telepon (Opsional)</label>
                <input
                    id="telepon"
                    name="telepon"
                    type="tel"
                    value="{{ old('telepon', $pegawai->telepon) }}"
                    placeholder="Contoh: 081234567890"
                    @error('telepon') aria-invalid="true" @enderror
                    class="field-input"
                >
                <x-galat untuk="telepon" />
            </div>
        </div>

        <div class="pt-1">
            <input type="hidden" name="status_aktif" value="0">
            <label for="status_aktif" class="field-check">
                <input
                    id="status_aktif"
                    name="status_aktif"
                    type="checkbox"
                    value="1"
                    @checked(old('status_aktif', $pegawai->status_aktif))
                    aria-describedby="bantuan-status"
                >
                <span>Pegawai aktif</span>
            </label>
            <p id="bantuan-status" class="mt-1 text-xs text-[#52525B]">Pegawai nonaktif tidak muncul di formulir surat, dan akunnya tidak bisa dipakai masuk.</p>
            <x-galat untuk="status_aktif" />
        </div>

        <div class="pt-4 border-t border-neutral-200 flex items-center justify-end gap-2.5">
            <a href="{{ route('admin.pegawai.index') }}" data-kembali class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">
                {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pegawai' }}
            </button>
        </div>
    </form>
@endsection
