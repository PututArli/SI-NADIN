@extends('layouts.app')

@section('title', 'Surat Terhapus | SI-NADIN')
@section('section_label', 'Kelola')
@section('page_title', 'Surat Terhapus')

@section('content')
    <div x-data="liveFilter()" class="space-y-6">
        <p class="text-sm text-[#52525B] max-w-3xl">
            Surat di sini tidak tampil di arsip, tetapi nomornya tetap terpakai. Nomor baru bisa dipakai lagi setelah suratnya dihapus selamanya.
        </p>

        <form
            x-ref="filterForm"
            method="GET"
            action="{{ route('admin.terhapus.index') }}"
            @submit.prevent="fetchResults()"
            class="flex flex-col md:flex-row md:items-end gap-3"
        >
            <div class="md:w-96 min-w-0">
                <label for="search" class="field-label">Cari Nomor atau Perihal</label>
                <input id="search" name="search" type="search" value="{{ $search }}" @input="scheduleFetch(280)" class="field-input">
            </div>
            <x-reset-saringan />
        </form>

        <x-status-saringan memuat="Memuat surat terhapus..." />

        <div x-ref="resultsContainer" data-filter-results>
            <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
                @if ($daftar->isEmpty())
                    <div class="px-6 py-12 text-center">
                        @if ($search !== '')
                            <p class="text-base font-semibold text-[#111827]">Tidak ada surat yang cocok.</p>
                            <a href="{{ route('admin.terhapus.index') }}" class="btn-secondary mt-4">Tampilkan Semua</a>
                        @else
                            <p class="text-base font-semibold text-[#111827]">Tidak ada surat terhapus.</p>
                            <p class="text-sm text-[#52525B] mt-1">Surat yang dihapus dari arsip muncul di sini dan bisa dipulihkan.</p>
                        @endif
                    </div>
                @else
                    <div class="tabel-wadah">
                        <table class="tabel-tumpuk w-full text-sm text-left border-collapse">
                            <thead class="bg-neutral-50/80 border-b border-neutral-200 text-xs font-semibold text-[#52525B]">
                                <tr>
                                    <th class="px-5 py-3">Surat</th>
                                    <th class="px-5 py-3">Status Terakhir</th>
                                    <th class="px-5 py-3">Dihapus</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200">
                                @foreach ($daftar as $surat)
                                    <tr class="hover:bg-neutral-50/70">
                                        <td class="px-5 py-3.5 break-words">
                                            <div class="font-mono font-semibold text-[#111827]">{{ $surat->nomor_surat }}</div>
                                            <div class="text-xs text-[#52525B]">{{ $surat->judul_ringkas ?: $surat->template->nama_template }}</div>
                                        </td>
                                        <td data-label="Status terakhir" class="px-5 py-3.5 text-xs font-semibold"><x-status-surat :surat="$surat" /></td>
                                        <td data-label="Dihapus" class="px-5 py-3.5 text-[#52525B]">
                                            <div>
                                                <div class="whitespace-nowrap">{{ $surat->deleted_at->format('d/m/Y H:i') }}</div>
                                                <div class="text-xs">{{ $surat->penghapus->name ?? 'Tidak tercatat' }}</div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <div class="baris-aksi flex flex-wrap items-center justify-end gap-1">
                                                <form method="POST" action="{{ route('admin.terhapus.pulihkan', $surat->id) }}">
                                                    @csrf
                                                    <button type="submit" class="btn-ghost text-[#1E3A5F]">Pulihkan</button>
                                                </form>
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.terhapus.destroy', $surat->id) }}"
                                                    data-konfirmasi-judul="Hapus selamanya?"
                                                    data-konfirmasi="{{ $surat->nomor_surat }} tidak bisa dipulihkan lagi.{{ $surat->isApproved() ? ' Nomornya juga bisa terpakai oleh surat lain.' : '' }}"
                                                    data-konfirmasi-tombol="Hapus Selamanya"
                                                    data-konfirmasi-bahaya
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-ghost text-[#B91C1C]">Hapus Selamanya</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($daftar->hasPages())
                        <div class="px-5 py-3.5 border-t border-neutral-200">{{ $daftar->links() }}</div>
                    @endif
                @endif
            </section>
        </div>
    </div>
@endsection
