@extends('layouts.app')

@section('title', ($isEdit ? 'Ubah Akun' : 'Buat Akun') . ' | SI-NADIN')
@section('section_label', 'Akun Masuk')
@section('page_title', $isEdit ? 'Ubah Akun ' . $akun->name : 'Buat Akun')

@section('header_actions')
    <a href="{{ route('admin.akun.index') }}" data-kembali class="btn-secondary">Kembali ke Daftar</a>
@endsection

@section('content')
    @if (! $isEdit && $pegawaiTanpaAkun->isEmpty())
        <section class="max-w-2xl bg-white border border-neutral-200 rounded-xl px-6 py-12 text-center">
            <p class="text-base font-semibold text-[#111827]">Semua pegawai aktif sudah punya akun.</p>
            <p class="text-sm text-[#52525B] mt-1">Tambahkan data pegawainya dulu, lalu buat akunnya di sini.</p>
            <a href="{{ route('admin.pegawai.create') }}" class="btn-primary mt-4">Tambah Pegawai</a>
        </section>
    @else
        @php($akunSendiri = $isEdit && $akun->is(auth()->user()))
        <form
            data-halaman-formulir
            data-jaga-isian="{{ $errors->any() ? 'gagal' : '' }}"
            method="POST"
            action="{{ $isEdit ? route('admin.akun.update', $akun) : route('admin.akun.store') }}"
            class="max-w-2xl bg-white border border-neutral-200 rounded-xl p-6 sm:p-7 space-y-5"
            x-data="{
                emailPegawai: @js($pegawaiTanpaAkun->pluck('email', 'id')),
                isiEmail(id) { this.$refs.email.value = this.emailPegawai[id] || ''; },
            }"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
                <div>
                    <p class="field-label">Pemilik Akun</p>
                    <p class="text-sm text-[#111827]">{{ $akun->name }}</p>
                    @if ($akun->pegawai)
                        <p class="text-xs text-[#52525B]">Nama mengikuti <a href="{{ route('admin.pegawai.edit', $akun->pegawai) }}" class="tautan-aksi text-xs">data pegawai</a>.</p>
                    @endif
                </div>
            @else
                <div class="min-w-0">
                    <label for="pegawai_id" class="field-label">Pemilik Akun</label>
                    <select id="pegawai_id" name="pegawai_id" required @change="isiEmail($event.target.value)" @error('pegawai_id') aria-invalid="true" @enderror class="field-select">
                        <option value="">Pilih pegawai</option>
                        @foreach ($pegawaiTanpaAkun as $p)
                            <option value="{{ $p->id }}" @selected((string) old('pegawai_id') === (string) $p->id)>{{ $p->nama }} ({{ $p->nip }})</option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-xs text-[#52525B]">Hanya pegawai aktif yang belum punya akun.</p>
                    <x-galat untuk="pegawai_id" />
                </div>
            @endif

            <div class="min-w-0">
                <label for="email" class="field-label">Email untuk Masuk</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    x-ref="email"
                    required
                    maxlength="150"
                    autocomplete="off"
                    value="{{ old('email', $akun->email) }}"
                    @error('email') aria-invalid="true" @enderror
                    class="field-input"
                >
                <x-galat untuk="email" />
            </div>

            <fieldset>
                <legend class="field-label">Peran</legend>
                @if ($akunSendiri)
                    <input type="hidden" name="role" value="{{ $akun->role }}">
                    <input type="hidden" name="status_aktif" value="1">
                    <p class="text-sm text-[#111827]">{{ $akun->labelPeran() }}</p>
                    <p class="text-xs text-[#52525B]">Peran dan status akun Anda sendiri hanya bisa diubah oleh Admin lain.</p>
                @else
                    <label class="field-check items-start">
                        <input type="radio" name="role" value="pegawai" required @checked(old('role', $akun->role) === 'pegawai')>
                        <span>Pegawai<span class="block text-xs text-[#52525B]">Membuat surat dan melihat arsipnya sendiri.</span></span>
                    </label>
                    <label class="field-check items-start">
                        <input type="radio" name="role" value="admin" required @checked(old('role', $akun->role) === 'admin')>
                        <span>Admin Tata Usaha<span class="block text-xs text-[#52525B]">Menyetujui surat serta mengatur pegawai, akun, template, dan kop.</span></span>
                    </label>
                @endif
                <x-galat untuk="role" />
            </fieldset>

            @if ($isEdit && ! $akunSendiri)
                <div>
                    <input type="hidden" name="status_aktif" value="0">
                    <label for="status_aktif" class="field-check">
                        <input id="status_aktif" name="status_aktif" type="checkbox" value="1" @checked(old('status_aktif', $akun->status_aktif)) aria-describedby="bantuan-status">
                        <span>Akun aktif</span>
                    </label>
                    <p id="bantuan-status" class="mt-1 text-xs text-[#52525B]">Akun nonaktif langsung dikeluarkan dan tidak bisa masuk. Suratnya tetap ada di arsip.</p>
                </div>
            @endif

            @unless ($isEdit)
                <p class="text-sm text-[#52525B]">Kata sandi sementara dibuat otomatis dan ditampilkan setelah akun jadi.</p>
            @endunless

            <div class="pt-4 border-t border-neutral-200 flex items-center justify-end gap-2.5">
                <a href="{{ route('admin.akun.index') }}" data-kembali class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun' }}</button>
            </div>
        </form>
    @endif
@endsection
