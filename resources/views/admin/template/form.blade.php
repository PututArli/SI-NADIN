@extends('layouts.app')

@section('title', ($isEdit ? 'Ubah Template Surat' : 'Buat Template Surat') . ' | SI-NADIN')
@section('section_label', 'Manajemen Template Surat')
@section('page_title', $isEdit ? $template->nama_template : 'Buat Template Surat Baru')

@section('header_actions')
    <a href="{{ route('admin.template.index') }}" data-kembali class="btn-secondary">
        Kembali ke Daftar
    </a>
@endsection

@section('content')
    @php
        $initialHtml = old('isi_template_html', $template->isi_template_html);
        $oldSchema = old('skema_form_json');
        $initialFields = is_string($oldSchema) ? (json_decode($oldSchema, true) ?: []) : ($template->skema_form_json ?? []);
        $instansiPayload = [
            'nama_instansi' => $instansi->nama_instansi,
            'sub_instansi' => $instansi->sub_instansi,
            'alamat' => $instansi->alamat,
            'kontak' => $instansi->kontak,
            'kota_instansi' => $instansi->kota_instansi,
            'kode_wilayah' => $instansi->kode_wilayah ?: 'W.9',
            'nama_penandatangan' => $instansi->nama_penandatangan,
            'nip_penandatangan' => $instansi->nip_penandatangan,
            'jabatan_penandatangan' => $instansi->jabatan_penandatangan,
            'mode_ttd' => $instansi->mode_ttd ?: 'manual',
        ];
    @endphp

    <form
        data-halaman-formulir
        method="POST"
        action="{{ $isEdit ? route('admin.template.update', $template) : route('admin.template.store') }}"
        x-data="templateEditor({
            initialTab: @js($isEdit ? 'editor' : 'info'),
            initialHtml: @js($initialHtml),
            initialFields: @js($initialFields),
            systemPlaceholders: @js($systemPlaceholders),
            kodeSurat: @js(old('kode_surat', $template->kode_surat ?: 'UM.01.01')),
            ukuranKertas: @js(old('ukuran_kertas_override', $template->ukuran_kertas_override ?: $instansi->ukuran_kertas)),
            jenisNaskah: @js(old('jenis_naskah', $template->jenis_naskah ?: 'umum')),
            fontBawaan: @js($instansi->cssFontFamily()),
            formatNomor: @js(old('format_nomor_override', $template->format_nomor_override) ?? ''),
            formatNomorBawaan: @js($instansi->format_nomor_default),
            tampilkanKop: @js((bool) old('tampilkan_kop', $template->tampilkan_kop)),
            tampilkanTtd: @js((bool) old('tampilkan_ttd', $template->tampilkan_ttd)),
            instansi: @js($instansiPayload)
        })"
        @submit="prepareSubmit()"
        class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <input type="hidden" name="skema_form_json" :value="serializedSchema">
        <textarea name="isi_template_html" x-model="htmlContent" class="hidden"></textarea>

        <section class="lg:col-span-6 min-w-0 bg-white border border-neutral-200 rounded-xl overflow-hidden">
            <div class="border-b border-neutral-200 px-4 pt-3 flex items-center gap-1 overflow-x-auto" role="tablist" aria-label="Bagian pengaturan template">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="(activeTab === 'editor').toString()"
                    @click="activeTab = 'editor'"
                    :class="activeTab === 'editor' ? 'border-[#1E3A5F] text-[#1E3A5F] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111827] font-medium'"
                    class="min-h-[42px] px-3.5 pb-2.5 text-sm border-b-2 whitespace-nowrap transition-colors"
                >
                    Editor Isi Surat
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="(activeTab === 'fields').toString()"
                    @click="activeTab = 'fields'"
                    :class="activeTab === 'fields' ? 'border-[#1E3A5F] text-[#1E3A5F] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111827] font-medium'"
                    class="min-h-[42px] px-3.5 pb-2.5 text-sm border-b-2 whitespace-nowrap transition-colors"
                >
                    Kolom Form (<span x-text="fields.length"></span>)
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="(activeTab === 'info').toString()"
                    @click="activeTab = 'info'"
                    :class="activeTab === 'info' ? 'border-[#1E3A5F] text-[#1E3A5F] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111827] font-medium'"
                    class="min-h-[42px] px-3.5 pb-2.5 text-sm border-b-2 whitespace-nowrap transition-colors"
                >
                    Info &amp; Pengaturan
                </button>
            </div>

            <div class="p-6">
                <div x-show="activeTab === 'editor'" class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs text-[#52525B]">Ketik langsung atau klik variabel di bawah untuk menyisipkan placeholder.</p>
                        <div class="inline-flex rounded-lg border border-neutral-300 bg-white p-0.5 shrink-0" role="tablist" aria-label="Mode editor">
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="(mode === 'visual').toString()"
                                @click="switchMode('visual')"
                                :class="mode === 'visual' ? 'bg-[#1E3A5F] text-white' : 'text-[#52525B] hover:text-[#111827]'"
                                class="min-h-[32px] px-3 rounded-md text-xs font-semibold"
                            >
                                Visual
                            </button>
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="(mode === 'html').toString()"
                                @click="switchMode('html')"
                                :class="mode === 'html' ? 'bg-[#1E3A5F] text-white' : 'text-[#52525B] hover:text-[#111827]'"
                                class="min-h-[32px] px-3 rounded-md text-xs font-semibold"
                            >
                                HTML
                            </button>
                        </div>
                    </div>

                    <div class="space-y-2.5 pb-3 border-b border-neutral-200">
                        <div>
                            <p class="text-xs font-semibold text-[#111827] mb-1.5">Sisipkan Kolom Form:</p>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="(field, idx) in fields" :key="'chip_' + idx">
                                    <button
                                        type="button"
                                        x-show="field.key.trim() !== ''"
                                        @click="insertPlaceholder(field.key.trim())"
                                        class="min-h-[30px] rounded-md border border-[#1E3A5F] bg-white px-2 py-0.5 text-xs font-medium text-[#1E3A5F] hover:bg-neutral-100"
                                        :title="'@{{' + field.key.trim() + '}}'"
                                        x-text="field.label || field.key"
                                    ></button>
                                </template>
                                <button type="button" @click="activeTab = 'fields'" class="min-h-[30px] rounded-md border border-dashed border-neutral-400 px-2 py-0.5 text-xs font-medium text-[#52525B] hover:text-[#111827]">
                                    + Kelola kolom
                                </button>
                            </div>
                        </div>

                        <details>
                            <summary class="text-xs font-semibold text-[#52525B]">Sisipkan Variabel Sistem &amp; Kop (nomor, tanggal, pejabat)</summary>
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                <template x-for="sp in systemPlaceholders" :key="sp.key">
                                    <button
                                        type="button"
                                        @click="insertPlaceholder(sp.key)"
                                        class="min-h-[30px] rounded-md border border-neutral-300 bg-white px-2 py-0.5 text-xs text-[#111827] hover:bg-neutral-100"
                                        :title="'@{{' + sp.key + '}}'"
                                        x-text="sp.label"
                                    ></button>
                                </template>
                            </div>
                        </details>
                    </div>

                    <div x-show="mode === 'visual'" class="border border-[#8B929E] rounded-lg overflow-hidden">
                        <div class="bg-neutral-50 border-b border-neutral-200 px-2.5 py-1.5 flex flex-wrap items-center gap-1">
                            <button type="button" @click="execFormat('bold')" class="btn-ghost font-bold" aria-label="Tebal">B</button>
                            <button type="button" @click="execFormat('italic')" class="btn-ghost italic" aria-label="Miring">I</button>
                            <button type="button" @click="execFormat('underline')" class="btn-ghost underline" aria-label="Garis bawah">U</button>
                            <span class="w-px h-4 bg-neutral-300 mx-0.5" aria-hidden="true"></span>
                            <button type="button" @click="execFormat('justifyLeft')" class="btn-ghost">Kiri</button>
                            <button type="button" @click="execFormat('justifyCenter')" class="btn-ghost">Tengah</button>
                            <button type="button" @click="execFormat('justifyRight')" class="btn-ghost">Kanan</button>
                            <button type="button" @click="execFormat('justifyFull')" class="btn-ghost">Rata</button>
                            <span class="w-px h-4 bg-neutral-300 mx-0.5" aria-hidden="true"></span>
                            <button type="button" @click="execFormat('insertOrderedList')" class="btn-ghost">1.2.3</button>
                            <button type="button" @click="execFormat('insertUnorderedList')" class="btn-ghost">Poin</button>
                            <button type="button" @click="insertIdentitasTable()" class="btn-ghost text-[#1E3A5F]">+ Tabel Identitas</button>
                        </div>
                        <div
                            x-ref="visualCanvas"
                            contenteditable="true"
                            @input="syncFromVisual()"
                            role="textbox"
                            aria-multiline="true"
                            aria-label="Editor visual isi template surat"
                            class="editor-visual-canvas bg-white p-4 text-[#111827] focus:outline-none"
                            style="font-family: {{ $instansi->cssFontFamily() }};"
                        ></div>
                    </div>

                    <div x-show="mode === 'html'">
                        <label for="isi_template_html_source" class="sr-only">Sumber HTML Template</label>
                        <textarea
                            id="isi_template_html_source"
                            x-ref="sourceTextarea"
                            x-model="htmlContent"
                            rows="16"
                            class="field-textarea font-mono text-xs"
                        ></textarea>
                    </div>
                </div>

                <div x-show="activeTab === 'fields'" x-cloak class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs text-[#52525B]">Daftar kolom isian yang akan diisi pegawai saat membuat surat.</p>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="addPresetIdentitas()" class="btn-ghost text-[#1E3A5F]">+ Paket Identitas</button>
                            <button type="button" @click="addField()" class="btn-secondary">+ Kolom Baru</button>
                        </div>
                    </div>

                    <div x-show="fields.length === 0" class="py-8 text-center text-sm text-[#52525B] border border-dashed border-neutral-300 rounded-lg">
                        Belum ada kolom isian. Klik "+ Kolom Baru" atau "+ Paket Identitas".
                    </div>

                    <div class="divide-y divide-neutral-200 border-t border-neutral-200" x-show="fields.length > 0">
                        <template x-for="(field, idx) in fields" :key="idx">
                            <div class="py-3.5 space-y-3">
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
                                    <div class="sm:col-span-5 min-w-0">
                                        <label :for="'fld_label_' + idx" class="field-label">Label Kolom</label>
                                        <input
                                            :id="'fld_label_' + idx"
                                            type="text"
                                            x-model="field.label"
                                            @blur="autoKeyFromLabel(field)"
                                            placeholder="Contoh: Tanggal Mulai"
                                            class="field-input"
                                        >
                                    </div>
                                    <div class="sm:col-span-4 min-w-0">
                                        <label :for="'fld_type_' + idx" class="field-label">Tipe Input</label>
                                        <select :id="'fld_type_' + idx" x-model="field.type" class="field-select">
                                            <option value="text">Teks Singkat</option>
                                            <option value="textarea">Paragraf</option>
                                            <option value="date">Tanggal</option>
                                            <option value="number">Angka</option>
                                            <option value="select">Pilihan Dropdown</option>
                                            <option value="pegawai_multi">Multi Pegawai</option>
                                        </select>
                                    </div>
                                    <div class="sm:col-span-3 flex items-center justify-end gap-1">
                                        <button type="button" @click="field.expanded = !field.expanded" class="btn-ghost text-[#1E3A5F]" x-text="field.expanded ? 'Tutup' : 'Detail'"></button>
                                        <button type="button" @click="removeField(idx)" class="btn-ghost text-[#B91C1C]">Hapus</button>
                                    </div>
                                </div>

                                <div x-show="field.expanded" class="pt-2 space-y-3 bg-neutral-50 rounded-lg p-3 border border-neutral-200">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div class="min-w-0">
                                            <label :for="'fld_key_' + idx" class="block text-xs font-semibold text-[#111827] mb-1">Kode Variabel</label>
                                            <input :id="'fld_key_' + idx" type="text" x-model="field.key" placeholder="tanggal_mulai" class="field-input font-mono">
                                        </div>
                                        <div class="min-w-0" x-show="field.type !== 'pegawai_multi'">
                                            <label :for="'fld_auto_' + idx" class="block text-xs font-semibold text-[#111827] mb-1">Auto-Fill Data Pegawai</label>
                                            <select :id="'fld_auto_' + idx" x-model="field.autofill" class="field-select">
                                                <option value="">Tidak otomatis</option>
                                                <option value="nama">Nama</option>
                                                <option value="nip">NIP</option>
                                                <option value="pangkat_golongan">Pangkat/Golongan</option>
                                                <option value="jabatan">Jabatan</option>
                                                <option value="unit_kerja">Unit Kerja</option>
                                                <option value="email">Email</option>
                                                <option value="telepon">Telepon</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="min-w-0" x-show="field.type !== 'pegawai_multi'">
                                        <label :for="'fld_ph_' + idx" class="block text-xs font-semibold text-[#111827] mb-1">Petunjuk Isian / Placeholder</label>
                                        <input :id="'fld_ph_' + idx" type="text" x-model="field.placeholder" class="field-input">
                                    </div>
                                    <div class="min-w-0" x-show="field.type === 'select'">
                                        <label :for="'fld_opt_' + idx" class="block text-xs font-semibold text-[#111827] mb-1">Pilihan Dropdown (pisahkan koma)</label>
                                        <input :id="'fld_opt_' + idx" type="text" x-model="field.optionsText" placeholder="Biasa, Penting, Segera" class="field-input">
                                    </div>
                                    <div class="flex items-center justify-between pt-1">
                                        <label :for="'fld_req_' + idx" class="inline-flex items-center gap-2 text-xs font-medium text-[#111827]">
                                            <input :id="'fld_req_' + idx" type="checkbox" x-model="field.required" class="w-4 h-4 rounded border-[#8B929E]">
                                            <span>Kolom wajib diisi</span>
                                        </label>
                                        <div class="flex items-center gap-1">
                                            <button type="button" @click="moveField(idx, -1)" :disabled="idx === 0" class="btn-ghost disabled:opacity-40">Naik</button>
                                            <button type="button" @click="moveField(idx, 1)" :disabled="idx === fields.length - 1" class="btn-ghost disabled:opacity-40">Turun</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div x-show="activeTab === 'info'" x-cloak class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="min-w-0">
                            <label for="kode_surat" class="field-label">Kode Klasifikasi Surat</label>
                            <input
                                id="kode_surat"
                                name="kode_surat"
                                type="text"
                                required
                                x-model="kodeSurat"
                                value="{{ old('kode_surat', $template->kode_surat) }}"
                                placeholder="Contoh: UM.01.01, KP.09.04"
                                class="field-input font-mono uppercase"
                            >
                            <p class="mt-1.5 text-xs text-[#52525B]">Beberapa template boleh memakai kode yang sama. Sumber: <x-tautan-regulasi kunci="permenkumham-5-2022" />.</p>
                        </div>
                        <div class="min-w-0">
                            <label for="kategori" class="field-label">Kategori</label>
                            <input
                                id="kategori"
                                name="kategori"
                                type="text"
                                required
                                value="{{ old('kategori', $template->kategori) }}"
                                placeholder="Penugasan Dinas, Korespondensi, Kepegawaian"
                                class="field-input"
                            >
                        </div>
                    </div>

                    <div class="min-w-0">
                        <label for="nama_template" class="field-label">Nama Template Surat</label>
                        <input
                            id="nama_template"
                            name="nama_template"
                            type="text"
                            required
                            value="{{ old('nama_template', $template->nama_template) }}"
                            placeholder="Contoh: Surat Tugas"
                            class="field-input"
                        >
                    </div>

                    <div class="min-w-0">
                        <label for="jenis_naskah" class="field-label">Bentuk Naskah</label>
                        <select id="jenis_naskah" name="jenis_naskah" x-model="jenisNaskah" class="field-select">
                            @foreach (\App\Support\BentukNaskah::pilihan() as $nilai => $label)
                                <option value="{{ $nilai }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-xs text-[#52525B]">Menentukan kop, kaki surat, dan huruf. Sumber: <x-tautan-regulasi kunci="permenkum-3-2025" />, Pasal 94 dan Lampiran.</p>
                    </div>

                    <div class="min-w-0">
                        <label for="deskripsi" class="field-label">Deskripsi Singkat</label>
                        <textarea id="deskripsi" name="deskripsi" rows="2" class="field-textarea">{{ old('deskripsi', $template->deskripsi) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="min-w-0">
                            <label for="format_nomor_override" class="field-label">Pola Nomor Khusus (Opsional)</label>
                            <input
                                id="format_nomor_override"
                                name="format_nomor_override" x-model="formatNomor"
                                type="text"
                                value="{{ old('format_nomor_override', $template->format_nomor_override) }}"
                                placeholder="Ikuti pola bawaan instansi"
                                class="field-input font-mono"
                            >
                        </div>
                        <div class="min-w-0">
                            <label for="ukuran_kertas_override" class="field-label">Ukuran Kertas</label>
                            <select
                                id="ukuran_kertas_override"
                                name="ukuran_kertas_override"
                                @change="ukuranKertas = $event.target.value || '{{ $instansi->ukuran_kertas }}'; $nextTick(() => recalculateScale())"
                                class="field-select"
                            >
                                <option value="">Ikuti Pengaturan Instansi ({{ $instansi->ukuran_kertas }})</option>
                                <option value="A4" @selected(old('ukuran_kertas_override', $template->ukuran_kertas_override) === 'A4')>A4 (210 x 297 mm)</option>
                                <option value="F4" @selected(old('ukuran_kertas_override', $template->ukuran_kertas_override) === 'F4')>F4 / Folio (215 x 330 mm)</option>
                            </select>
                        </div>
                    </div>

                    <div class="min-w-0">
                        <label for="urutan" class="field-label">Urutan di Katalog</label>
                        <input id="urutan" name="urutan" type="number" min="0" value="{{ old('urutan', $template->urutan ?? 0) }}" class="field-input">
                    </div>

                    <div class="space-y-2.5 pt-2 border-t border-neutral-200">
                        <label for="tampilkan_kop" class="flex items-center gap-2 text-sm text-[#111827]">
                            <input id="tampilkan_kop" name="tampilkan_kop" type="checkbox" value="1" x-model="tampilkanKop" class="w-4 h-4 rounded border-[#8B929E]">
                            <span>Tampilkan Kop Surat Instansi otomatis</span>
                        </label>
                        <label for="tampilkan_ttd" class="flex items-center gap-2 text-sm text-[#111827]">
                            <input id="tampilkan_ttd" name="tampilkan_ttd" type="checkbox" value="1" x-model="tampilkanTtd" class="w-4 h-4 rounded border-[#8B929E]">
                            <span>Tampilkan Blok Tanda Tangan Pejabat otomatis</span>
                        </label>
                        <label for="status_aktif" class="flex items-center gap-2 text-sm text-[#111827]">
                            <input id="status_aktif" name="status_aktif" type="checkbox" value="1" @checked(old('status_aktif', $template->status_aktif)) class="w-4 h-4 rounded border-[#8B929E]">
                            <span>Aktifkan template di katalog pegawai</span>
                        </label>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-neutral-200 flex items-center justify-end gap-2.5">
                    <a href="{{ route('admin.template.index') }}" data-kembali class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Template' }}
                    </button>
                </div>
            </div>
        </section>

        <section
            x-panel-pratinjau
            class="lg:col-span-6 min-w-0 lg:sticky lg:top-20 lg:h-[calc(100vh-6rem)] flex flex-col gap-3"
            @keydown.escape.window="closeFullscreen()"
        >
            <div class="shrink-0 bg-white border border-neutral-200 rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 select-none">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-bold text-[#111827]">Pratinjau Langsung</h2>
                    <span class="text-xs font-mono text-[#52525B]" x-text="ukuranKertas"></span>
                </div>
                @include('surat.partials.alat-pratinjau')
            </div>

            <div
                x-ref="templatePreviewHost"
                @wheel="handlePreviewWheel($event)"
                class="surat-paper-viewport p-5 flex-1 min-h-0 max-h-[75vh] lg:max-h-none overflow-y-auto overscroll-contain"
                :class="zoomMode === 'fit' ? 'overflow-x-hidden' : 'overflow-x-auto'"
            >
                <div class="relative mx-auto overflow-hidden" :style="wrapperStyle">
                    <div
                        x-ref="paperSheet"
                        class="surat-sheet origin-top-left absolute top-0 left-0"
                        :class="ukuranKertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4'"
                        :style="`transform: scale(${previewScale}); font-family: ${fontNaskah};`"
                    >
                        @include('surat.partials.pratinjau-template')
                    </div>
                </div>
            </div>

            <template x-teleport="body">
                <div
                    x-show="fullscreenOpen"
                    x-cloak
                    role="dialog"
                    aria-modal="true"
                    aria-label="Pratinjau template layar penuh"
                    class="fixed inset-0 z-50 flex flex-col bg-neutral-950/85"
                >
                <div class="shrink-0 bg-white border-b border-neutral-200 px-6 py-3 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-[#111827]">Pratinjau Template (100%)</p>
                        <p class="text-xs text-[#52525B]" x-text="ukuranKertas + ' · ' + kodeSurat"></p>
                    </div>
                    <button type="button" @click="closeFullscreen()" class="btn-secondary">Tutup (Esc)</button>
                </div>
                <div class="flex-1 min-h-0 overflow-auto overscroll-contain p-6 sm:p-10" @click.self="closeFullscreen()">
                    <div
                        class="surat-sheet"
                        :class="ukuranKertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4'"
                        :style="`font-family: ${fontNaskah};`"
                    >
                        @include('surat.partials.pratinjau-template')
                    </div>
                </div>
                </div>
            </template>
        </section>
    </form>
@endsection
