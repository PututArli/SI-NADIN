@extends('layouts.app')

@section('title', 'Pengaturan Instansi | SI-NADIN')
@section('section_label', 'Tata Usaha')
@section('page_title', 'Pengaturan Instansi & Kop Surat')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <form
            method="POST"
            action="{{ route('admin.instansi.update') }}"
            enctype="multipart/form-data"
            class="lg:col-span-7 min-w-0 bg-white border border-neutral-200 rounded-xl p-6 sm:p-7 space-y-7"
        >
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <h2 class="text-sm font-bold text-[#111827]">Identitas Kop Surat</h2>

                <div class="min-w-0">
                    <label for="nama_instansi" class="field-label">Nama Instansi Utama</label>
                    <input
                        id="nama_instansi"
                        name="nama_instansi"
                        type="text"
                        required
                        value="{{ old('nama_instansi', $instansi->nama_instansi) }}"
                        class="field-input"
                    >
                </div>

                <div class="min-w-0">
                    <label for="sub_instansi" class="field-label">Sub Instansi / Unit Dinas</label>
                    <input
                        id="sub_instansi"
                        name="sub_instansi"
                        type="text"
                        value="{{ old('sub_instansi', $instansi->sub_instansi) }}"
                        class="field-input"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="min-w-0">
                        <label for="kota_instansi" class="field-label">Kota / Tempat Surat</label>
                        <input
                            id="kota_instansi"
                            name="kota_instansi"
                            type="text"
                            required
                            value="{{ old('kota_instansi', $instansi->kota_instansi) }}"
                            class="field-input"
                        >
                    </div>

                    <div class="min-w-0">
                        <label for="ukuran_kertas" class="field-label">Ukuran Kertas Bawaan</label>
                        <select id="ukuran_kertas" name="ukuran_kertas" class="field-select">
                            <option value="A4" @selected(old('ukuran_kertas', $instansi->ukuran_kertas) === 'A4')>A4 (210 x 297 mm)</option>
                            <option value="F4" @selected(old('ukuran_kertas', $instansi->ukuran_kertas) === 'F4')>F4 / Folio (215 x 330 mm)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="min-w-0">
                        <label for="kode_wilayah" class="field-label">Kode Wilayah / Satuan Kerja</label>
                        <input
                            id="kode_wilayah"
                            name="kode_wilayah"
                            type="text"
                            required
                            value="{{ old('kode_wilayah', $instansi->kode_wilayah ?: 'W.9') }}"
                            placeholder="Contoh: W.9"
                            class="field-input font-mono"
                        >
                    </div>

                    <div class="min-w-0">
                        <label for="font_dokumen" class="field-label">Jenis Huruf Naskah Dinas</label>
                        <select id="font_dokumen" name="font_dokumen" class="field-select">
                            <option value="Arial" @selected(old('font_dokumen', $instansi->font_dokumen ?: 'Arial') === 'Arial')>Arial 12pt (Standar Korespondensi Permenkum 3/2025)</option>
                            <option value="Bookman Old Style" @selected(old('font_dokumen', $instansi->font_dokumen) === 'Bookman Old Style')>Bookman Old Style 12pt (Pengaturan &amp; Penetapan)</option>
                            <option value="Times New Roman" @selected(old('font_dokumen', $instansi->font_dokumen) === 'Times New Roman')>Times New Roman 12pt</option>
                        </select>
                    </div>
                </div>

                <div class="min-w-0">
                    <label for="alamat" class="field-label">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="2" required class="field-textarea">{{ old('alamat', $instansi->alamat) }}</textarea>
                </div>

                <div class="min-w-0">
                    <label for="kontak" class="field-label">Kontak (Telepon, Surel, Laman)</label>
                    <input
                        id="kontak"
                        name="kontak"
                        type="text"
                        value="{{ old('kontak', $instansi->kontak) }}"
                        class="field-input"
                    >
                </div>

                <div class="min-w-0">
                    <label for="logo" class="field-label">Logo Instansi (PNG, JPG, WEBP, maks. 2 MB)</label>
                    <input
                        id="logo"
                        name="logo"
                        type="file"
                        accept="image/png,image/jpeg,image/webp"
                        class="block w-full text-sm text-[#52525B] file:mr-3 file:min-h-[38px] file:rounded-md file:border file:border-neutral-300 file:bg-white file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-[#111827] hover:file:bg-neutral-100"
                    >
                    @if ($instansi->logo)
                        <label for="hapus_logo" class="mt-2.5 inline-flex items-center gap-2 text-xs text-[#B91C1C]">
                            <input id="hapus_logo" name="hapus_logo" type="checkbox" value="1" class="w-4 h-4 rounded border-[#8B929E]">
                            <span>Hapus logo yang terpasang</span>
                        </label>
                    @endif
                </div>
            </div>

            <div class="pt-6 border-t border-neutral-200 space-y-2.5">
                <h2 class="text-sm font-bold text-[#111827]">Pola Penomoran Surat Otomatis</h2>
                <div class="min-w-0">
                    <label for="format_nomor_default" class="field-label">Format Nomor Surat</label>
                    <input
                        id="format_nomor_default"
                        name="format_nomor_default"
                        type="text"
                        required
                        value="{{ old('format_nomor_default', $instansi->format_nomor_default) }}"
                        class="field-input font-mono"
                    >
                    <p class="mt-1.5 text-xs text-[#52525B]">
                        Variabel: <code class="bg-neutral-100 px-1 py-0.5 rounded">@{{kode_wilayah}}</code>,
                        <code class="bg-neutral-100 px-1 py-0.5 rounded">@{{kode_surat}}</code>,
                        <code class="bg-neutral-100 px-1 py-0.5 rounded">@{{nomor_urut}}</code>,
                        <code class="bg-neutral-100 px-1 py-0.5 rounded">@{{bulan_romawi}}</code>,
                        <code class="bg-neutral-100 px-1 py-0.5 rounded">@{{bulan_angka}}</code>,
                        <code class="bg-neutral-100 px-1 py-0.5 rounded">@{{tahun}}</code>.
                        Contoh Kanwil Lampung: <strong>W.9-UM.01.01-001</strong>.
                    </p>
                </div>
            </div>

            <div class="pt-6 border-t border-neutral-200 space-y-4">
                <h2 class="text-sm font-bold text-[#111827]">Pejabat Penandatangan Utama</h2>
                <div class="min-w-0">
                    <label for="nama_penandatangan" class="field-label">Nama Pejabat Penandatangan</label>
                    <input
                        id="nama_penandatangan"
                        name="nama_penandatangan"
                        type="text"
                        required
                        value="{{ old('nama_penandatangan', $instansi->nama_penandatangan) }}"
                        class="field-input"
                    >
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="min-w-0">
                        <label for="nip_penandatangan" class="field-label">NIP Penandatangan</label>
                        <input
                            id="nip_penandatangan"
                            name="nip_penandatangan"
                            type="text"
                            value="{{ old('nip_penandatangan', $instansi->nip_penandatangan) }}"
                            class="field-input"
                        >
                    </div>
                    <div class="min-w-0">
                        <label for="jabatan_penandatangan" class="field-label">Jabatan Penandatangan</label>
                        <input
                            id="jabatan_penandatangan"
                            name="jabatan_penandatangan"
                            type="text"
                            required
                            value="{{ old('jabatan_penandatangan', $instansi->jabatan_penandatangan) }}"
                            class="field-input"
                        >
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-neutral-200 space-y-4">
                <h2 class="text-sm font-bold text-[#111827]">Alur Persetujuan &amp; Mode Tanda Tangan</h2>

                <div>
                    <label for="wajib_persetujuan_admin" class="inline-flex items-start gap-2.5 text-sm text-[#111827]">
                        <input
                            id="wajib_persetujuan_admin"
                            name="wajib_persetujuan_admin"
                            type="checkbox"
                            value="1"
                            @checked(old('wajib_persetujuan_admin', $instansi->wajib_persetujuan_admin))
                            class="w-4 h-4 mt-0.5 rounded border-[#8B929E]"
                        >
                        <span>
                            <strong>Wajib persetujuan Admin Tata Usaha sebelum surat keluar</strong>
                            <span class="block text-xs text-[#52525B] mt-0.5">Surat dari pegawai masuk antrean persetujuan; cetak dan unduh hanya terbuka setelah disetujui Admin.</span>
                        </span>
                    </label>
                </div>

                <div class="min-w-0">
                    <label for="mode_ttd" class="field-label">Mode Tanda Tangan saat Surat Disetujui</label>
                    <select id="mode_ttd" name="mode_ttd" class="field-select">
                        <option value="manual" @selected(old('mode_ttd', $instansi->mode_ttd ?: 'manual') === 'manual')>Ruang Kosong Tanda Tangan Basah (Manual)</option>
                        <option value="gambar" @selected(old('mode_ttd', $instansi->mode_ttd) === 'gambar')>Gambar Tanda Tangan / Stempel otomatis (PNG transparan)</option>
                        <option value="elektronik" @selected(old('mode_ttd', $instansi->mode_ttd) === 'elektronik')>Tanda Tangan Elektronik (Blok TTE + Kode Verifikasi)</option>
                    </select>
                </div>

                <div class="min-w-0">
                    <label for="gambar_ttd" class="field-label">Unggah Gambar Tanda Tangan / Stempel Pejabat (Opsional, PNG transparan disarankan)</label>
                    <input
                        id="gambar_ttd"
                        name="gambar_ttd"
                        type="file"
                        accept="image/png,image/jpeg,image/webp"
                        class="block w-full text-sm text-[#52525B] file:mr-3 file:min-h-[38px] file:rounded-md file:border file:border-neutral-300 file:bg-white file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-[#111827] hover:file:bg-neutral-100"
                    >
                    @if ($instansi->gambar_ttd)
                        <label for="hapus_ttd" class="mt-2.5 inline-flex items-center gap-2 text-xs text-[#B91C1C]">
                            <input id="hapus_ttd" name="hapus_ttd" type="checkbox" value="1" class="w-4 h-4 rounded border-[#8B929E]">
                            <span>Hapus gambar tanda tangan yang terpasang</span>
                        </label>
                    @endif
                </div>
            </div>

            <div class="pt-4 border-t border-neutral-200 flex justify-end">
                <button type="submit" class="btn-primary">Simpan Pengaturan</button>
            </div>
        </form>

        <aside class="lg:col-span-5 min-w-0 lg:sticky lg:top-24 space-y-3">
            <h2 class="text-sm font-bold text-[#111827] px-1">Pratinjau Kop Surat</h2>
            <div class="keep-paper bg-white text-[#111827] border border-neutral-200 rounded-xl p-6" style="font-family: {{ $instansi->cssFontFamily() }};">
                <div class="surat-kop-wrap" style="margin-bottom: 0;">
                    <div class="surat-kop-inner">
                        <table class="surat-kop-table">
                            <tr>
                                <td style="width: 78px; vertical-align: middle; text-align: center;">
                                    @if ($instansi->logoUrl())
                                        <img src="{{ $instansi->logoUrl() }}" alt="Logo {{ $instansi->nama_instansi }}" class="surat-kop-logo" style="width:58px;height:auto;max-height:64px;">
                                    @else
                                        <div class="surat-kop-monogram" aria-label="Placeholder logo instansi">LOGO</div>
                                    @endif
                                </td>
                                <td style="text-align: center; vertical-align: middle; padding-left: 8px;">
                                    <p class="surat-kop-title" style="font-size: 11.5pt;">{{ $instansi->nama_instansi }}</p>
                                    @if ($instansi->sub_instansi)
                                        <p class="surat-kop-subtitle" style="font-size: 12pt;">{{ $instansi->sub_instansi }}</p>
                                    @endif
                                    <p class="surat-kop-address" style="font-size: 8.5pt;">{{ $instansi->alamat }}</p>
                                    @if ($instansi->kontak)
                                        <p class="surat-kop-contact" style="font-size: 8pt;">{{ $instansi->kontak }}</p>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <p class="text-xs text-[#52525B] px-1">
                Unggah logo instansi melalui formulir di sebelah kiri untuk mengganti placeholder LOGO pada cetakan PDF dan DOCX.
            </p>

            <div class="pt-3 space-y-2">
                <h2 class="text-sm font-bold text-[#111827] px-1">Pratinjau Blok Tanda Tangan</h2>
                <div class="keep-paper bg-white text-[#111827] border border-neutral-200 rounded-xl p-6 text-sm" style="font-family: {{ $instansi->cssFontFamily() }};">
                    <p style="margin: 0;">{{ $instansi->kota_instansi ?: 'Bandar Lampung' }}, {{ now()->translatedFormat('d F Y') }}</p>
                    <p style="margin: 2px 0 0 0;">{{ $instansi->jabatan_penandatangan }},</p>
                    @if (($instansi->mode_ttd ?: 'manual') === 'gambar' && $instansi->ttdUrl())
                        <div class="my-2">
                            <img src="{{ $instansi->ttdUrl() }}" alt="Pratinjau tanda tangan pejabat" width="140" height="62" class="max-h-16 object-contain">
                        </div>
                    @elseif (($instansi->mode_ttd ?: 'manual') === 'elektronik')
                        <div class="surat-tte-box">
                            <div class="surat-tte-label">Ditandatangani secara elektronik</div>
                            <div class="surat-tte-meta">Kode: CONTOH-VERIFIKASI</div>
                        </div>
                    @else
                        <div class="h-16"></div>
                    @endif
                    <p style="margin: 0;">{{ $instansi->nama_penandatangan }}</p>
                    @if ($instansi->nip_penandatangan)
                        <p style="margin: 2px 0 0 0;">NIP {{ $instansi->nip_penandatangan }}</p>
                    @endif
                </div>
            </div>
        </aside>
    </div>
@endsection
