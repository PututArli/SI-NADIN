@extends('layouts.app')

@section('title', 'Log Aktivitas | SI-NADIN')
@section('section_label', 'Kelola')
@section('page_title', 'Log Aktivitas')

@section('content')
    <div x-data="liveFilter()" class="space-y-6">
        <form
            x-ref="filterForm"
            method="GET"
            action="{{ route('admin.log.index') }}"
            @submit.prevent="fetchResults()"
            class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-[1.4fr_1fr_1.4fr_auto] gap-3 items-end"
        >
            <div class="min-w-0">
                <label for="search" class="field-label">Cari Nama, Nomor Surat, atau IP</label>
                <input id="search" name="search" type="search" value="{{ $filters['search'] }}" @input="scheduleFetch(280)" class="field-input">
            </div>
            <div class="min-w-0">
                <label for="kelompok" class="field-label">Jenis Kegiatan</label>
                <select id="kelompok" name="kelompok" @change="fetchResults()" class="field-select">
                    <option value="">Semua Kegiatan</option>
                    @foreach (\App\Models\LogAktivitas::KELOMPOK as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($filters['kelompok'] === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2 min-w-0 sm:max-xl:col-span-2">
                <div class="min-w-0">
                    <label for="tanggal_dari" class="field-label">Dari Tanggal</label>
                    <input id="tanggal_dari" name="tanggal_dari" type="date" value="{{ $filters['tanggal_dari'] }}" @change="fetchResults()" class="field-input">
                </div>
                <div class="min-w-0">
                    <label for="tanggal_sampai" class="field-label">Sampai Tanggal</label>
                    <input id="tanggal_sampai" name="tanggal_sampai" type="date" value="{{ $filters['tanggal_sampai'] }}" @change="fetchResults()" class="field-input">
                </div>
            </div>
            <x-reset-saringan class="sm:max-xl:col-span-2 sm:max-xl:justify-self-start" />
        </form>

        <x-status-saringan memuat="Memuat log aktivitas..." />

        <div x-ref="resultsContainer" data-filter-results>
            <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
                @if ($daftar->isEmpty())
                    <div class="px-6 py-12 text-center">
                        @if (array_filter($filters) !== [])
                            <p class="text-base font-semibold text-[#111827]">Tidak ada kegiatan yang cocok.</p>
                            <p class="text-sm text-[#52525B] mt-1">Ubah kata kunci, jenis kegiatan, atau rentang tanggalnya.</p>
                            <a href="{{ route('admin.log.index') }}" class="btn-secondary mt-4">Tampilkan Semua Kegiatan</a>
                        @else
                            <p class="text-base font-semibold text-[#111827]">Belum ada kegiatan tercatat.</p>
                            <p class="text-sm text-[#52525B] mt-1">Masuk, surat terbit, dan perubahan data dicatat mulai sekarang.</p>
                        @endif
                    </div>
                @else
                    <div class="tabel-wadah">
                        <table class="tabel-tumpuk w-full text-sm text-left border-collapse">
                            <thead class="bg-neutral-50/80 border-b border-neutral-200 text-xs font-semibold text-[#52525B]">
                                <tr>
                                    <th class="px-5 py-3">Kegiatan</th>
                                    <th class="px-5 py-3">Pelaku</th>
                                    <th class="px-5 py-3">Waktu</th>
                                    <th class="px-5 py-3">Alamat IP</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200">
                                @foreach ($daftar as $catatan)
                                    <tr class="hover:bg-neutral-50/70">
                                        <td class="px-5 py-3.5 break-words">
                                            <div class="font-medium text-[#111827]">{{ $catatan->label() }}</div>
                                            @if ($catatan->keterangan)
                                                <div class="text-xs text-[#52525B]">{{ $catatan->keterangan }}</div>
                                            @endif
                                        </td>
                                        <td data-label="Pelaku" class="px-5 py-3.5 text-[#111827] break-words">{{ $catatan->nama_pelaku ?? 'Tidak dikenal' }}</td>
                                        <td data-label="Waktu" class="px-5 py-3.5 whitespace-nowrap text-[#52525B]">{{ $catatan->created_at->format('d/m/Y H:i:s') }}</td>
                                        <td data-label="Alamat IP" class="px-5 py-3.5 font-mono text-xs text-[#52525B]">{{ $catatan->ip }}</td>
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
