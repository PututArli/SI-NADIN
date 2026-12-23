@extends('layouts.app')

@section('title', ($isEdit ? 'Ubah ' . $template->nama_template : 'Buat Template') . ' | SI-NADIN')
@section('section_label', $isEdit ? 'Ubah Template Surat' : 'Template Surat')
@section('page_title', $isEdit ? $template->nama_template : 'Buat Template Surat')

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
        $initialTab = match (true) {
            $errors->has('skema_form_json') => 'fields',
            $errors->has('isi_template_html') => 'editor',
            $errors->any() || ! $isEdit => 'info',
            default => 'editor',
        };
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
        $alatTeks = [
            ['bold', 'Tebal', 'font-bold'],
            ['italic', 'Miring', 'italic'],
            ['underline', 'Garis Bawah', 'underline'],
            ['justifyLeft', 'Rata Kiri', ''],
            ['justifyCenter', 'Tengah', ''],
            ['justifyRight', 'Rata Kanan', ''],
            ['justifyFull', 'Rata Kiri Kanan', ''],
            ['insertOrderedList', 'Daftar Bernomor', ''],
            ['insertUnorderedList', 'Daftar Poin', ''],
        ];
    @endphp

    <form
        data-halaman-formulir
        data-jaga-isian="{{ $errors->any() ? 'gagal' : '' }}"
        method="POST"
        action="{{ $isEdit ? route('admin.template.update', $template) : route('admin.template.store') }}"
        x-data="templateEditor({
            initialTab: @js($initialTab),
            initialHtml: @js($initialHtml),
            initialFields: @js($initialFields),
            systemPlaceholders: @js($systemPlaceholders),
            kodeSurat: @js(old('kode_surat', $template->kode_surat ?: 'UM.01.01')),
            ukuranKertas: @js(old('ukuran_kertas_override', $template->ukuran_kertas_override) ?: $instansi->ukuran_kertas),
            jenisNaskah: @js(old('jenis_naskah', $template->jenis_naskah ?: 'umum')),
            fontBawaan: @js($instansi->cssFontFamily()),
            formatNomor: @js(old('format_nomor_override', $template->format_nomor_override) ?? ''),
            formatNomorBawaan: @js($instansi->format_nomor_default),
            tampilkanKop: @js((bool) old('tampilkan_kop', $template->tampilkan_kop)),
            tampilkanTtd: @js((bool) old('tampilkan_ttd', $template->tampilkan_ttd)),
            instansi: @js($instansiPayload)
        })"
        @submit="prepareSubmit()"
        @invalid.capture="bukaTabIsianSalah($event)"
        class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <input type="hidden" name="skema_form_json" :value="serializedSchema">
        <textarea name="isi_template_html" x-model="htmlContent" class="hidden" aria-hidden="true" tabindex="-1"></textarea>

        <section class="lg:col-span-6 min-w-0 bg-white border border-neutral-200 rounded-xl overflow-hidden">
            <div
                class="border-b border-neutral-200 px-4 pt-1 flex items-center gap-1 overflow-x-auto"
                role="tablist"
                aria-label="Bagian template"
                @keydown.arrow-right.prevent="geserTab(1)"
                @keydown.arrow-left.prevent="geserTab(-1)"
            >
                @foreach (['editor' => 'Isi Surat', 'fields' => 'Kolom Isian', 'info' => 'Pengaturan'] as $tab => $label)
                    <button
                        type="button"
                        role="tab"
                        id="tab-{{ $tab }}"
                        aria-controls="panel-{{ $tab }}"
                        :aria-selected="(activeTab === '{{ $tab }}').toString()"
                        :tabindex="activeTab === '{{ $tab }}' ? 0 : -1"
                        @click="activeTab = '{{ $tab }}'"
                        :class="activeTab === '{{ $tab }}' ? 'border-[#1E3A5F] text-[#1E3A5F] font-semibold' : 'border-transparent text-[#52525B] hover:text-[#111827] font-medium'"
                        class="min-h-[44px] px-3 text-sm border-b-2 whitespace-nowrap transition-colors -outline-offset-2"
                    >
                        {{ $label }}
                        @if ($tab === 'fields')
                            (<span x-text="fields.length"></span>)
                        @endif
                    </button>
                @endforeach
            </div>

            <div class="p-5 sm:p-6">
                <div id="panel-editor" role="tabpanel" aria-labelledby="tab-editor" data-tab="editor" x-show="activeTab === 'editor'" class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs text-[#52525B] max-w-sm">Letakkan kursor di dalam surat, lalu pilih kolom yang ingin disisipkan.</p>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Cara mengubah isi surat">
                            <button type="button" @click="switchMode('visual')" :aria-pressed="(mode === 'visual').toString()">Visual</button>
                            <button type="button" @click="switchMode('html')" :aria-pressed="(mode === 'html').toString()">HTML</button>
                        </div>
                    </div>
                    <x-galat untuk="isi_template_html" />

                    <div class="space-y-2 pb-3 border-b border-neutral-200">
                        <p class="text-xs font-semibold text-[#111827]">Sisipkan kolom isian</p>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="(field, idx) in fields" :key="'chip_' + idx">
                                <button
                                    type="button"
                                    x-show="field.key.trim() !== ''"
                                    @mousedown.prevent
                                    @click="insertPlaceholder(field.key.trim())"
                                    class="chip"
                                    x-text="field.label || field.key"
                                ></button>
                            </template>
                            <button type="button" @click="activeTab = 'fields'; $nextTick(() => document.getElementById('tab-fields').focus())" class="tautan-aksi">
                                Atur kolom isian
                            </button>
                        </div>

                        <details>
                            <summary class="tautan-aksi">Sisipkan nomor, tanggal, atau data pejabat</summary>
                            <div class="mt-1 flex flex-wrap gap-1.5">
                                <template x-for="sp in systemPlaceholders" :key="sp.key">
                                    <button type="button" @mousedown.prevent @click="insertPlaceholder(sp.key)" class="chip" x-text="sp.label"></button>
                                </template>
                            </div>
                        </details>
                    </div>

                    <div x-show="mode === 'visual'" class="bingkai-editor">
                        <div class="bg-neutral-50 border-b border-neutral-200 px-2 py-1.5 flex flex-wrap items-center gap-1" role="group" aria-label="Format teks">
                            @foreach ($alatTeks as [$perintah, $label, $kelas])
                                <button type="button" @mousedown.prevent @click="execFormat('{{ $perintah }}')" class="btn-ghost {{ $kelas }}">{{ $label }}</button>
                            @endforeach
                            <button type="button" @mousedown.prevent @click="insertIdentitasTable()" class="btn-ghost">Tabel Identitas</button>
                        </div>
                        <div
                            x-ref="visualCanvas"
                            contenteditable="true"
                            @input="syncFromVisual()"
                            role="textbox"
                            tabindex="0"
                            aria-multiline="true"
                            aria-label="Isi surat"
                            class="editor-visual-canvas bg-white p-4 text-[#111827]"
                            style="font-family: {{ $instansi->cssFontFamily() }};"
                        ></div>
                    </div>

                    <div x-show="mode === 'html'" x-cloak>
                        <label for="isi_template_html_source" class="field-label">Kode HTML Isi Surat</label>
                        <textarea
                            id="isi_template_html_source"
                            x-ref="sourceTextarea"
                            x-model="htmlContent"
                            rows="16"
                            spellcheck="false"
                            class="field-textarea font-mono text-xs"
                        ></textarea>
                    </div>
                </div>

                <div id="panel-fields" role="tabpanel" aria-labelledby="tab-fields" data-tab="fields" x-show="activeTab === 'fields'" x-cloak class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs text-[#52525B] max-w-xs">Kolom ini diisi pegawai saat membuat surat.</p>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" @click="addPresetIdentitas()" class="btn-ghost text-[#1E3A5F]">Tambah Identitas Pegawai</button>
                            <button type="button" @click="addField()" class="btn-secondary">Tambah Kolom</button>
                        </div>
                    </div>
                    <x-galat untuk="skema_form_json" />

                    <div x-show="fields.length === 0" class="py-8 px-4 text-center border border-dashed border-neutral-300 rounded-lg">
                        <p class="text-sm font-semibold text-[#111827]">Belum ada kolom isian.</p>
                        <p class="mt-1 text-sm text-[#52525B]">Tambah Identitas Pegawai langsung membuat kolom nama, NIP, pangkat, jabatan, dan unit kerja.</p>
                    </div>

                    <div class="divide-y divide-neutral-200 border-t border-neutral-200" x-show="fields.length > 0">
                        <template x-for="(field, idx) in fields" :key="idx">
                            <div class="py-3.5 space-y-3" role="group" :aria-label="'Kolom ' + (field.label || idx + 1)">
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
                                    <div class="sm:col-span-5 min-w-0">
                                        <label :for="'fld_label_' + idx" class="field-label">Nama Kolom</label>
                                        <input
                                            :id="'fld_label_' + idx"
                                            type="text"
                                            required
                                            maxlength="180"
                                            x-model="field.label"
                                            @blur="autoKeyFromLabel(field)"
                                            placeholder="Contoh: Tanggal Mulai"
                                            class="field-input"
                                        >
                                    </div>
                                    <div class="sm:col-span-4 min-w-0">
                                        <label :for="'fld_type_' + idx" class="field-label">Jenis Isian</label>
                                        <select :id="'fld_type_' + idx" x-model="field.type" class="field-select">
                                            <option value="text">Teks singkat</option>
                                            <option value="textarea">Paragraf</option>
                                            <option value="date">Tanggal</option>
                                            <option value="number">Angka</option>
                                            <option value="select">Pilihan</option>
                                            <option value="pegawai_multi">Daftar pegawai</option>
                                        </select>
                                    </div>
                                    <div class="sm:col-span-3 flex items-center sm:justify-end gap-1">
                                        <button type="button" @click="field.expanded = !field.expanded" :aria-expanded="field.expanded.toString()" class="btn-ghost text-[#1E3A5F]" x-text="field.expanded ? 'Tutup' : 'Atur'"></button>
                                        <button type="button" @click="removeField(idx)" class="btn-ghost text-[#B91C1C]">Hapus</button>
                                    </div>
                                </div>

                                <div x-show="field.expanded" class="space-y-3 bg-neutral-50 rounded-lg p-3 border border-neutral-200">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div class="min-w-0">
                                            <label :for="'fld_key_' + idx" class="field-label">Kode Kolom</label>
                                            <input :id="'fld_key_' + idx" type="text" x-model="field.key" placeholder="tanggal_mulai" class="field-input font-mono">
                                            <p class="mt-1.5 text-xs text-[#52525B]">Huruf kecil, angka, dan garis bawah. Kode ini menandai letak isian di surat.</p>
                                        </div>
                                        <div class="min-w-0" x-show="field.type !== 'pegawai_multi'">
                                            <label :for="'fld_auto_' + idx" class="field-label">Isi Otomatis dari Data Pegawai</label>
                                            <select :id="'fld_auto_' + idx" x-model="field.autofill" class="field-select">
                                                <option value="">Tidak otomatis</option>
                                                <option value="nama">Nama</option>
                                                <option value="nip">NIP</option>
                                                <option value="pangkat_golongan">Pangkat / Golongan</option>
                                                <option value="jabatan">Jabatan</option>
                                                <option value="unit_kerja">Unit Kerja</option>
                                                <option value="email">Email</option>
                                                <option value="telepon">Telepon</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="min-w-0" x-show="['text', 'textarea', 'number'].includes(field.type)">
                                        <label :for="'fld_ph_' + idx" class="field-label">Contoh Isian (Opsional)</label>
                                        <input :id="'fld_ph_' + idx" type="text" x-model="field.placeholder" class="field-input">
                                    </div>
                                    <div class="min-w-0" x-show="field.type === 'select'">
                                        <label :for="'fld_opt_' + idx" class="field-label">Pilihan, satu per baris</label>
                                        <textarea :id="'fld_opt_' + idx" x-model="field.optionsText" rows="4" class="field-textarea"></textarea>
                                    </div>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <label :for="'fld_req_' + idx" class="field-check">
                                            <input :id="'fld_req_' + idx" type="checkbox" x-model="field.required">
                                            <span>Wajib diisi</span>
                                        </label>
                                        <div class="flex items-center gap-1">
                                            <button type="button" @click="moveField(idx, -1)" :disabled="idx === 0" class="btn-ghost">Naikkan</button>
                                            <button type="button" @click="moveField(idx, 1)" :disabled="idx === fields.length - 1" class="btn-ghost">Turunkan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div id="panel-info" role="tabpanel" aria-labelledby="tab-info" data-tab="info" x-show="activeTab === 'info'" x-cloak class="space-y-4">
                    <div class="min-w-0">
                        <label for="nama_template" class="field-label">Nama Template</label>
                        <input
                            id="nama_template"
                            name="nama_template"
                            type="text"
                            required
                            maxlength="180"
                            value="{{ old('nama_template', $template->nama_template) }}"
                            placeholder="Contoh: Surat Tugas"
                            @error('nama_template') aria-invalid="true" @enderror
                            class="field-input"
                        >
                        <x-galat untuk="nama_template" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="min-w-0">
                            <label for="kode_surat" class="field-label">Kode Klasifikasi</label>
                            <input
                                id="kode_surat"
                                name="kode_surat"
                                type="text"
                                required
                                maxlength="30"
                                x-model="kodeSurat"
                                value="{{ old('kode_surat', $template->kode_surat) }}"
                                placeholder="Contoh: UM.01.01"
                                @error('kode_surat') aria-invalid="true" @enderror
                                class="field-input font-mono uppercase"
                            >
                            <p class="mt-1.5 text-xs text-[#52525B]">Beberapa template boleh memakai kode yang sama. Sumber: <x-tautan-regulasi kunci="permenkumham-5-2022" />.</p>
                            <x-galat untuk="kode_surat" />
                        </div>
                        <div class="min-w-0">
                            <label for="kategori" class="field-label">Kategori di Katalog</label>
                            <input
                                id="kategori"
                                name="kategori"
                                type="text"
                                required
                                maxlength="80"
                                value="{{ old('kategori', $template->kategori) }}"
                                placeholder="Contoh: Kepegawaian"
                                @error('kategori') aria-invalid="true" @enderror
                                class="field-input"
                            >
                            <x-galat untuk="kategori" />
                        </div>
                    </div>

                    <div class="min-w-0">
                        <label for="jenis_naskah" class="field-label">Bentuk Naskah</label>
                        <select id="jenis_naskah" name="jenis_naskah" x-model="jenisNaskah" class="field-select">
                            @foreach (\App\Support\BentukNaskah::pilihan() as $nilai => $label)
                                <option value="{{ $nilai }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-xs text-[#52525B]">Menentukan kop, kaki surat, dan huruf. Sumber: <x-tautan-regulasi kunci="permenkum-3-2025" />, Pasal 94 dan Lampiran.</p>
                        <x-galat untuk="jenis_naskah" />
                    </div>

                    <div class="min-w-0">
                        <label for="deskripsi" class="field-label">Kegunaan Surat (Opsional)</label>
                        <textarea id="deskripsi" name="deskripsi" rows="2" class="field-textarea">{{ old('deskripsi', $template->deskripsi) }}</textarea>
                        <x-galat untuk="deskripsi" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="min-w-0">
                            <label for="format_nomor_override" class="field-label">Pola Nomor Khusus (Opsional)</label>
                            <input
                                id="format_nomor_override"
                                name="format_nomor_override"
                                x-model="formatNomor"
                                type="text"
                                value="{{ old('format_nomor_override', $template->format_nomor_override) }}"
                                aria-describedby="bantuan-pola"
                                @error('format_nomor_override') aria-invalid="true" @enderror
                                class="field-input font-mono"
                            >
                            <p id="bantuan-pola" class="mt-1.5 text-xs text-[#52525B] break-words">Jika kosong, dipakai pola instansi: <span class="font-mono">{{ $instansi->format_nomor_default }}</span></p>
                            <x-galat untuk="format_nomor_override" />
                        </div>
                        <div class="min-w-0">
                            <label for="ukuran_kertas_override" class="field-label">Ukuran Kertas</label>
                            <select
                                id="ukuran_kertas_override"
                                name="ukuran_kertas_override"
                                @change="ukuranKertas = $event.target.value || '{{ $instansi->ukuran_kertas }}'; $nextTick(() => recalculateScale())"
                                class="field-select"
                            >
                                <option value="">Sama dengan instansi ({{ $instansi->ukuran_kertas }})</option>
                                <option value="A4" @selected(old('ukuran_kertas_override', $template->ukuran_kertas_override) === 'A4')>A4 (210 x 297 mm)</option>
                                <option value="F4" @selected(old('ukuran_kertas_override', $template->ukuran_kertas_override) === 'F4')>F4 / Folio (215 x 330 mm)</option>
                            </select>
                        </div>
                    </div>

                    <div class="min-w-0">
                        <label for="urutan" class="field-label">Urutan di Katalog</label>
                        <input id="urutan" name="urutan" type="number" min="0" value="{{ old('urutan', $template->urutan ?? 0) }}" aria-describedby="bantuan-urutan" class="field-input sm:max-w-32">
                        <p id="bantuan-urutan" class="mt-1.5 text-xs text-[#52525B]">Angka kecil tampil lebih dulu.</p>
                        <x-galat untuk="urutan" />
                    </div>

                    <div class="pt-2 border-t border-neutral-200">
                        <input type="hidden" name="tampilkan_kop" value="0">
                        <label for="tampilkan_kop" class="field-check">
                            <input id="tampilkan_kop" name="tampilkan_kop" type="checkbox" value="1" x-model="tampilkanKop">
                            <span>Pakai kop surat</span>
                        </label>
                        <input type="hidden" name="tampilkan_ttd" value="0">
                        <label for="tampilkan_ttd" class="field-check">
                            <input id="tampilkan_ttd" name="tampilkan_ttd" type="checkbox" value="1" x-model="tampilkanTtd">
                            <span>Pakai ruang tanda tangan pejabat</span>
                        </label>
                        <input type="hidden" name="status_aktif" value="0">
                        <label for="status_aktif" class="field-check">
                            <input id="status_aktif" name="status_aktif" type="checkbox" value="1" @checked(old('status_aktif', $template->status_aktif))>
                            <span>Tampilkan di katalog pegawai</span>
                        </label>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-neutral-200 flex items-center justify-end gap-2.5">
                    <a href="{{ route('admin.template.index') }}" data-kembali class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Buat Template' }}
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
                    <h2 class="text-sm font-bold text-[#111827]">Pratinjau</h2>
                    <span class="text-xs font-mono text-[#52525B]" x-text="ukuranKertas"></span>
                </div>
                @include('surat.partials.alat-pratinjau')
            </div>

            <div
                x-ref="templatePreviewHost"
                tabindex="0"
                role="region"
                aria-label="Pratinjau template, bisa digulir"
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

            <x-layar-penuh label="Pratinjau template layar penuh" judul="Pratinjau Template">
                <x-slot:keterangan><span x-text="ukuranKertas + ' | ' + kodeSurat"></span></x-slot:keterangan>
                <div
                    class="surat-sheet"
                    :class="ukuranKertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4'"
                    :style="`font-family: ${fontNaskah};`"
                >
                    @include('surat.partials.pratinjau-template')
                </div>
            </x-layar-penuh>
        </section>
    </form>
@endsection
