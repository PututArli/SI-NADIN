@extends('layouts.app')

@section('title', 'Buat ' . $template->nama_template . ' | SI-NADIN')
@section('section_label', 'Generator Surat (' . $template->kode_surat . ')')
@section('page_title', $template->nama_template)

@section('header_actions')
    <a href="{{ route('surat.katalog') }}" class="btn-secondary">
        Ganti Template
    </a>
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
            Data formulir disalin dari arsip nomor <strong class="font-mono">{{ $duplikatSumber->nomor_surat }}</strong>. Nomor surat baru akan dibuat otomatis saat disimpan.
        </div>
    @endif

    <div
        x-data="suratGenerator({
            templateHtml: @js($template->isi_template_html),
            schema: @js($template->skema_form_json ?? []),
            instansi: @js($instansiPayload),
            pegawaiList: @js($pegawaiPayload),
            selectedPegawaiId: @js(old('pegawai_id', $selectedPegawaiId)),
            userPegawaiId: @js($userPegawaiId),
            tanggalSurat: @js(old('tanggal_surat', $tanggalDefault)),
            nomorSuratOtomatis: @js($previewNomor['nomor_surat']),
            nomorSuratManual: @js(old('nomor_surat_manual', '')),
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
                method="POST"
                action="{{ route('surat.store', $template) }}"
                class="space-y-6"
            >
                @csrf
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

                    <div class="min-w-0">
                        <label for="nomor_surat_display" class="field-label">
                            Nomor Surat {{ auth()->user()->isAdmin() ? '(Otomatis atau Manual)' : '(Otomatis)' }}
                        </label>
                        @if (auth()->user()->isAdmin())
                            <input
                                id="nomor_surat_display"
                                name="nomor_surat_manual"
                                type="text"
                                x-model="nomorSuratManual"
                                :placeholder="nomorSuratOtomatis"
                                class="field-input font-mono"
                            >
                            <p class="mt-1.5 text-xs text-[#52525B]">Kosongkan untuk nomor otomatis: <strong class="font-mono text-[#111827]" x-text="nomorSuratOtomatis"></strong></p>
                        @else
                            <input
                                id="nomor_surat_display"
                                type="text"
                                readonly
                                value="{{ $instansi->wajib_persetujuan_admin ? 'Diterbitkan otomatis setelah disetujui TU' : '' }}"
                                @if (! $instansi->wajib_persetujuan_admin) :value="nomorSuratOtomatis" @endif
                                class="field-input font-mono"
                            >
                            @if ($instansi->wajib_persetujuan_admin)
                                <p class="mt-1.5 text-xs text-[#52525B]">Estimasi nomor setelah ACC: <strong class="font-mono text-[#111827]" x-text="nomorSuratOtomatis"></strong></p>
                            @endif
                        @endif
                        <p x-show="errorNomor" x-text="errorNomor" class="mt-1 text-xs text-[#B91C1C]" role="alert"></p>
                    </div>
                </div>

                @if ($hasAutofillField)
                    <div class="pt-6 border-t border-neutral-200 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label for="pegawai_autofill" class="text-sm font-bold text-[#111827]">Isi Otomatis Data Pegawai</label>
                            @if ($userPegawaiId)
                                <button
                                    type="button"
                                    @click="isiDataSaya()"
                                    class="text-xs font-semibold text-[#1E3A5F] hover:underline"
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
                                <option value="">Pilih pegawai berdasarkan Nama atau NIP</option>
                                @foreach ($pegawaiList as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->nip }})</option>
                                @endforeach
                            </select>
                        </div>
                        <p class="text-xs text-[#52525B]">Identitas pegawai akan langsung mengisi kolom di bawah dan tetap bisa disunting.</p>
                    </div>
                @endif

                <div class="pt-6 border-t border-neutral-200 space-y-4">
                    <h2 class="text-sm font-bold text-[#111827]">Isian Surat</h2>

                    @foreach (($template->skema_form_json ?? []) as $field)
                        @php
                            $key = $field['key'];
                            $label = $field['label'] ?? $key;
                            $type = $field['type'] ?? 'text';
                            $required = (bool) ($field['required'] ?? false);
                            $placeholder = $field['placeholder'] ?? '';
                            $options = $field['options'] ?? [];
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
                                    Belum ada pegawai yang dipilih. Pilih pegawai lalu klik Tambahkan.
                                </p>

                                <ul class="divide-y divide-neutral-200 border border-neutral-200 rounded-lg overflow-hidden" x-show="formData['{{ $key }}'] && formData['{{ $key }}'].length > 0">
                                    <template x-for="(emp, idx) in formData['{{ $key }}']" :key="emp.id || idx">
                                        <li class="bg-neutral-50/70 px-3.5 py-2.5 flex items-center justify-between gap-3 text-xs">
                                            <div class="min-w-0">
                                                <div class="font-semibold text-[#111827] truncate" x-text="(idx + 1) + '. ' + emp.nama"></div>
                                                <div class="text-[#52525B] truncate" x-text="'NIP. ' + emp.nip + ' | ' + emp.jabatan"></div>
                                            </div>
                                            <input type="hidden" :name="'data[{{ $key }}][' + idx + ']'" :value="emp.id">
                                            <button
                                                type="button"
                                                @click="removePegawaiFromList('{{ $key }}', idx)"
                                                class="min-h-[34px] px-2 text-xs font-semibold text-[#B91C1C] hover:underline shrink-0"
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
                                    @if ($required) required @endif
                                    x-model="formData['{{ $key }}']"
                                    placeholder="{{ $placeholder }}"
                                    class="field-textarea"
                                ></textarea>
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
                                    x-model="formData['{{ $key }}']"
                                    class="field-select"
                                >
                                    @foreach ($options as $opt)
                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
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
                                    x-model="formData['{{ $key }}']"
                                    class="field-input"
                                >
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
                                    x-model="formData['{{ $key }}']"
                                    placeholder="{{ $placeholder }}"
                                    class="field-input"
                                >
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
                                    @if ($required) required @endif
                                    x-model="formData['{{ $key }}']"
                                    placeholder="{{ $placeholder }}"
                                    class="field-input"
                                >
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="pt-6 border-t border-neutral-200 space-y-2.5">
                    @if ($instansi->wajib_persetujuan_admin && ! auth()->user()->isAdmin())
                        <p class="text-xs text-[#52525B] mb-2">
                            Surat akan masuk ke antrean persetujuan Admin Tata Usaha. Setelah disetujui, nomor resmi akan diterbitkan serta tombol Cetak, PDF, dan DOCX terbuka siap untuk ditandatangani.
                        </p>
                        <button
                            type="button"
                            @click="submitWithAction('simpan')"
                            :disabled="submitting"
                            class="btn-primary w-full disabled:opacity-60"
                        >
                            <span x-show="!submitting">Ajukan untuk Persetujuan Tata Usaha</span>
                            <span x-show="submitting" x-cloak>Mengirim pengajuan...</span>
                        </button>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <button
                                type="button"
                                @click="submitWithAction('print')"
                                :disabled="submitting"
                                class="btn-primary w-full disabled:opacity-60"
                            >
                                Terbitkan &amp; Cetak Langsung
                            </button>
                            <button
                                type="button"
                                @click="submitWithAction('pdf')"
                                :disabled="submitting"
                                class="btn-secondary w-full disabled:opacity-60"
                            >
                                Terbitkan &amp; Unduh PDF
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <button
                                type="button"
                                @click="submitWithAction('docx')"
                                :disabled="submitting"
                                class="btn-secondary w-full disabled:opacity-60"
                            >
                                Terbitkan &amp; Unduh DOCX
                            </button>
                            <button
                                type="button"
                                @click="submitWithAction('simpan')"
                                :disabled="submitting"
                                class="btn-secondary w-full disabled:opacity-60"
                            >
                                <span x-show="!submitting">Simpan ke Arsip Saja</span>
                                <span x-show="submitting" x-cloak>Menyimpan...</span>
                            </button>
                        </div>
                    @endif
                </div>
            </form>
        </section>

        <section
            class="lg:col-span-7 min-w-0 lg:sticky lg:top-20 lg:h-[calc(100vh-6rem)] flex flex-col gap-3"
            @keydown.escape.window="closeFullscreen()"
        >
            <div class="shrink-0 bg-white border border-neutral-200 rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 select-none">
                <div class="flex items-center gap-2.5 min-w-0">
                    <h2 class="text-sm font-bold text-[#111827]">Pratinjau Dokumen</h2>
                    <span class="text-xs font-mono text-[#52525B]" x-text="ukuranKertas + ' (' + (ukuranKertas === 'F4' ? '215 × 330 mm' : '210 × 297 mm') + ')'"></span>
                </div>

                <div class="flex items-center gap-1.5">
                    <div class="inline-flex items-center rounded-lg border border-neutral-300 bg-white p-0.5 text-xs font-semibold">
                        <button
                            type="button"
                            @click="zoomOut()"
                            aria-label="Perkecil pratinjau"
                            class="min-h-[32px] w-8 rounded-md text-[#111827] hover:bg-neutral-100"
                        >
                            &minus;
                        </button>
                        <span class="px-2 font-mono text-[#52525B] min-w-[48px] text-center" x-text="zoomPercent"></span>
                        <button
                            type="button"
                            @click="zoomIn()"
                            aria-label="Perbesar pratinjau"
                            class="min-h-[32px] w-8 rounded-md text-[#111827] hover:bg-neutral-100"
                        >
                            +
                        </button>
                    </div>

                    <button
                        type="button"
                        @click="setZoom('fit')"
                        :class="zoomMode === 'fit' ? 'bg-[#1E3A5F] text-white border-[#1E3A5F]' : 'bg-white text-[#111827] border-neutral-300 hover:bg-neutral-100'"
                        class="min-h-[36px] px-2.5 rounded-lg border text-xs font-semibold transition-colors"
                    >
                        Pas
                    </button>

                    <button
                        type="button"
                        @click="setZoom('1')"
                        :class="zoomMode === '1' ? 'bg-[#1E3A5F] text-white border-[#1E3A5F]' : 'bg-white text-[#111827] border-neutral-300 hover:bg-neutral-100'"
                        class="min-h-[36px] px-2.5 rounded-lg border text-xs font-semibold transition-colors"
                    >
                        100%
                    </button>

                    <button
                        type="button"
                        @click="openFullscreen()"
                        class="min-h-[36px] px-2.5 rounded-lg border border-neutral-300 bg-white text-xs font-semibold text-[#111827] hover:bg-neutral-100"
                    >
                        Layar Penuh
                    </button>
                </div>
            </div>

            <div
                x-ref="previewHost"
                @wheel="handlePreviewWheel($event)"
                class="surat-paper-viewport p-5 flex-1 min-h-0 max-h-[75vh] lg:max-h-none overflow-y-auto overscroll-contain"
                :class="zoomMode === 'fit' ? 'overflow-x-hidden' : 'overflow-x-auto'"
            >
                <div class="relative mx-auto overflow-hidden" :style="wrapperStyle">
                    <div
                        x-ref="paperSheet"
                        class="surat-sheet origin-top-left absolute top-0 left-0"
                        :class="ukuranKertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4'"
                        :style="`transform: scale(${previewScale}); font-family: {{ $instansi->cssFontFamily() }};`"
                    >
                        @if ($template->tampilkan_kop)
                            <div class="surat-kop-wrap">
                                <div class="surat-kop-inner">
                                    <table class="surat-kop-table">
                                        <tr>
                                            <td style="width: 80px; vertical-align: middle; text-align: center;">
                                                @if ($logoUrl)
                                                    <img src="{{ $logoUrl }}" alt="Logo Instansi" class="surat-kop-logo">
                                                @else
                                                    <div class="surat-kop-monogram">LOGO</div>
                                                @endif
                                            </td>
                                            <td style="text-align: center; vertical-align: middle; padding-left: 8px;">
                                                <p class="surat-kop-title">{{ $instansi->nama_instansi }}</p>
                                                @if ($instansi->sub_instansi)
                                                    <p class="surat-kop-subtitle">{{ $instansi->sub_instansi }}</p>
                                                @endif
                                                <p class="surat-kop-address">{{ $instansi->alamat }}</p>
                                                @if ($instansi->kontak)
                                                    <p class="surat-kop-contact">{{ $instansi->kontak }}</p>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        @endif

                        <div class="surat-body" x-html="renderedBodyHtml"></div>

                        @if ($template->tampilkan_ttd)
                            <div class="surat-ttd-block">
                                <div class="surat-ttd-single">
                                    <p style="margin: 0;">{{ $instansi->kota_instansi ?: 'Bandar Lampung' }}, <span x-text="formattedTanggalSurat"></span></p>
                                    <p style="margin: 2px 0 0 0;">{{ $instansi->jabatan_penandatangan }},</p>
                                    @if (($instansi->mode_ttd ?: 'manual') === 'gambar' && $instansi->ttdUrl())
                                        <div class="surat-ttd-img-wrap">
                                            <img src="{{ $instansi->ttdUrl() }}" alt="Tanda tangan pejabat" width="140" height="62" class="surat-ttd-img">
                                        </div>
                                    @elseif (($instansi->mode_ttd ?: 'manual') === 'elektronik')
                                        <div class="surat-tte-box">
                                            <div class="surat-tte-label">Ditandatangani secara elektronik</div>
                                            <div class="surat-tte-meta">Kode: TERBIT-SAAT-ACC</div>
                                        </div>
                                    @else
                                        <div class="surat-ttd-space"></div>
                                    @endif
                                    <p style="margin: 0;">{{ $instansi->nama_penandatangan }}</p>
                                    @if ($instansi->nip_penandatangan)
                                        <p style="margin: 2px 0 0 0;">NIP {{ $instansi->nip_penandatangan }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="surat-doc-footer surat-doc-footer-content">
                            @if (($instansi->mode_ttd ?: 'manual') === 'elektronik')
                                <p>Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).</p>
                                <p class="surat-doc-footer-meta">Sesuai UU ITE Nomor 11 Tahun 2008 Pasal 5 ayat (1) | Laman: lampung.kemenkum.go.id</p>
                            @else
                                <p style="text-align: center;">{{ $instansi->sub_instansi ?: $instansi->nama_instansi }} | {{ $instansi->alamat }} @if ($instansi->kontak) | {{ $instansi->kontak }} @endif</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <template x-teleport="body">
                <div
                    x-show="fullscreenOpen"
                    x-cloak
                    role="dialog"
                    aria-modal="true"
                    aria-label="Pratinjau surat layar penuh"
                    class="fixed inset-0 z-50 flex flex-col bg-neutral-950/85"
                >
                <div class="shrink-0 bg-white border-b border-neutral-200 px-6 py-3 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-[#111827]">Pratinjau Layar Penuh (100%)</p>
                        <p class="text-xs text-[#52525B]" x-text="ukuranKertas + ' · ' + activeNomorSurat"></p>
                    </div>
                    <button type="button" @click="closeFullscreen()" class="btn-secondary">
                        Tutup (Esc)
                    </button>
                </div>
                <div class="flex-1 min-h-0 overflow-auto overscroll-contain p-6 sm:p-10" @click.self="closeFullscreen()">
                    <div
                        class="surat-sheet"
                        :class="ukuranKertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4'"
                        style="font-family: {{ $instansi->cssFontFamily() }};"
                    >
                        @if ($template->tampilkan_kop)
                            <div class="surat-kop-wrap">
                                <div class="surat-kop-inner">
                                    <table class="surat-kop-table">
                                        <tr>
                                            <td style="width: 80px; vertical-align: middle; text-align: center;">
                                                @if ($logoUrl)
                                                    <img src="{{ $logoUrl }}" alt="Logo Instansi" class="surat-kop-logo">
                                                @else
                                                    <div class="surat-kop-monogram">LOGO</div>
                                                @endif
                                            </td>
                                            <td style="text-align: center; vertical-align: middle; padding-left: 8px;">
                                                <p class="surat-kop-title">{{ $instansi->nama_instansi }}</p>
                                                @if ($instansi->sub_instansi)
                                                    <p class="surat-kop-subtitle">{{ $instansi->sub_instansi }}</p>
                                                @endif
                                                <p class="surat-kop-address">{{ $instansi->alamat }}</p>
                                                @if ($instansi->kontak)
                                                    <p class="surat-kop-contact">{{ $instansi->kontak }}</p>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        @endif

                        <div class="surat-body" x-html="renderedBodyHtml"></div>

                        @if ($template->tampilkan_ttd)
                            <div class="surat-ttd-block">
                                <div class="surat-ttd-single">
                                    <p style="margin: 0;">{{ $instansi->kota_instansi ?: 'Bandar Lampung' }}, <span x-text="formattedTanggalSurat"></span></p>
                                    <p style="margin: 2px 0 0 0;">{{ $instansi->jabatan_penandatangan }},</p>
                                    @if (($instansi->mode_ttd ?: 'manual') === 'gambar' && $instansi->ttdUrl())
                                        <div class="surat-ttd-img-wrap">
                                            <img src="{{ $instansi->ttdUrl() }}" alt="Tanda tangan pejabat" width="140" height="62" class="surat-ttd-img">
                                        </div>
                                    @elseif (($instansi->mode_ttd ?: 'manual') === 'elektronik')
                                        <div class="surat-tte-box">
                                            <div class="surat-tte-label">Ditandatangani secara elektronik</div>
                                            <div class="surat-tte-meta">Kode: TERBIT-SAAT-ACC</div>
                                        </div>
                                    @else
                                        <div class="surat-ttd-space"></div>
                                    @endif
                                    <p style="margin: 0;">{{ $instansi->nama_penandatangan }}</p>
                                    @if ($instansi->nip_penandatangan)
                                        <p style="margin: 2px 0 0 0;">NIP {{ $instansi->nip_penandatangan }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="surat-doc-footer surat-doc-footer-content">
                            @if (($instansi->mode_ttd ?: 'manual') === 'elektronik')
                                <p>Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).</p>
                                <p class="surat-doc-footer-meta">Sesuai UU ITE Nomor 11 Tahun 2008 Pasal 5 ayat (1) | Laman: lampung.kemenkum.go.id</p>
                            @else
                                <p style="text-align: center;">{{ $instansi->sub_instansi ?: $instansi->nama_instansi }} | {{ $instansi->alamat }} @if ($instansi->kontak) | {{ $instansi->kontak }} @endif</p>
                            @endif
                        </div>
                    </div>
                </div>
                </div>
            </template>
        </section>
    </div>
@endsection
