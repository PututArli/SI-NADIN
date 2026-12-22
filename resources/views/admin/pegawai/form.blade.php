@extends('layouts.app')

@section('title', ($isEdit ? 'Ubah Pegawai' : 'Tambah Pegawai') . ' | SI-NADIN')
@section('section_label', 'Master Data Pegawai')
@section('page_title', $isEdit ? 'Ubah Data Pegawai' : 'Tambah Data Pegawai')

@section('header_actions')
    <a href="{{ route('admin.pegawai.index') }}" data-kembali class="btn-secondary">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    <form
        data-halaman-formulir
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
                    class="field-input"
                >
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
                    class="field-input"
                >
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
                    class="field-input"
                >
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
                    class="field-input"
                >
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
                class="field-input"
            >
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
                    class="field-input"
                >
            </div>
            <div class="min-w-0">
                <label for="telepon" class="field-label">Nomor Telepon (Opsional)</label>
                <input
                    id="telepon"
                    name="telepon"
                    type="text"
                    value="{{ old('telepon', $pegawai->telepon) }}"
                    placeholder="08xxxxxxxxxx"
                    class="field-input"
                >
            </div>
        </div>

        <div class="pt-1">
            <label for="status_aktif" class="inline-flex items-center gap-2.5 text-sm text-[#111827]">
                <input
                    id="status_aktif"
                    name="status_aktif"
                    type="checkbox"
                    value="1"
                    @checked(old('status_aktif', $pegawai->status_aktif))
                    class="w-4 h-4 rounded border-[#8B929E]"
                >
                <span>Pegawai berstatus aktif (muncul pada pilihan isi otomatis surat)</span>
            </label>
        </div>

        <div class="pt-4 border-t border-neutral-200 flex items-center justify-end gap-2.5">
            <a href="{{ route('admin.pegawai.index') }}" data-kembali class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data Pegawai' }}
            </button>
        </div>
    </form>
@endsection
