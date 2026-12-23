@extends('layouts.app')

@section('title', 'Arsip Surat | SI-NADIN')
@section('section_label', 'Persuratan')
@section('page_title', auth()->user()->isAdmin() ? 'Arsip & Persetujuan Surat' : 'Arsip Surat Saya')

@section('header_actions')
    <a href="{{ route('surat.katalog') }}" class="btn-primary">
        Buat Surat Baru
    </a>
@endsection

@section('content')
    <div x-data="liveFilter()" class="space-y-6">
        @if (auth()->user()->isAdmin() && $pendingCount > 0 && ($filters['status_surat'] ?? '') !== 'menunggu_persetujuan')
            <div class="bg-white border border-amber-300 rounded-xl px-5 py-3.5 flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-[#111827]">
                    <strong class="text-amber-800">{{ $pendingCount }} surat</strong> menunggu persetujuan Tata Usaha.
                </p>
                <a href="{{ route('arsip.index', ['status_surat' => 'menunggu_persetujuan']) }}" class="tautan-aksi">
                    Tampilkan yang menunggu
                </a>
            </div>
        @endif

        <form
            x-ref="filterForm"
            method="GET"
            action="{{ route('arsip.index') }}"
            @submit.prevent="fetchResults()"
            class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-[1.2fr_1.2fr_1fr_1.4fr_auto] gap-3 items-end"
        >
            <div class="min-w-0">
                <label for="search" class="field-label">Cari Nomor atau Nama</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    @input="scheduleFetch(280)"
                    placeholder="W.9-UM atau nama pegawai"
                    class="field-input"
                >
            </div>
            <div class="min-w-0">
                <label for="template_id" class="field-label">Jenis Surat</label>
                <select id="template_id" name="template_id" @change="fetchResults()" class="field-select">
                    <option value="">Semua Jenis Surat</option>
                    @foreach ($templates as $tpl)
                        <option value="{{ $tpl->id }}" @selected((string) ($filters['template_id'] ?? '') === (string) $tpl->id)>
                            {{ $tpl->kode_surat }} - {{ $tpl->nama_template }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0">
                <label for="status_surat" class="field-label">Status</label>
                <select id="status_surat" name="status_surat" @change="fetchResults()" class="field-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu_persetujuan" @selected(($filters['status_surat'] ?? '') === 'menunggu_persetujuan')>Menunggu Persetujuan</option>
                    <option value="draf" @selected(($filters['status_surat'] ?? '') === 'draf')>Draf Saya</option>
                    <option value="disetujui" @selected(($filters['status_surat'] ?? '') === 'disetujui')>Terbit</option>
                    <option value="ditolak" @selected(($filters['status_surat'] ?? '') === 'ditolak')>Ditolak</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2 min-w-0">
                <div class="min-w-0">
                    <label for="tanggal_dari" class="field-label">Dari Tanggal</label>
                    <input id="tanggal_dari" name="tanggal_dari" type="date" value="{{ $filters['tanggal_dari'] ?? '' }}" @change="fetchResults()" class="field-input">
                </div>
                <div class="min-w-0">
                    <label for="tanggal_sampai" class="field-label">Sampai Tanggal</label>
                    <input id="tanggal_sampai" name="tanggal_sampai" type="date" value="{{ $filters['tanggal_sampai'] ?? '' }}" @change="fetchResults()" class="field-input">
                </div>
            </div>
            <x-reset-saringan class="sm:max-xl:col-span-2 sm:max-xl:justify-self-start" />
        </form>

        <x-status-saringan memuat="Memuat daftar arsip..." />

        <div x-ref="resultsContainer" data-filter-results>
            <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
                @if ($riwayatList->isEmpty())
                    <div class="px-6 py-12 text-center">
                        @if (array_filter($filters) !== [])
                            <p class="text-base font-semibold text-[#111827]">Tidak ada surat yang cocok.</p>
                            <p class="text-sm text-[#52525B] mt-1">Ubah kata kunci, status, atau rentang tanggalnya.</p>
                            <a href="{{ route('arsip.index') }}" class="btn-secondary mt-4">Tampilkan Semua Surat</a>
                        @else
                            <p class="text-base font-semibold text-[#111827]">Arsip masih kosong.</p>
                            <p class="text-sm text-[#52525B] mt-1">Surat yang Anda buat akan tersimpan di sini.</p>
                            <a href="{{ route('surat.katalog') }}" class="btn-primary mt-4">Pilih Template Surat</a>
                        @endif
                    </div>
                @else
                    <div class="px-5 py-2.5 border-b border-neutral-200 flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
                        <p class="text-xs text-[#52525B]">{{ $riwayatList->total() }} surat{{ array_filter($filters) !== [] ? ' sesuai saringan' : '' }}</p>
                        <a href="{{ route('arsip.ekspor', array_filter($filters)) }}" download class="tautan-aksi">Unduh Daftar (CSV)</a>
                    </div>
                    <div class="tabel-wadah">
                        <table class="tabel-tumpuk w-full text-sm text-left border-collapse">
                            <thead class="bg-neutral-50/80 border-b border-neutral-200 text-xs font-semibold text-[#52525B]">
                                <tr>
                                    <th class="px-5 py-3">Nomor Surat</th>
                                    <th class="px-5 py-3">Jenis &amp; Keterangan</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3">Tanggal</th>
                                    @if (auth()->user()->isAdmin())
                                        <th class="px-5 py-3">Pemohon</th>
                                    @endif
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200">
                                @foreach ($riwayatList as $item)
                                    <tr class="hover:bg-neutral-50/70">
                                        <td class="px-5 py-3.5">
                                            @if ($item->isDraft())
                                                <span class="text-[#52525B]">Belum bernomor</span>
                                            @else
                                                <a href="{{ route('arsip.show', $item) }}" class="tautan-aksi font-mono break-words">
                                                    {{ $item->nomor_surat }}
                                                </a>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 break-words">
                                            <div class="font-medium text-[#111827]">{{ $item->judul_ringkas ?: $item->template->nama_template }}</div>
                                            <div class="text-xs text-[#52525B]">{{ $item->template->nama_template }} &middot; {{ $item->ukuran_kertas }}</div>
                                        </td>
                                        <td data-label="Status" class="px-5 py-3.5 text-xs font-semibold">
                                            <x-status-surat :surat="$item" />
                                        </td>
                                        <td data-label="Tanggal" class="px-5 py-3.5 whitespace-nowrap text-[#52525B]">
                                            {{ $item->tanggal_surat->format('d/m/Y') }}
                                        </td>
                                        @if (auth()->user()->isAdmin())
                                            <td data-label="Pemohon" class="px-5 py-3.5 text-xs text-[#52525B]">{{ $item->user->name ?? '-' }}</td>
                                        @endif
                                        <td class="px-5 py-3.5 text-right">
                                            <div class="baris-aksi flex flex-wrap items-center justify-end gap-1">
                                                @if ($item->isApproved())
                                                    <a href="{{ route('arsip.print', $item) }}" target="_blank" rel="noopener" class="btn-ghost text-[#1E3A5F]">Cetak</a>
                                                    <a href="{{ route('arsip.pdf', $item) }}" class="btn-ghost">PDF</a>
                                                    <a href="{{ route('arsip.docx', $item) }}" class="btn-ghost">DOCX</a>
                                                @elseif ($item->isPending() && auth()->user()->isAdmin())
                                                    <a href="{{ route('arsip.show', $item) }}" class="btn-ghost text-[#1E3A5F]">Tinjau</a>
                                                @elseif ($item->bisaDiubahOleh(auth()->user()))
                                                    <a href="{{ route('surat.edit', $item) }}" class="btn-ghost text-[#1E3A5F]">{{ match (true) { $item->isDraft() => 'Lanjutkan', $item->isRejected() => 'Perbaiki', default => 'Ubah' } }}</a>
                                                @else
                                                    <a href="{{ route('arsip.show', $item) }}" class="btn-ghost text-[#52525B]">Lihat</a>
                                                @endif
                                                @unless ($item->isDraft())
                                                    <a href="{{ route('surat.create', ['template' => $item->template_id, 'duplikat' => $item->id]) }}" class="btn-ghost text-[#52525B]">Buat Serupa</a>
                                                @endunless
                                                @if (auth()->user()->isAdmin() || ! $item->isApproved())
                                                    <form
                                                        method="POST"
                                                        action="{{ route('arsip.destroy', $item) }}"
                                                        data-konfirmasi-judul="{{ $item->isDraft() ? 'Hapus draf ini?' : 'Hapus surat ini?' }}"
                                                        data-konfirmasi="{{ $item->isDraft()
                                                            ? 'Isian draf ' . $item->template->nama_template . ' tidak bisa dikembalikan.'
                                                            : $item->nomor_surat . ' hilang dari arsip. ' . (auth()->user()->isAdmin() ? 'Anda' : 'Admin TU') . ' masih bisa memulihkannya dari Surat Terhapus.' }}"
                                                        data-konfirmasi-tombol="Hapus"
                                                        data-konfirmasi-bahaya
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-ghost text-[#B91C1C]">Hapus</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($riwayatList->hasPages())
                        <div class="px-5 py-3.5 border-t border-neutral-200">
                            {{ $riwayatList->links() }}
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </div>
@endsection
