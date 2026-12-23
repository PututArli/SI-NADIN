@extends('layouts.app')

@php
    $draf = $surat?->isDraft() ?? false;
    $judulHalaman = $surat ? ($draf ? 'Lanjutkan Draf' : 'Ubah Surat') : 'Buat Surat';
    $kirimLabel = match (true) {
        ! $perluPersetujuan => 'Terbitkan Surat',
        $surat?->isRejected() => 'Ajukan Ulang ke Tata Usaha',
        $surat?->isPending() => 'Simpan Perubahan',
        default => 'Ajukan ke Tata Usaha',
    };
@endphp

@section('title', $judulHalaman . ': ' . $template->nama_template . ' | SI-NADIN')
@section('section_label', $judulHalaman . ' (' . $template->kode_surat . ')')
@section('page_title', $template->nama_template)

@section('header_actions')
    @if ($surat && ! $draf)
        <a href="{{ route('arsip.show', $surat) }}" data-kembali class="btn-secondary">Batal</a>
    @elseif ($draf)
        <form
            method="POST"
            action="{{ route('arsip.destroy', $surat) }}"
            data-konfirmasi-judul="Hapus draf ini?"
            data-konfirmasi="Isiannya hilang dan tidak bisa dikembalikan."
            data-konfirmasi-tombol="Hapus Draf"
            data-konfirmasi-bahaya
        >
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-ghost text-[#B91C1C]">Hapus Draf</button>
        </form>
        <a href="{{ route('arsip.index') }}" data-kembali class="btn-secondary">Kembali ke Arsip</a>
    @else
        <a href="{{ route('surat.katalog') }}" data-kembali class="btn-secondary">Ganti Template</a>
    @endif
@endsection

@section('content')
    @php
        $pegawaiPayload = $pegawaiList->map(fn ($p) => [
            'id' => $p->id,
            'nip' => $p->nip,
            'nama' => $p->nama,
            'pangkat_golongan' => $p->pangkat_golongan,
            'jabatan' => $p->jabatan,
            'unit_kerja' => $p->unit_kerja,
            'email' => $p->email,
            'telepon' => $p->telepon,
        ])->values()->all();

        $instansiPayload = [
            'nama_instansi' => $instansi->nama_instansi,
            'sub_instansi' => $instansi->sub_instansi,
            'alamat' => $instansi->alamat,
            'kontak' => $instansi->kontak,
            'kota_instansi' => $instansi->kota_instansi,
            'nama_penandatangan' => $instansi->nama_penandatangan,
            'nip_penandatangan' => $instansi->nip_penandatangan,
            'jabatan_penandatangan' => $instansi->jabatan_penandatangan,
        ];

        $oldInputData = old('data', $initialData);
        $hasAutofillField = collect($template->skema_form_json ?? [])->contains(fn ($f) => ($f['type'] ?? '') !== 'pegawai_multi' && ! empty($f['autofill']));
    @endphp

    @if ($duplikatSumber)
        <div role="status" class="mb-6 rounded-lg border border-neutral-300 bg-white px-4 py-3 text-sm text-[#111827]">
            Isian disalin dari surat <strong class="font-mono break-all">{{ $duplikatSumber->nomor_surat }}</strong>. Surat ini akan mendapat nomor baru.
        </div>
    @endif

    @if ($surat?->isRejected())
        <section class="mb-6 rounded-xl border border-red-300 bg-red-50 px-5 py-4">
            <h2 class="text-sm font-bold text-[#B91C1C]">Yang harus diperbaiki</h2>
            <p class="mt-1 text-sm text-[#111827] break-words">{{ $surat->catatan_persetujuan }}</p>
        </section>
    @endif

    <x-peringatan-penandatangan :instansi="$instansi" class="mb-6" />

    <div
        x-data="suratGenerator({
            templateHtml: @js($template->isi_template_html),
            jenisNaskah: @js($template->jenis_naskah),
            schema: @js($template->skema_form_json ?? []),
            instansi: @js($instansiPayload),
            pegawaiList: @js($pegawaiPayload),
            selectedPegawaiId: @js(old('pegawai_id', $selectedPegawaiId)),
            userPegawaiId: @js($userPegawaiId),
            tanggalSurat: @js(old('tanggal_surat', $tanggalDefault)),
            nomorSuratOtomatis: @js($previewNomor['nomor_surat']),
            nomorSuratManual: @js(old('nomor_surat_manual', $nomorManual)),
            isAdmin: @js(auth()->user()->isAdmin()),
            ukuranKertas: @js(old('ukuran_kertas', $ukuranKertasDefault)),
            previewNomorUrl: @js(route('surat.preview-nomor', $template)),
            initialData: @js($oldInputData)
        })"
        class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
    >
        <section class="lg:col-span-5 min-w-0 bg-white border border-neutral-200 rounded-xl p-6 sm:p-7">
            <form
                x-ref="suratForm"
                data-jaga-isian="{{ $errors->any() ? 'gagal' : '' }}"
                method="POST"
                action="{{ $surat ? route('surat.update', $surat) : route('surat.store', $template) }}"
                class="space-y-6"
            >
                @csrf
                @if ($surat)
                    @method('PUT')
                @endif
                <input type="hidden" name="aksi_export" x-ref="aksiExportInput" value="simpan">

                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-[#111827]">Pengaturan Dokumen</h2>
                        <span x-show="loadingNomor" class="text-xs font-medium text-[#1E3A5F]">Memperbarui nomor...</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="min-w-0">
                            <label for="tanggal_surat" class="field-label">Tanggal Surat</label>
                            <input
                                id="tanggal_surat"
                                name="tanggal_surat"
                                type="date"
                                required
                                x-model="tanggalSurat"
                                @change="refreshNomorSurat()"
                                class="field-input"
                            >
                        </div>

                        <div class="min-w-0">
                            <label for="ukuran_kertas" class="field-label">Ukuran Kertas</label>
                            <select
                                id="ukuran_kertas"
                                name="ukuran_kertas"
                                x-model="ukuranKertas"
                                @change="$nextTick(() => recalculateScale())"
                                class="field-select"
                            >
                                <option value="A4">A4 (210 x 297 mm)</option>
                                <option value="F4">F4 / Folio (215 x 330 mm)</option>
                            </select>
                        </div>
                    </div>
                    <x-galat untuk="tanggal_surat" />

                    <div class="min-w-0">
                        <label for="nomor_surat_display" class="field-label">
                            {{ auth()->user()->isAdmin() ? 'Nomor Surat (Opsional)' : 'Nomor Surat' }}
                        </label>
                        @if (auth()->user()->isAdmin())
                            <input
                                id="nomor_surat_display"
                                name="nomor_surat_manual"
                                type="text"
                                maxlength="120"
                                x-model="nomorSuratManual"
                                aria-describedby="bantuan-nomor"
                                @error('nomor_surat_manual') aria-invalid="true" @enderror
                                class="field-input font-mono"
                            >
                            <p id="bantuan-nomor" class="mt-1.5 text-xs text-[#52525B]">Kosongkan untuk nomor otomatis: <strong class="font-mono text-[#111827]" x-text="nomorSuratOtomatis"></strong></p>
                            <x-galat untuk="nomor_surat_manual" />
                        @else
                            <input
                                id="nomor_surat_display"
                                type="text"
                                readonly
                                value="{{ $instansi->wajib_persetujuan_admin ? 'Keluar setelah disetujui TU' : '' }}"
                                @if (! $instansi->wajib_persetujuan_admin) :value="nomorSuratOtomatis" @endif
                                class="field-input font-mono"
                            >
                            @if ($instansi->wajib_persetujuan_admin)
                                <p class="mt-1.5 text-xs text-[#52525B]">Perkiraan nomor: <strong class="font-mono text-[#111827]" x-text="nomorSuratOtomatis"></strong>. Nomornya bisa bergeser jika ada surat lain yang disetujui lebih dulu.</p>
                            @endif
                        @endif
                        <p x-show="errorNomor" x-text="errorNomor" class="mt-1 text-xs text-[#B91C1C]" role="alert"></p>
                    </div>
                </div>

                @if ($hasAutofillField)
                    <div class="pt-6 border-t border-neutral-200 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label for="pegawai_autofill" class="text-sm font-bold text-[#111827]">Ambil Data Pegawai</label>
                            @if ($userPegawaiId)
                                <button
                                    type="button"
                                    @click="isiDataSaya()"
                                    class="tautan-aksi"
                                >
                                    Isi data saya
                                </button>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <select
                                id="pegawai_autofill"
                                name="pegawai_id"
                                x-model="selectedPegawaiId"
                                @change="applyPegawaiAutofill($event.target.value)"
                                class="field-select"
                            >
                                <option value="">Pilih nama pegawai</option>
                                @foreach ($pegawaiList as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->nip }})</option>
                                @endforeach
                            </select>
                        </div>
                        <p class="text-xs text-[#52525B]">Nama, NIP, dan data lain pegawai itu disalin ke kolom di bawah. Isinya masih bisa diubah.</p>
                    </div>
                @endif

                <div class="pt-6 border-t border-neutral-200 space-y-4">
                    <div>
                        <h2 class="text-sm font-bold text-[#111827]">Isian Surat</h2>
                        <p class="mt-1 text-xs text-[#52525B]">Tanda <span class="text-[#B91C1C]">*</span> berarti wajib diisi.</p>
                    </div>

                    @foreach (($template->skema_form_json ?? []) as $field)
                        @php
                            $key = $field['key'];
                            $label = $field['label'] ?? $key;
                            $type = $field['type'] ?? 'text';
                            $required = (bool) ($field['required'] ?? false);
                            $placeholder = $field['placeholder'] ?? '';
                            $options = $field['options'] ?? [];
                            $galat = $errors->has('data.' . $key)
                                ? new \Illuminate\Support\HtmlString('aria-invalid="true" aria-describedby="galat-data-' . e($key) . '"')
                                : '';
                        @endphp

                        @if ($type === 'pegawai_multi')
                            <div class="min-w-0 space-y-3">
                                <label for="picker_{{ $key }}" class="field-label">
                                    {{ $label }} @if ($required)<span class="text-[#B91C1C]">*</span>@endif
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_auto] gap-2">
                                    <select
                                        id="picker_{{ $key }}"
                                        x-model="multiPickers['{{ $key }}']"
                                        class="field-select"
                                    >
                                        <option value="">Pilih pegawai untuk ditambahkan</option>
                                        @foreach ($pegawaiList as $p)
                                            <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->nip }})</option>
                                        @endforeach
                                    </select>
                                    <button
                                        type="button"
                                        @click="addPegawaiToList('{{ $key }}')"
                                        class="btn-secondary shrink-0"
                                    >
                                        Tambahkan
                                    </button>
                                </div>

                                <p x-show="multiErrors['{{ $key }}']" x-cloak x-text="multiErrors['{{ $key }}']" role="alert" class="text-xs font-medium text-[#B91C1C]"></p>

                                <p x-show="!multiErrors['{{ $key }}'] && (!formData['{{ $key }}'] || formData['{{ $key }}'].length === 0)" class="text-xs text-[#52525B]">
                                    Belum ada pegawai yang dipilih. Pilih nama, lalu tekan Tambahkan.
                                </p>
                                <x-galat :untuk="'data.' . $key" />
                                <x-galat :untuk="'data.' . $key . '.*'" />

                                <ul class="divide-y divide-neutral-200 border border-neutral-200 rounded-lg overflow-hidden" x-show="formData['{{ $key }}'] && formData['{{ $key }}'].length > 0">
                                    <template x-for="(emp, idx) in formData['{{ $key }}']" :key="emp.id || idx">
                                        <li class="bg-neutral-50/70 px-3.5 py-2.5 flex items-center justify-between gap-3 text-xs">
                                            <div class="min-w-0">
                                                <div class="font-semibold text-[#111827] break-words" x-text="(idx + 1) + '. ' + emp.nama"></div>
                                                <div class="text-[#52525B] break-words" x-text="'NIP ' + emp.nip + ' | ' + emp.jabatan"></div>
                                            </div>
                                            <input type="hidden" :name="'data[{{ $key }}][' + idx + ']'" :value="emp.id">
                                            <button
                                                type="button"
                                                @click="removePegawaiFromList('{{ $key }}', idx)"
                                                :aria-label="'Hapus ' + emp.nama + ' dari daftar'"
                                                class="btn-ghost text-[#B91C1C] shrink-0"
                                            >
                                                Hapus
                                            </button>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        @elseif ($type === 'textarea')
                            <div class="min-w-0">
                                <label for="field_{{ $key }}" class="field-label">
                                    {{ $label }} @if ($required)<span class="text-[#B91C1C]">*</span>@endif
                                </label>
                                <textarea
                                    id="field_{{ $key }}"
                                    name="data[{{ $key }}]"
                                    rows="3"
                                    maxlength="10000"
                                    @if ($required) required @endif
                                    {{ $galat }}
                                    x-model="formData['{{ $key }}']"
                                    placeholder="{{ $placeholder }}"
                                    class="field-textarea"
                                ></textarea>
                                <x-galat :untuk="'data.' . $key" />
                            </div>
                        @elseif ($type === 'select')
                            <div class="min-w-0">
                                <label for="field_{{ $key }}" class="field-label">
                                    {{ $label }} @if ($required)<span class="text-[#B91C1C]">*</span>@endif
                                </label>
                                <select
                                    id="field_{{ $key }}"
                                    name="data[{{ $key }}]"
                                    @if ($required) required @endif
                                    {{ $galat }}
                                    x-model="formData['{{ $key }}']"
                                    class="field-select"
                                >
                                    @foreach ($options as $opt)
                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
                                <x-galat :untuk="'data.' . $key" />
                            </div>
                        @elseif ($type === 'date')
                            <div class="min-w-0">
                                <label for="field_{{ $key }}" class="field-label">
                                    {{ $label }} @if ($required)<span class="text-[#B91C1C]">*</span>@endif
                                </label>
                                <input
                                    id="field_{{ $key }}"
                                    name="data[{{ $key }}]"
                                    type="date"
                                    @if ($required) required @endif
                                    {{ $galat }}
                                    @if ($key === 'tanggal_selesai') :min="formData['tanggal_mulai'] || null" @endif
                                    x-model="formData['{{ $key }}']"
                                    class="field-input"
                                >
                                <x-galat :untuk="'data.' . $key" />
                            </div>
                        @elseif ($type === 'number')
                            <div class="min-w-0">
                                <label for="field_{{ $key }}" class="field-label">
                                    {{ $label }} @if ($required)<span class="text-[#B91C1C]">*</span>@endif
                                </label>
                                <input
                                    id="field_{{ $key }}"
                                    name="data[{{ $key }}]"
                                    type="number"
                                    min="1"
                                    @if ($required) required @endif
                                    {{ $galat }}
                                    x-model="formData['{{ $key }}']"
                                    placeholder="{{ $placeholder }}"
                                    class="field-input"
                                >
                                <x-galat :untuk="'data.' . $key" />
                            </div>
                        @else
                            <div class="min-w-0">
                                <label for="field_{{ $key }}" class="field-label">
                                    {{ $label }} @if ($required)<span class="text-[#B91C1C]">*</span>@endif
                                </label>
                                <input
                                    id="field_{{ $key }}"
                                    name="data[{{ $key }}]"
                                    type="text"
                                    maxlength="500"
                                    @if ($required) required @endif
                                    {{ $galat }}
                                    x-model="formData['{{ $key }}']"
                                    placeholder="{{ $placeholder }}"
                                    class="field-input"
                                >
                                <x-galat :untuk="'data.' . $key" />
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="pt-6 border-t border-neutral-200 space-y-2.5">
                    @if ($perluPersetujuan)
                        <p class="text-xs text-[#52525B] mb-2">
                            Admin Tata Usaha memeriksa surat ini dulu. Setelah disetujui, surat mendapat nomor dan bisa dicetak atau diunduh dari menu Arsip.
                        </p>
                    @endif
                    <button
                        type="button"
                        @click="submitWithAction('simpan')"
                        :disabled="submitting"
                        class="btn-primary w-full"
                    >
                        <span x-show="!submitting || aksiDikirim === 'draf'">{{ $kirimLabel }}</span>
                        <span x-show="submitting && aksiDikirim !== 'draf'" x-cloak>Mengirim surat...</span>
                    </button>
                    @if (! $surat || $draf)
                        <button
                            type="button"
                            @click="submitWithAction('draf')"
                            :disabled="submitting"
                            class="btn-secondary w-full"
                        >
                            <span x-show="!submitting || aksiDikirim !== 'draf'">Simpan sebagai Draf</span>
                            <span x-show="submitting && aksiDikirim === 'draf'" x-cloak>Menyimpan draf...</span>
                        </button>
                    @endif
                    @unless ($perluPersetujuan)
                        <p id="label-terbit-langsung" class="pt-2 text-xs text-[#52525B]">Atau terbitkan dan langsung:</p>
                        <div class="btn-group w-full" role="group" aria-labelledby="label-terbit-langsung">
                            <button type="button" @click="submitWithAction('print')" :disabled="submitting">Cetak</button>
                            <button type="button" @click="submitWithAction('pdf')" :disabled="submitting">Unduh PDF</button>
                            <button type="button" @click="submitWithAction('docx')" :disabled="submitting">Unduh DOCX</button>
                        </div>
                    @endunless
                </div>
            </form>
        </section>

        <section
            x-panel-pratinjau
            class="lg:col-span-7 min-w-0 lg:sticky lg:top-20 lg:h-[calc(100vh-6rem)] flex flex-col gap-3"
            @keydown.escape.window="closeFullscreen()"
        >
            <div class="shrink-0 bg-white border border-neutral-200 rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 select-none">
                <div class="flex items-center gap-2.5 min-w-0">
                    <h2 class="text-sm font-bold text-[#111827]">Pratinjau Dokumen</h2>
                    <span class="text-xs font-mono text-[#52525B]" x-text="ukuranKertas + ' (' + (ukuranKertas === 'F4' ? '215 × 330 mm' : '210 × 297 mm') + ')'"></span>
                </div>

                @include('surat.partials.alat-pratinjau')
            </div>

            <div
                x-ref="previewHost"
                tabindex="0"
                role="region"
                aria-label="Pratinjau surat, bisa digulir"
                @wheel="handlePreviewWheel($event)"
                class="surat-paper-viewport p-5 flex-1 min-h-0 max-h-[75vh] lg:max-h-none overflow-y-auto overscroll-contain"
                :class="zoomMode === 'fit' ? 'overflow-x-hidden' : 'overflow-x-auto'"
            >
                <div class="relative mx-auto overflow-hidden" :style="wrapperStyle">
                    <div
                        x-ref="paperSheet"
                        class="surat-sheet origin-top-left absolute top-0 left-0"
                        :class="ukuranKertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4'"
                        :style="`transform: scale(${previewScale}); font-family: {{ $instansi->cssFontFamily($template) }};`"
                    >
                        @include('surat.partials.pratinjau')
                    </div>
                </div>
            </div>

            <x-layar-penuh label="Pratinjau surat layar penuh" :judul="$template->nama_template">
                <x-slot:keterangan><span x-text="ukuranKertas + ' | ' + activeNomorSurat"></span></x-slot:keterangan>
                <div
                    class="surat-sheet"
                    :class="ukuranKertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4'"
                    style="font-family: {{ $instansi->cssFontFamily($template) }};"
                >
                    @include('surat.partials.pratinjau')
                </div>
            </x-layar-penuh>
        </section>
    </div>
@endsection
