@extends('layouts.app')

@php
    $user = auth()->user();
    $bisaDiubah = $riwayat->bisaDiubahOleh($user);
    $bisaDihapus = $user->isAdmin() || ! $riwayat->isApproved();
    $ukuranMm = $riwayat->ukuran_kertas === 'F4' ? '215 × 330 mm' : '210 × 297 mm';
@endphp

@section('title', 'Surat ' . $riwayat->nomor_surat . ' | SI-NADIN')
@section('section_label', 'Arsip Surat')
@section('page_title', $riwayat->nomor_surat)

@section('header_actions')
    <a href="{{ route('surat.create', ['template' => $riwayat->template_id, 'duplikat' => $riwayat->id]) }}" class="btn-secondary {{ $canExportOrPrint || $bisaDiubah ? 'order-last sm:order-none' : '' }}">
        Buat Serupa
    </a>
    @if ($bisaDiubah)
        <a href="{{ route('surat.edit', $riwayat) }}" class="btn-primary">
            {{ $riwayat->isRejected() ? 'Perbaiki & Ajukan Ulang' : 'Ubah Isi Surat' }}
        </a>
    @endif
    @if ($canExportOrPrint)
        <div class="btn-group" role="group" aria-label="Unduh surat">
            <a href="{{ route('arsip.pdf', $riwayat) }}">Unduh PDF</a>
            <a href="{{ route('arsip.docx', $riwayat) }}">Unduh DOCX</a>
        </div>
        <a href="{{ route('arsip.print', $riwayat) }}" target="_blank" rel="noopener" class="btn-primary">Cetak</a>
        @if (in_array(session('unduh'), ['pdf', 'docx'], true))
            <a href="{{ route('arsip.' . session('unduh'), $riwayat) }}" download data-unduh-otomatis hidden>Unduh otomatis</a>
        @endif
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-4 min-w-0 space-y-5">
            @if ($riwayat->isPending())
                <section class="bg-white border border-amber-300 rounded-xl p-5 sm:p-6 space-y-4">
                    <div>
                        <h2 class="text-base font-bold text-[#111827]">Menunggu Persetujuan</h2>
                        <p class="text-sm text-[#52525B] mt-1">
                            @if ($user->isAdmin())
                                Periksa isi surat di pratinjau. Nomor resmi keluar saat Anda menyetujuinya.
                            @else
                                Admin Tata Usaha sedang memeriksa surat ini. Setelah disetujui, surat bisa dicetak dan diunduh dari halaman ini.
                            @endif
                        </p>
                    </div>

                    @if ($user->isAdmin())
                        <x-peringatan-penandatangan :instansi="$instansi" />

                        <form method="POST" action="{{ route('admin.persetujuan.approve', $riwayat) }}" class="space-y-3 pt-4 border-t border-neutral-200">
                            @csrf
                            <div class="min-w-0">
                                <label for="nomor_surat_manual" class="field-label">Nomor Surat (Opsional)</label>
                                <input
                                    id="nomor_surat_manual"
                                    name="nomor_surat_manual"
                                    type="text"
                                    maxlength="120"
                                    value="{{ old('nomor_surat_manual') }}"
                                    aria-describedby="bantuan-nomor"
                                    @error('nomor_surat_manual') aria-invalid="true" @enderror
                                    class="field-input font-mono"
                                >
                                <p id="bantuan-nomor" class="mt-1.5 text-xs text-[#52525B]">Kosongkan untuk nomor otomatis: <strong class="font-mono text-[#111827] break-words">{{ $saranNomor }}</strong></p>
                                <x-galat untuk="nomor_surat_manual" />
                            </div>
                            <div class="min-w-0">
                                <label for="catatan_persetujuan" class="field-label">Catatan untuk Pemohon (Opsional)</label>
                                <input
                                    id="catatan_persetujuan"
                                    name="catatan_persetujuan"
                                    type="text"
                                    maxlength="1000"
                                    value="{{ old('catatan_persetujuan') }}"
                                    class="field-input"
                                >
                                <x-galat untuk="catatan_persetujuan" />
                            </div>
                            <button type="submit" class="btn-primary w-full">Setujui dan Terbitkan</button>
                        </form>

                        <details class="pt-3 border-t border-neutral-200" @if ($errors->has('alasan_penolakan') || old('alasan_penolakan')) open @endif>
                            <summary class="tautan-aksi text-[#B91C1C]">Tolak pengajuan</summary>
                            <form method="POST" action="{{ route('admin.persetujuan.reject', $riwayat) }}" class="mt-2 space-y-3">
                                @csrf
                                <div class="min-w-0">
                                    <label for="alasan_penolakan" class="field-label">Alasan Penolakan</label>
                                    <textarea
                                        id="alasan_penolakan"
                                        name="alasan_penolakan"
                                        rows="3"
                                        required
                                        maxlength="1000"
                                        aria-describedby="bantuan-alasan"
                                        @error('alasan_penolakan') aria-invalid="true" @enderror
                                        class="field-textarea"
                                    >{{ old('alasan_penolakan') }}</textarea>
                                    <p id="bantuan-alasan" class="mt-1.5 text-xs text-[#52525B]">Alasan ini dibaca {{ $riwayat->user->name }} saat memperbaiki surat.</p>
                                    <x-galat untuk="alasan_penolakan" />
                                </div>
                                <button type="submit" class="btn-danger w-full">Tolak Pengajuan</button>
                            </form>
                        </details>
                    @endif
                </section>
            @endif

            @if ($riwayat->isRejected())
                <section class="bg-red-50 border border-red-300 rounded-xl p-5 space-y-2">
                    <h2 class="text-base font-bold text-[#B91C1C]">Pengajuan Ditolak</h2>
                    <p class="text-sm text-[#111827] break-words">{{ $riwayat->catatan_persetujuan }}</p>
                    @if ($bisaDiubah)
                        <a href="{{ route('surat.edit', $riwayat) }}" class="tautan-aksi">Perbaiki isian lama</a>
                    @endif
                </section>
            @endif

            <section class="bg-white border border-neutral-200 rounded-xl p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-[#111827]">Informasi Surat</h2>
                <dl class="daftar-rincian">
                    <div>
                        <dt>Nomor Surat</dt>
                        <dd>
                            <span class="font-mono font-semibold">{{ $riwayat->nomor_surat }}</span>
                            @if ($riwayat->isApproved())
                                <button type="button" data-salin="{{ $riwayat->nomor_surat }}" data-salin-pesan="Nomor surat disalin." class="tautan-aksi ml-auto">Salin nomor</button>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt>Status</dt>
                        <dd class="font-semibold"><x-status-surat :surat="$riwayat" /></dd>
                    </div>
                    <div>
                        <dt>Jenis Surat</dt>
                        <dd>{{ $riwayat->template->nama_template }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal Surat</dt>
                        <dd>{{ $riwayat->tanggal_surat->format('d/m/Y') }}</dd>
                    </div>
                    <div>
                        <dt>Ukuran Kertas</dt>
                        <dd>{{ $riwayat->ukuran_kertas }} ({{ $ukuranMm }})</dd>
                    </div>
                    <div>
                        <dt>Dibuat Oleh</dt>
                        <dd>
                            <div>{{ $riwayat->user->name ?? '-' }}</div>
                            <div class="text-xs text-[#52525B]">{{ $riwayat->created_at->format('d/m/Y H:i') }}</div>
                        </dd>
                    </div>
                    @if ($riwayat->penyetuju)
                        <div>
                            <dt>{{ $riwayat->isRejected() ? 'Ditolak Oleh' : 'Disetujui Oleh' }}</dt>
                            <dd>
                                <div>{{ $riwayat->penyetuju->name }}</div>
                                @if ($riwayat->disetujui_pada)
                                    <div class="text-xs text-[#52525B]">{{ $riwayat->disetujui_pada->format('d/m/Y H:i') }}</div>
                                @endif
                            </dd>
                        </div>
                    @endif
                    @if ($riwayat->isApproved() && $riwayat->catatan_persetujuan)
                        <div>
                            <dt>Catatan TU</dt>
                            <dd>{{ $riwayat->catatan_persetujuan }}</dd>
                        </div>
                    @endif
                    @if ($riwayat->isApproved() && $riwayat->kode_verifikasi)
                        <div>
                            <dt>Kode Verifikasi</dt>
                            <dd>
                                <span class="font-mono font-semibold">{{ $riwayat->kode_verifikasi }}</span>
                                <a href="{{ route('verifikasi', ['kode' => $riwayat->kode_verifikasi]) }}" target="_blank" rel="noopener" class="tautan-aksi ml-auto">Buka halaman verifikasi</a>
                            </dd>
                        </div>
                    @endif
                </dl>

                <div class="pt-3 border-t border-neutral-200 flex flex-wrap items-center justify-between gap-2">
                    <a href="{{ route('arsip.index') }}" data-kembali class="tautan-aksi">Kembali ke Arsip</a>
                    @if ($bisaDihapus)
                        <form
                            method="POST"
                            action="{{ route('arsip.destroy', $riwayat) }}"
                            data-konfirmasi-judul="Hapus surat ini?"
                            data-konfirmasi="{{ $riwayat->nomor_surat }} hilang dari arsip. {{ $user->isAdmin() ? 'Anda' : 'Admin TU' }} masih bisa memulihkannya dari Surat Terhapus."
                            data-konfirmasi-tombol="Hapus Surat"
                            data-konfirmasi-bahaya
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-ghost text-[#B91C1C]">Hapus Surat</button>
                        </form>
                    @endif
                </div>
            </section>
        </div>

        <section
            x-panel-pratinjau
            x-data="documentViewer({ ukuranKertas: @js($riwayat->ukuran_kertas) })"
            @keydown.escape.window="closeFullscreen()"
            class="lg:col-span-8 min-w-0 lg:sticky lg:top-20 lg:h-[calc(100vh-6rem)] flex flex-col gap-3"
        >
            <div class="shrink-0 bg-white border border-neutral-200 rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 select-none">
                <div class="flex flex-wrap items-center gap-x-2.5">
                    <h2 class="text-sm font-bold text-[#111827]">Pratinjau Dokumen</h2>
                    <span class="text-xs font-mono text-[#52525B]">{{ $riwayat->ukuran_kertas }} ({{ $ukuranMm }})</span>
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
                        class="surat-sheet origin-top-left absolute top-0 left-0 {{ $riwayat->ukuran_kertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4' }}"
                        :style="`transform: scale(${previewScale}); font-family: {{ $fontNaskah }};`"
                    >
                        {!! $documentHtml !!}
                    </div>
                </div>
            </div>

            <x-layar-penuh label="Surat layar penuh" :judul="$riwayat->nomor_surat">
                <x-slot:keterangan>{{ $riwayat->template->nama_template }} ({{ $riwayat->ukuran_kertas }})</x-slot:keterangan>
                <div class="surat-sheet {{ $riwayat->ukuran_kertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4' }}" style="font-family: {{ $fontNaskah }};">
                    {!! $documentHtml !!}
                </div>
            </x-layar-penuh>
        </section>
    </div>
@endsection
