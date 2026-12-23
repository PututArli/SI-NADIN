@extends('layouts.app')

@section('title', 'Template Surat | SI-NADIN')
@section('section_label', 'Tata Usaha')
@section('page_title', 'Template Surat')

@section('header_actions')
    <a href="{{ route('admin.template.create') }}" class="btn-primary">
        Buat Template Baru
    </a>
@endsection

@section('content')
    <div x-data="liveFilter()" class="space-y-6">
        <form
            x-ref="filterForm"
            method="GET"
            action="{{ route('admin.template.index') }}"
            @submit.prevent="fetchResults()"
            class="flex flex-col md:flex-row md:items-end gap-3"
        >
            <div class="md:flex-1 min-w-0">
                <label for="search" class="field-label">Cari Nama atau Kode Surat</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    value="{{ $search }}"
                    @input="scheduleFetch(280)"
                    placeholder="Contoh: Tugas, Cuti, Keterangan"
                    class="field-input"
                >
            </div>
            <div class="md:flex-1 min-w-0">
                <label for="kategori" class="field-label">Kategori</label>
                <select id="kategori" name="kategori" @change="fetchResults()" class="field-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($kategori === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <x-reset-saringan />
        </form>

        <x-status-saringan memuat="Memuat daftar template..." />

        <div x-ref="resultsContainer" data-filter-results>
            <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
                @if ($templates->isEmpty())
                    <div class="px-6 py-12 text-center">
                        @if ($search !== '' || $kategori !== '')
                            <p class="text-sm font-semibold text-[#111827]">Tidak ada template yang cocok.</p>
                            <p class="text-sm text-[#52525B] mt-1">Ubah kata kunci atau pilih semua kategori.</p>
                            <a href="{{ route('admin.template.index') }}" class="btn-secondary mt-4">Tampilkan Semua Template</a>
                        @else
                            <p class="text-sm font-semibold text-[#111827]">Belum ada template surat.</p>
                            <p class="text-sm text-[#52525B] mt-1">Pegawai baru bisa membuat surat setelah ada template yang aktif.</p>
                            <a href="{{ route('admin.template.create') }}" class="btn-primary mt-4">Buat Template Baru</a>
                        @endif
                    </div>
                @else
                    <div class="tabel-wadah">
                        <table class="tabel-tumpuk w-full text-sm text-left border-collapse">
                            <thead class="bg-neutral-50/80 border-b border-neutral-200 text-xs font-semibold text-[#52525B]">
                                <tr>
                                    <th class="px-5 py-3">Kode &amp; Nama Template</th>
                                    <th class="px-5 py-3">Kategori</th>
                                    <th class="px-5 py-3">Kolom Isian</th>
                                    <th class="px-5 py-3">Dipakai</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200">
                                @foreach ($templates as $tpl)
                                    <tr class="hover:bg-neutral-50/70">
                                        <td class="px-5 py-3.5">
                                            <div class="flex flex-wrap items-baseline gap-x-2">
                                                <span class="font-mono text-xs font-semibold text-[#1E3A5F]">{{ $tpl->kode_surat }}</span>
                                                <span class="font-semibold text-[#111827]">{{ $tpl->nama_template }}</span>
                                            </div>
                                            @if ($tpl->deskripsi)
                                                <p class="text-xs text-[#52525B] mt-0.5 line-clamp-1">{{ $tpl->deskripsi }}</p>
                                            @endif
                                        </td>
                                        <td data-label="Kategori" class="px-5 py-3.5 text-[#111827]">{{ $tpl->kategori }}</td>
                                        <td data-label="Kolom isian" class="px-5 py-3.5 text-[#52525B]">{{ count($tpl->skema_form_json ?? []) }}</td>
                                        <td data-label="Dipakai" class="px-5 py-3.5 whitespace-nowrap text-[#52525B]">{{ $tpl->riwayat_surat_count }} surat</td>
                                        <td data-label="Status" class="px-5 py-3.5 whitespace-nowrap text-xs font-semibold">
                                            @if ($tpl->status_aktif)
                                                <span class="text-[#15803D]">Aktif</span>
                                            @else
                                                <span class="text-[#52525B]">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <div class="baris-aksi flex flex-wrap items-center justify-end gap-1">
                                                <a href="{{ route('admin.template.edit', $tpl) }}" class="btn-ghost text-[#1E3A5F]">Ubah</a>
                                                <form method="POST" action="{{ route('admin.template.toggle', $tpl) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-ghost text-[#52525B]">
                                                        {{ $tpl->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                                @if ($tpl->riwayat_surat_count === 0)
                                                    <form
                                                        method="POST"
                                                        action="{{ route('admin.template.destroy', $tpl) }}"
                                                        data-konfirmasi-judul="Hapus template ini?"
                                                        data-konfirmasi="{{ $tpl->nama_template }} tidak bisa dikembalikan. Pilih Nonaktifkan jika hanya ingin menyembunyikannya dari katalog."
                                                        data-konfirmasi-tombol="Hapus Template"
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

                    @if ($templates->hasPages())
                        <div class="px-5 py-3.5 border-t border-neutral-200">
                            {{ $templates->links() }}
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </div>
@endsection
