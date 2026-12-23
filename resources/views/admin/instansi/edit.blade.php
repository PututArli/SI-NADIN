@extends('layouts.app')

@section('title', 'Instansi & Kop Surat | SI-NADIN')
@section('section_label', 'Kelola')
@section('page_title', 'Instansi & Kop Surat')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <form
            data-jaga-isian="{{ $errors->any() ? 'gagal' : '' }}"
            method="POST"
            action="{{ route('admin.instansi.update') }}"
            enctype="multipart/form-data"
            class="lg:col-span-7 min-w-0 bg-white border border-neutral-200 rounded-xl p-5 sm:p-7 space-y-7"
        >
            @csrf
            @method('PUT')

            <section class="space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#111827]">Kop Surat</h2>
                    <p class="mt-1 text-xs text-[#52525B]">Tulis nama dengan huruf biasa. Huruf kapital di kop dibuat otomatis.</p>
                </div>

                <div class="min-w-0">
                    <label for="nama_instansi" class="field-label">Nama Instansi</label>
                    <input id="nama_instansi" name="nama_instansi" type="text" required value="{{ old('nama_instansi', $instansi->nama_instansi) }}" @error('nama_instansi') aria-invalid="true" @enderror class="field-input">
                    <x-galat untuk="nama_instansi" />
                </div>

                <div class="min-w-0">
                    <label for="sub_instansi" class="field-label">Nama Kantor (Opsional)</label>
                    <input id="sub_instansi" name="sub_instansi" type="text" value="{{ old('sub_instansi', $instansi->sub_instansi) }}" @error('sub_instansi') aria-invalid="true" @enderror class="field-input">
                    <x-galat untuk="sub_instansi" />
                </div>

                <div class="min-w-0">
                    <label for="alamat" class="field-label">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="2" required @error('alamat') aria-invalid="true" @enderror class="field-textarea">{{ old('alamat', $instansi->alamat) }}</textarea>
                    <x-galat untuk="alamat" />
                </div>

                <div class="min-w-0">
                    <label for="kontak" class="field-label">Telepon, Surel, dan Laman (Opsional)</label>
                    <input id="kontak" name="kontak" type="text" value="{{ old('kontak', $instansi->kontak) }}" @error('kontak') aria-invalid="true" @enderror class="field-input">
                    <x-galat untuk="kontak" />
                </div>

                <div class="min-w-0">
                    <label for="logo" class="field-label">{{ $instansi->logo ? 'Ganti Logo' : 'Logo' }} (Opsional)</label>
                    <input id="logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp" aria-describedby="bantuan-logo" @error('logo') aria-invalid="true" @enderror class="field-file">
                    <p id="bantuan-logo" class="mt-1.5 text-xs text-[#52525B]">PNG, JPG, atau WEBP, maksimal 2 MB.</p>
                    <x-galat untuk="logo" />
                    @if ($instansi->logo)
                        <label for="hapus_logo" class="field-check">
                            <input id="hapus_logo" name="hapus_logo" type="checkbox" value="1">
                            <span>Hapus logo yang terpasang</span>
                        </label>
                    @endif
                </div>
            </section>

            <section class="pt-6 border-t border-neutral-200 space-y-4">
                <h2 class="text-base font-bold text-[#111827]">Kertas, Huruf, dan Tempat</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="min-w-0">
                        <label for="kota_instansi" class="field-label">Kota Penerbitan Surat</label>
                        <input id="kota_instansi" name="kota_instansi" type="text" required value="{{ old('kota_instansi', $instansi->kota_instansi) }}" @error('kota_instansi') aria-invalid="true" @enderror class="field-input">
                        <x-galat untuk="kota_instansi" />
                    </div>
                    <div class="min-w-0">
                        <label for="ukuran_kertas" class="field-label">Ukuran Kertas Bawaan</label>
                        <select id="ukuran_kertas" name="ukuran_kertas" class="field-select">
                            <option value="A4" @selected(old('ukuran_kertas', $instansi->ukuran_kertas) === 'A4')>A4 (210 x 297 mm)</option>
                            <option value="F4" @selected(old('ukuran_kertas', $instansi->ukuran_kertas) === 'F4')>F4 / Folio (215 x 330 mm)</option>
                        </select>
                    </div>
                </div>
                <div class="min-w-0">
                    <label for="font_dokumen" class="field-label">Huruf Surat</label>
                    <select id="font_dokumen" name="font_dokumen" class="field-select">
                        @foreach (['Arial' => 'Arial 12 (sesuai Permenkum 3/2025)', 'Bookman Old Style' => 'Bookman Old Style 12', 'Times New Roman' => 'Times New Roman 12'] as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(old('font_dokumen', $instansi->font_dokumen ?: 'Arial') === $nilai)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-xs text-[#52525B]">Sumber: <x-tautan-regulasi kunci="permenkum-3-2025" class="inline-block py-1" />, Pasal 94. Surat edaran selalu memakai Bookman Old Style.</p>
                </div>
            </section>

            <section class="pt-6 border-t border-neutral-200 space-y-4">
                <h2 class="text-base font-bold text-[#111827]">Nomor Surat</h2>
                <div class="min-w-0">
                    <label for="kode_wilayah" class="field-label">Kode Wilayah</label>
                    <input id="kode_wilayah" name="kode_wilayah" type="text" required value="{{ old('kode_wilayah', $instansi->kode_wilayah ?: 'W.9') }}" @error('kode_wilayah') aria-invalid="true" @enderror class="field-input font-mono sm:max-w-40">
                    <p class="mt-1.5 text-xs text-[#52525B]">W.9 adalah kode Lampung. Sumber: <x-tautan-regulasi kunci="permenkumham-5-2022" class="inline-block py-1" />, Lampiran halaman 10.</p>
                    <x-galat untuk="kode_wilayah" />
                </div>
                <div class="min-w-0">
                    <label for="format_nomor_default" class="field-label">Pola Nomor</label>
                    <input id="format_nomor_default" name="format_nomor_default" type="text" required value="{{ old('format_nomor_default', $instansi->format_nomor_default) }}" aria-describedby="bantuan-pola" @error('format_nomor_default') aria-invalid="true" @enderror class="field-input font-mono">
                    <x-galat untuk="format_nomor_default" />
                    <div id="bantuan-pola" class="mt-1.5 text-xs text-[#52525B] leading-relaxed">
                        <p>Bagian yang bisa dipakai:
                            @foreach (['kode_wilayah', 'kode_surat', 'nomor_urut', 'bulan_romawi', 'bulan_angka', 'tahun'] as $bagian)
                                <code class="bg-neutral-100 px-1 py-0.5 rounded">&#123;&#123;{{ $bagian }}&#125;&#125;</code>
                            @endforeach
                        </p>
                        <p class="mt-1">Pola bawaan menghasilkan nomor seperti <strong class="font-mono text-[#111827]">W.9-UM.01.01-1</strong>. Sumber: <x-tautan-regulasi kunci="permenkum-3-2025" class="inline-block py-1" />, Pasal 81 sampai 83.</p>
                    </div>
                </div>
            </section>

            <section class="pt-6 border-t border-neutral-200 space-y-4">
                <h2 class="text-base font-bold text-[#111827]">Pejabat Penandatangan</h2>
                <div class="min-w-0">
                    <label for="nama_penandatangan" class="field-label">Nama Pejabat</label>
                    <input id="nama_penandatangan" name="nama_penandatangan" type="text" required value="{{ old('nama_penandatangan', $instansi->nama_penandatangan) }}" aria-describedby="bantuan-pejabat" @error('nama_penandatangan') aria-invalid="true" @enderror class="field-input">
                    <p id="bantuan-pejabat" class="mt-1.5 text-xs text-[#52525B]">Tanpa gelar, dengan huruf biasa.</p>
                    <x-galat untuk="nama_penandatangan" />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="min-w-0">
                        <label for="jabatan_penandatangan" class="field-label">Jabatan</label>
                        <input id="jabatan_penandatangan" name="jabatan_penandatangan" type="text" required value="{{ old('jabatan_penandatangan', $instansi->jabatan_penandatangan) }}" @error('jabatan_penandatangan') aria-invalid="true" @enderror class="field-input">
                        <x-galat untuk="jabatan_penandatangan" />
                    </div>
                    <div class="min-w-0">
                        <label for="nip_penandatangan" class="field-label">NIP (Opsional)</label>
                        <input id="nip_penandatangan" name="nip_penandatangan" type="text" value="{{ old('nip_penandatangan', $instansi->nip_penandatangan) }}" @error('nip_penandatangan') aria-invalid="true" @enderror class="field-input">
                        <x-galat untuk="nip_penandatangan" />
                    </div>
                </div>
            </section>

            <section class="pt-6 border-t border-neutral-200 space-y-4">
                <h2 class="text-base font-bold text-[#111827]">Persetujuan dan Tanda Tangan</h2>

                <div>
                    <input type="hidden" name="wajib_persetujuan_admin" value="0">
                    <label for="wajib_persetujuan_admin" class="field-check">
                        <input id="wajib_persetujuan_admin" name="wajib_persetujuan_admin" type="checkbox" value="1" aria-describedby="bantuan-persetujuan" @checked(old('wajib_persetujuan_admin', $instansi->wajib_persetujuan_admin))>
                        <span>Surat pegawai harus disetujui Admin TU</span>
                    </label>
                    <p id="bantuan-persetujuan" class="mt-1 text-xs text-[#52525B]">Jika dimatikan, surat pegawai langsung terbit dan bernomor.</p>
                </div>

                <div class="min-w-0">
                    <label for="mode_ttd" class="field-label">Tanda Tangan di Surat Terbit</label>
                    <select id="mode_ttd" name="mode_ttd" class="field-select">
                        @foreach (['manual' => 'Ruang kosong untuk tanda tangan basah', 'gambar' => 'Gambar tanda tangan atau stempel', 'elektronik' => 'Kode verifikasi internal (bukan TTE tersertifikasi)'] as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(old('mode_ttd', $instansi->mode_ttd ?: 'manual') === $nilai)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-xs text-[#52525B]">Penerima bisa memeriksa kodenya di <a href="{{ route('verifikasi') }}" target="_blank" rel="noopener" class="tautan-aksi text-xs">halaman verifikasi</a>.</p>
                    <x-galat untuk="mode_ttd" />
                </div>

                <div class="min-w-0">
                    <label for="gambar_ttd" class="field-label">{{ $instansi->gambar_ttd ? 'Ganti Gambar Tanda Tangan' : 'Gambar Tanda Tangan' }} (Opsional)</label>
                    <input id="gambar_ttd" name="gambar_ttd" type="file" accept="image/png,image/jpeg,image/webp" aria-describedby="bantuan-ttd" @error('gambar_ttd') aria-invalid="true" @enderror class="field-file">
                    <p id="bantuan-ttd" class="mt-1.5 text-xs text-[#52525B]">Maksimal 2 MB. PNG dengan latar transparan memberi hasil paling rapi.</p>
                    <x-galat untuk="gambar_ttd" />
                    @if ($instansi->gambar_ttd)
                        <label for="hapus_ttd" class="field-check">
                            <input id="hapus_ttd" name="hapus_ttd" type="checkbox" value="1">
                            <span>Hapus gambar yang terpasang</span>
                        </label>
                    @endif
                </div>
            </section>

            <div class="pt-4 border-t border-neutral-200 flex justify-end">
                <button type="submit" class="btn-primary">Simpan Pengaturan</button>
            </div>
        </form>

        <div class="lg:col-span-5 min-w-0 lg:sticky lg:top-24 space-y-5">
            <section class="space-y-2">
                <h2 class="text-sm font-bold text-[#111827] px-1">Kop yang Tersimpan</h2>
                <div class="keep-paper bg-white text-[#111827] border border-neutral-200 rounded-xl p-5 sm:p-6" style="font-family: {{ $instansi->cssFontFamily() }};">
                    @include('surat.partials.kop', ['bentuk' => \App\Support\BentukNaskah::untuk('umum'), 'logoSrc' => $instansi->logoUrl()])
                </div>
            </section>
            <section class="space-y-2">
                <h2 class="text-sm font-bold text-[#111827] px-1">Tanda Tangan yang Tersimpan</h2>
                <div class="keep-paper bg-white text-[#111827] border border-neutral-200 rounded-xl p-5 sm:p-6 text-sm" style="font-family: {{ $instansi->cssFontFamily() }};">
                    @include('surat.partials.tanda-tangan', ['bentuk' => \App\Support\BentukNaskah::untuk('umum'), 'tanggal' => now()->translatedFormat('j F Y'), 'ttdSrc' => $instansi->ttdUrl(), 'kode' => 'CONTOH'])
                </div>
            </section>
            <p class="text-xs text-[#52525B] px-1">Contoh ini berubah setelah pengaturan disimpan. Surat yang sudah terbit tidak ikut berubah.</p>
        </div>
    </div>
@endsection
