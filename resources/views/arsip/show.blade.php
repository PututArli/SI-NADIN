@extends('layouts.app')

@section('title', 'Detail Arsip ' . $riwayat->nomor_surat . ' | SI-NADIN')
@section('section_label', 'Arsip Surat')
@section('page_title', $riwayat->nomor_surat)

@section('header_actions')
    @if ($canExportOrPrint)
        <a href="{{ route('arsip.print', $riwayat) }}" target="_blank" rel="noopener" class="btn-primary">Cetak Langsung</a>
        <a href="{{ route('arsip.pdf', $riwayat) }}" class="btn-secondary">Unduh PDF</a>
        <a href="{{ route('arsip.docx', $riwayat) }}" class="btn-secondary">Unduh DOCX</a>
    @endif
    <a href="{{ route('surat.create', ['template' => $riwayat->template_id, 'duplikat' => $riwayat->id]) }}" class="btn-secondary">
        {{ $riwayat->isRejected() ? 'Perbaiki & Ajukan Ulang' : 'Buat Serupa' }}
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <aside class="lg:col-span-4 space-y-5">
            @if ($riwayat->isPending())
                <section class="bg-white border border-amber-300 rounded-xl p-6 space-y-4">
                    <div>
                        <p class="text-xs font-semibold text-amber-800">Status Pengajuan</p>
                        <h2 class="text-base font-bold text-[#111827] mt-0.5">Menunggu Persetujuan Tata Usaha</h2>
                        <p class="text-xs text-[#52525B] mt-1">
                            @if (auth()->user()->isAdmin())
                                Periksa isi surat di sebelah kanan. Saat disetujui, nomor resmi akan langsung diterbitkan dan dokumen siap dicetak untuk ditandatangani.
                            @else
                                Tombol Cetak Langsung, Unduh PDF, dan Unduh DOCX akan aktif otomatis setelah Admin Tata Usaha menyetujui surat ini.
                            @endif
                        </p>
                    </div>

                    @if (auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('admin.persetujuan.approve', $riwayat) }}" class="space-y-3 pt-3 border-t border-neutral-200">
                            @csrf
                            <div class="min-w-0">
                                <label for="nomor_surat_manual" class="field-label">Nomor Surat Resmi (Opsional Ubah)</label>
                                <input
                                    id="nomor_surat_manual"
                                    name="nomor_surat_manual"
                                    type="text"
                                    value="{{ old('nomor_surat_manual', $saranNomor) }}"
                                    class="field-input font-mono"
                                >
                            </div>
                            <div class="min-w-0">
                                <label for="catatan_approve" class="field-label">Catatan Persetujuan (Opsional)</label>
                                <input
                                    id="catatan_approve"
                                    name="catatan_persetujuan"
                                    type="text"
                                    placeholder="Contoh: Sudah diverifikasi Bagian TU"
                                    class="field-input"
                                >
                            </div>
                            <button type="submit" class="btn-primary w-full">
                                Setujui &amp; Terbitkan Surat
                            </button>
                        </form>

                        <details class="pt-3 border-t border-neutral-200">
                            <summary class="text-xs font-semibold text-[#B91C1C]">Tolak pengajuan surat</summary>
                            <form method="POST" action="{{ route('admin.persetujuan.reject', $riwayat) }}" class="mt-3 space-y-3">
                                @csrf
                                <div class="min-w-0">
                                    <label for="catatan_reject" class="field-label">Alasan Penolakan</label>
                                    <textarea
                                        id="catatan_reject"
                                        name="catatan_persetujuan"
                                        rows="2"
                                        required
                                        placeholder="Jelaskan bagian yang perlu diperbaiki pegawai"
                                        class="field-textarea"
                                    ></textarea>
                                </div>
                                <button type="submit" class="w-full min-h-[40px] rounded-lg border border-red-300 bg-red-50 px-4 py-2 text-xs font-semibold text-[#B91C1C] hover:bg-red-100">
                                    Konfirmasi Tolak Pengajuan
                                </button>
                            </form>
                        </details>
                    @endif
                </section>
            @endif

            @if ($riwayat->isRejected())
                <section class="bg-red-50 border border-red-200 rounded-xl p-5 space-y-2">
                    <h2 class="text-sm font-bold text-[#B91C1C]">Pengajuan Surat Ditolak</h2>
                    <p class="text-sm text-[#111827]">{{ $riwayat->catatan_persetujuan ?: 'Perlu perbaikan data sebelum diajukan kembali.' }}</p>
                    <p class="text-xs text-[#52525B]">Gunakan tombol "Perbaiki &amp; Ajukan Ulang" di kanan atas untuk menyalin isian lama dan mengajukan ulang.</p>
                </section>
            @endif

            <section class="bg-white border border-neutral-200 rounded-xl p-6 space-y-4">
                <h2 class="text-sm font-bold text-[#111827]">Informasi Dokumen</h2>
                <dl class="divide-y divide-neutral-200 text-sm">
                    <div class="py-2.5 flex justify-between gap-3">
                        <dt class="text-[#52525B]">Nomor Surat</dt>
                        <dd class="font-mono font-semibold text-[#111827] text-right">{{ $riwayat->nomor_surat }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-3">
                        <dt class="text-[#52525B]">Status</dt>
                        <dd class="text-right font-semibold {{ $riwayat->isApproved() ? 'text-[#15803D]' : ($riwayat->isPending() ? 'text-amber-800' : 'text-[#B91C1C]') }}">
                            {{ $riwayat->statusLabel() }}
                        </dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-3">
                        <dt class="text-[#52525B]">Jenis Template</dt>
                        <dd class="font-medium text-[#111827] text-right">{{ $riwayat->template->nama_template }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-3">
                        <dt class="text-[#52525B]">Tanggal Surat</dt>
                        <dd class="text-[#111827] text-right">{{ $riwayat->tanggal_surat->format('d/m/Y') }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-3">
                        <dt class="text-[#52525B]">Ukuran Kertas</dt>
                        <dd class="text-[#111827] text-right">{{ $riwayat->ukuran_kertas }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-3">
                        <dt class="text-[#52525B]">Diajukan Oleh</dt>
                        <dd class="text-[#111827] text-right">{{ $riwayat->user->name ?? '-' }}</dd>
                    </div>
                    @if ($riwayat->penyetuju)
                        <div class="py-2.5 flex justify-between gap-3">
                            <dt class="text-[#52525B]">{{ $riwayat->isRejected() ? 'Ditolak Oleh' : 'Disetujui Oleh' }}</dt>
                            <dd class="text-[#111827] text-right">
                                <div>{{ $riwayat->penyetuju->name }}</div>
                                @if ($riwayat->disetujui_pada)
                                    <div class="text-xs text-[#52525B]">{{ $riwayat->disetujui_pada->format('d/m/Y H:i') }}</div>
                                @endif
                            </dd>
                        </div>
                    @endif
                    @if ($riwayat->isApproved() && $riwayat->kode_verifikasi)
                        <div class="py-2.5 flex justify-between gap-3">
                            <dt class="text-[#52525B]">Kode Verifikasi</dt>
                            <dd class="font-mono text-xs font-semibold text-[#1E3A5F] text-right">{{ $riwayat->kode_verifikasi }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="pt-4 border-t border-neutral-200 flex items-center justify-between gap-2">
                    <a href="{{ route('arsip.index') }}" class="text-sm font-semibold text-[#1E3A5F] hover:underline">
                        Kembali ke Arsip
                    </a>
                    @if (auth()->user()->isAdmin() || ! $riwayat->isApproved())
                        <form method="POST" action="{{ route('arsip.destroy', $riwayat) }}" onsubmit="return confirm('Hapus arsip surat ini secara permanen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-ghost text-[#B91C1C]">Hapus Arsip</button>
                        </form>
                    @endif
                </div>
            </section>
        </aside>

        <section
            x-data="documentViewer({ ukuranKertas: @js($riwayat->ukuran_kertas) })"
            @keydown.escape.window="closeFullscreen()"
            class="lg:col-span-8 min-w-0 lg:sticky lg:top-20 lg:h-[calc(100vh-6rem)] flex flex-col gap-3"
        >
            <div class="shrink-0 bg-white border border-neutral-200 rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 select-none">
                <div class="flex items-center gap-2.5">
                    <h2 class="text-sm font-bold text-[#111827]">Pratinjau Dokumen</h2>
                    <span class="text-xs font-mono text-[#52525B]">{{ $riwayat->ukuran_kertas }} ({{ $riwayat->ukuran_kertas === 'F4' ? '215 × 330 mm' : '210 × 297 mm' }})</span>
                </div>

                <div class="flex items-center gap-1.5">
                    <div class="inline-flex items-center rounded-lg border border-neutral-300 bg-white p-0.5 text-xs font-semibold">
                        <button type="button" @click="zoomOut()" aria-label="Perkecil pratinjau" class="min-h-[32px] w-8 rounded-md text-[#111827] hover:bg-neutral-100">&minus;</button>
                        <span class="px-2 font-mono text-[#52525B] min-w-[48px] text-center" x-text="zoomPercent"></span>
                        <button type="button" @click="zoomIn()" aria-label="Perbesar pratinjau" class="min-h-[32px] w-8 rounded-md text-[#111827] hover:bg-neutral-100">+</button>
                    </div>
                    <button
                        type="button"
                        @click="setZoom('fit')"
                        :class="zoomMode === 'fit' ? 'bg-[#1E3A5F] text-white border-[#1E3A5F]' : 'bg-white text-[#111827] border-neutral-300 hover:bg-neutral-100'"
                        class="min-h-[36px] px-2.5 rounded-lg border text-xs font-semibold"
                    >
                        Pas
                    </button>
                    <button
                        type="button"
                        @click="setZoom('1')"
                        :class="zoomMode === '1' ? 'bg-[#1E3A5F] text-white border-[#1E3A5F]' : 'bg-white text-[#111827] border-neutral-300 hover:bg-neutral-100'"
                        class="min-h-[36px] px-2.5 rounded-lg border text-xs font-semibold"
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
                        class="surat-sheet origin-top-left absolute top-0 left-0 {{ $riwayat->ukuran_kertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4' }}"
                        :style="`transform: scale(${previewScale}); font-family: {{ $instansi->cssFontFamily() }};`"
                    >
                        {!! $documentHtml !!}
                    </div>
                </div>
            </div>

            <template x-teleport="body">
                <div
                    x-show="fullscreenOpen"
                    x-cloak
                    role="dialog"
                    aria-modal="true"
                    aria-label="Pratinjau arsip layar penuh"
                    class="fixed inset-0 z-50 flex flex-col bg-neutral-950/85"
                >
                <div class="shrink-0 bg-white border-b border-neutral-200 px-6 py-3 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-[#111827]">{{ $riwayat->nomor_surat }}</p>
                        <p class="text-xs text-[#52525B]">{{ $riwayat->template->nama_template }} ({{ $riwayat->ukuran_kertas }})</p>
                    </div>
                    <button type="button" @click="closeFullscreen()" class="btn-secondary">Tutup (Esc)</button>
                </div>
                <div class="flex-1 min-h-0 overflow-auto overscroll-contain p-6 sm:p-10" @click.self="closeFullscreen()">
                    <div class="surat-sheet {{ $riwayat->ukuran_kertas === 'F4' ? 'surat-sheet-f4' : 'surat-sheet-a4' }}" style="font-family: {{ $instansi->cssFontFamily() }};">
                        {!! $documentHtml !!}
                    </div>
                </div>
                </div>
            </template>
        </section>
    </div>
@endsection
