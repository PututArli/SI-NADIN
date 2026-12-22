@extends('layouts.app')

@section('title', 'Data Pegawai | SI-NADIN')
@section('section_label', 'Tata Usaha')
@section('page_title', 'Master Data Pegawai')

@section('header_actions')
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
            class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end"
        >
            <div class="md:col-span-6 min-w-0">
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
            <div class="md:col-span-5 min-w-0">
                <label for="unit_kerja" class="field-label">Unit Kerja</label>
                <select id="unit_kerja" name="unit_kerja" @change="fetchResults()" class="field-select">
                    <option value="">Semua Unit Kerja</option>
                    @foreach ($unitKerjaList as $unit)
                        <option value="{{ $unit }}" @selected($unitKerja === $unit)>{{ $unit }}</option>
                    @endforeach
                </select>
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

        <div x-show="loading" x-cloak role="status" class="text-xs font-medium text-[#1E3A5F]">Memuat data pegawai...</div>
        <div x-show="error" x-cloak x-text="error" role="alert" class="text-xs font-medium text-[#B91C1C]"></div>

        <div x-ref="resultsContainer" data-filter-results>
            <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
                @if ($pegawaiList->isEmpty())
                    <div class="p-12 text-center">
                        <p class="text-sm font-semibold text-[#111827]">Data pegawai tidak ditemukan.</p>
                        <p class="text-sm text-[#52525B] mt-1">
                            @if ($search !== '' || $unitKerja !== '')
                                Ubah kata kunci pencarian atau pilih semua unit kerja.
                            @else
                                Tambahkan data pegawai pertama agar fitur isi otomatis surat dapat digunakan.
                            @endif
                        </p>
                        <a href="{{ route('admin.pegawai.create') }}" class="btn-primary mt-4">Tambah Pegawai Baru</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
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
                                            <div class="text-xs text-[#52525B] font-mono">NIP. {{ $pegawai->nip }}</div>
                                        </td>
                                        <td class="px-5 py-3.5 text-[#111827]">{{ $pegawai->pangkat_golongan }}</td>
                                        <td class="px-5 py-3.5">
                                            <div class="text-[#111827]">{{ $pegawai->jabatan }}</div>
                                            <div class="text-xs text-[#52525B]">{{ $pegawai->unit_kerja }}</div>
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap text-xs font-semibold">
                                            @if ($pegawai->status_aktif)
                                                <span class="text-[#15803D]">Aktif</span>
                                            @else
                                                <span class="text-[#52525B]">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1">
                                                <a href="{{ route('admin.pegawai.edit', $pegawai) }}" class="btn-ghost text-[#1E3A5F]">Ubah</a>
                                                <form method="POST" action="{{ route('admin.pegawai.destroy', $pegawai) }}" onsubmit="return confirm('Hapus data pegawai ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-ghost text-[#B91C1C]">Hapus</button>
                                                </form>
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
