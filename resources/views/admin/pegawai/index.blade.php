@extends('layouts.app')

@section('title', 'Data Pegawai | SI-NADIN')
@section('section_label', 'Tata Usaha')
@section('page_title', 'Data Pegawai')

@section('header_actions')
    <a href="{{ route('admin.pegawai.impor') }}" class="btn-secondary">
        Impor dari CSV
    </a>
    <a href="{{ route('admin.pegawai.create') }}" class="btn-primary">
        Tambah Pegawai
    </a>
@endsection

@section('content')
    <div x-data="liveFilter()" class="space-y-6">
        <form
            x-ref="filterForm"
            method="GET"
            action="{{ route('admin.pegawai.index') }}"
            @submit.prevent="fetchResults()"
            class="flex flex-col md:flex-row md:items-end gap-3"
        >
            <div class="md:flex-1 min-w-0">
                <label for="search" class="field-label">Cari Nama, NIP, atau Jabatan</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    value="{{ $search }}"
                    @input="scheduleFetch(280)"
                    placeholder="Ketik nama pegawai atau NIP"
                    class="field-input"
                >
            </div>
            <div class="md:flex-1 min-w-0">
                <label for="unit_kerja" class="field-label">Unit Kerja</label>
                <select id="unit_kerja" name="unit_kerja" @change="fetchResults()" class="field-select">
                    <option value="">Semua Unit Kerja</option>
                    @foreach ($unitKerjaList as $unit)
                        <option value="{{ $unit }}" @selected($unitKerja === $unit)>{{ $unit }}</option>
                    @endforeach
                </select>
            </div>
            <x-reset-saringan />
        </form>

        <x-status-saringan memuat="Memuat data pegawai..." />

        <div x-ref="resultsContainer" data-filter-results>
            <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
                @if ($pegawaiList->isEmpty())
                    <div class="px-6 py-12 text-center">
                        @if ($search !== '' || $unitKerja !== '')
                            <p class="text-sm font-semibold text-[#111827]">Tidak ada pegawai yang cocok.</p>
                            <p class="text-sm text-[#52525B] mt-1">Ubah kata kunci atau pilih semua unit kerja.</p>
                            <a href="{{ route('admin.pegawai.index') }}" class="btn-secondary mt-4">Tampilkan Semua Pegawai</a>
                        @else
                            <p class="text-sm font-semibold text-[#111827]">Belum ada data pegawai.</p>
                            <p class="text-sm text-[#52525B] mt-1">Data pegawai dipakai untuk mengisi nama, NIP, dan jabatan di surat.</p>
                            <a href="{{ route('admin.pegawai.create') }}" class="btn-primary mt-4">Tambah Pegawai</a>
                        @endif
                    </div>
                @else
                    <div class="tabel-wadah">
                        <table class="tabel-tumpuk w-full text-sm text-left border-collapse">
                            <thead class="bg-neutral-50/80 border-b border-neutral-200 text-xs font-semibold text-[#52525B]">
                                <tr>
                                    <th class="px-5 py-3">Nama &amp; NIP</th>
                                    <th class="px-5 py-3">Pangkat / Golongan</th>
                                    <th class="px-5 py-3">Jabatan &amp; Unit Kerja</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200">
                                @foreach ($pegawaiList as $pegawai)
                                    <tr class="hover:bg-neutral-50/70">
                                        <td class="px-5 py-3.5">
                                            <div class="font-semibold text-[#111827]">{{ $pegawai->nama }}</div>
                                            <div class="text-xs text-[#52525B] font-mono">NIP {{ $pegawai->nip }}</div>
                                        </td>
                                        <td data-label="Pangkat" class="px-5 py-3.5 text-[#111827]">{{ $pegawai->pangkat_golongan }}</td>
                                        <td data-label="Jabatan" class="px-5 py-3.5">
                                            <div>
                                                <div class="text-[#111827]">{{ $pegawai->jabatan }}</div>
                                                <div class="text-xs text-[#52525B]">{{ $pegawai->unit_kerja }}</div>
                                            </div>
                                        </td>
                                        <td data-label="Status" class="px-5 py-3.5 whitespace-nowrap text-xs font-semibold">
                                            @if ($pegawai->status_aktif)
                                                <span class="text-[#15803D]">Aktif</span>
                                            @else
                                                <span class="text-[#52525B]">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <div class="baris-aksi flex items-center justify-end gap-1">
                                                <a href="{{ route('admin.pegawai.edit', $pegawai) }}" class="btn-ghost text-[#1E3A5F]">Ubah</a>
                                                {{-- Data yang terhubung dengan akun masuk hanya bisa dinonaktifkan. --}}
                                                @unless ($pegawai->user_exists)
                                                    <form
                                                        method="POST"
                                                        action="{{ route('admin.pegawai.destroy', $pegawai) }}"
                                                        data-konfirmasi-judul="Hapus data pegawai ini?"
                                                        data-konfirmasi="Data {{ $pegawai->nama }} tidak bisa dikembalikan. Surat yang sudah dibuat tidak berubah."
                                                        data-konfirmasi-tombol="Hapus Pegawai"
                                                        data-konfirmasi-bahaya
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-ghost text-[#B91C1C]">Hapus</button>
                                                    </form>
                                                @endunless
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($pegawaiList->hasPages())
                        <div class="px-5 py-3.5 border-t border-neutral-200">
                            {{ $pegawaiList->links() }}
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </div>
@endsection
