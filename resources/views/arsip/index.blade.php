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
                    Terdapat <strong class="text-amber-800">{{ $pendingCount }} pengajuan surat</strong> menunggu persetujuan Tata Usaha.
                </p>
                <a href="{{ route('arsip.index', ['status_surat' => 'menunggu_persetujuan']) }}" class="text-sm font-semibold text-[#1E3A5F] hover:underline">
                    Tampilkan yang menunggu persetujuan
                </a>
            </div>
        @endif

        <form
            x-ref="filterForm"
            method="GET"
            action="{{ route('arsip.index') }}"
            @submit.prevent="fetchResults()"
            class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end"
        >
            <div class="md:col-span-3 min-w-0">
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
            <div class="md:col-span-3 min-w-0">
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
            <div class="md:col-span-2 min-w-0">
                <label for="status_surat" class="field-label">Status</label>
                <select id="status_surat" name="status_surat" @change="fetchResults()" class="field-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu_persetujuan" @selected(($filters['status_surat'] ?? '') === 'menunggu_persetujuan')>Menunggu Persetujuan</option>
                    <option value="disetujui" @selected(($filters['status_surat'] ?? '') === 'disetujui')>Disetujui &amp; Terbit</option>
                    <option value="ditolak" @selected(($filters['status_surat'] ?? '') === 'ditolak')>Ditolak</option>
                </select>
            </div>
            <div class="md:col-span-3 grid grid-cols-2 gap-2 min-w-0">
                <div class="min-w-0">
                    <label for="tanggal_dari" class="field-label">Dari</label>
                    <input id="tanggal_dari" name="tanggal_dari" type="date" value="{{ $filters['tanggal_dari'] ?? '' }}" @change="fetchResults()" class="field-input">
                </div>
                <div class="min-w-0">
                    <label for="tanggal_sampai" class="field-label">Sampai</label>
                    <input id="tanggal_sampai" name="tanggal_sampai" type="date" value="{{ $filters['tanggal_sampai'] ?? '' }}" @change="fetchResults()" class="field-input">
                </div>
            </div>
            <div class="md:col-span-1">
                <button
                    type="button"
                    x-show="hasActiveFilter"
                    x-cloak
                    @click="resetFilters()"
                    class="btn-secondary w-full"
                >
                    Reset
                </button>
            </div>
        </form>

        <div x-show="loading" x-cloak role="status" class="text-xs font-medium text-[#1E3A5F]">Memuat daftar arsip...</div>
        <div x-show="error" x-cloak x-text="error" role="alert" class="text-xs font-medium text-[#B91C1C]"></div>

        <div x-ref="resultsContainer" data-filter-results>
            <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
                @if ($riwayatList->isEmpty())
                    <div class="p-12 text-center">
                        <p class="text-base font-semibold text-[#111827]">Belum ada arsip surat ditemukan.</p>
                        <p class="text-sm text-[#52525B] mt-1">
                            @if (! empty($filters['search']) || ! empty($filters['template_id']) || ! empty($filters['status_surat']) || ! empty($filters['tanggal_dari']) || ! empty($filters['tanggal_sampai']))
                                Tidak ada surat yang cocok dengan filter saat ini.
                            @else
                                Mulai buat surat dari katalog template untuk mengajukan atau mengarsipkan surat pertama Anda.
                            @endif
                        </p>
                        <a href="{{ route('surat.katalog') }}" class="btn-primary mt-4">Buka Katalog Surat</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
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
                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                            <a href="{{ route('arsip.show', $item) }}" class="font-mono font-semibold text-[#1E3A5F] hover:underline">
                                                {{ $item->nomor_surat }}
                                            </a>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <div class="font-medium text-[#111827]">{{ $item->judul_ringkas ?: $item->template->nama_template }}</div>
                                            <div class="text-xs text-[#52525B]">{{ $item->template->nama_template }} &middot; {{ $item->ukuran_kertas }}</div>
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap text-xs font-semibold">
                                            @if ($item->isApproved())
                                                <span class="text-[#15803D]">Disetujui</span>
                                            @elseif ($item->isPending())
                                                <span class="text-amber-800">Menunggu ACC</span>
                                            @else
                                                <span class="text-[#B91C1C]">Ditolak</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap text-[#52525B]">
                                            {{ $item->tanggal_surat->format('d/m/Y') }}
                                        </td>
                                        @if (auth()->user()->isAdmin())
                                            <td class="px-5 py-3.5 text-xs text-[#52525B]">{{ $item->user->name ?? '-' }}</td>
                                        @endif
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1">
                                                @if ($item->isApproved())
                                                    <a href="{{ route('arsip.print', $item) }}" target="_blank" rel="noopener" class="btn-ghost text-[#1E3A5F]">Cetak</a>
                                                    <a href="{{ route('arsip.pdf', $item) }}" class="btn-ghost">PDF</a>
                                                    <a href="{{ route('arsip.docx', $item) }}" class="btn-ghost">DOCX</a>
                                                @elseif ($item->isPending() && auth()->user()->isAdmin())
                                                    <a href="{{ route('arsip.show', $item) }}" class="btn-ghost text-[#1E3A5F]">Tinjau &amp; ACC</a>
                                                @else
                                                    <a href="{{ route('arsip.show', $item) }}" class="btn-ghost text-[#52525B]">Lihat</a>
                                                @endif
                                                <a href="{{ route('surat.create', ['template' => $item->template_id, 'duplikat' => $item->id]) }}" class="btn-ghost text-[#52525B]">Buat Serupa</a>
                                                @if (auth()->user()->isAdmin() || ! $item->isApproved())
                                                    <form method="POST" action="{{ route('arsip.destroy', $item) }}" onsubmit="return confirm('Hapus arsip surat ini?');">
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
