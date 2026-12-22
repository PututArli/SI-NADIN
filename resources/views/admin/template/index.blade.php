@extends('layouts.app')

@section('title', 'Template Surat | SI-NADIN')
@section('section_label', 'Tata Usaha')
@section('page_title', 'Manajemen Template Surat')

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
            class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end"
        >
            <div class="md:col-span-6 min-w-0">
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
            <div class="md:col-span-5 min-w-0">
                <label for="kategori" class="field-label">Kategori</label>
                <select id="kategori" name="kategori" @change="fetchResults()" class="field-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($kategori === $cat)>{{ $cat }}</option>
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

        <div x-show="loading" x-cloak role="status" class="text-xs font-medium text-[#1E3A5F]">Memuat daftar template...</div>
        <div x-show="error" x-cloak x-text="error" role="alert" class="text-xs font-medium text-[#B91C1C]"></div>

        <div x-ref="resultsContainer" data-filter-results>
            <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
                @if ($templates->isEmpty())
                    <div class="p-12 text-center">
                        <p class="text-sm font-semibold text-[#111827]">Belum ada template surat yang cocok.</p>
                        <p class="text-sm text-[#52525B] mt-1">Buat template baru atau ubah kata kunci pencarian.</p>
                        <a href="{{ route('admin.template.create') }}" class="btn-primary mt-4">Buat Template Baru</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead class="bg-neutral-50/80 border-b border-neutral-200 text-xs font-semibold text-[#52525B]">
                                <tr>
                                    <th class="px-5 py-3">Kode &amp; Nama Template</th>
                                    <th class="px-5 py-3">Kategori</th>
                                    <th class="px-5 py-3">Kolom</th>
                                    <th class="px-5 py-3">Dipakai</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200">
                                @foreach ($templates as $tpl)
                                    <tr class="hover:bg-neutral-50/70">
                                        <td class="px-5 py-3.5">
                                            <div class="flex items-center gap-2">
                                                <span class="font-mono text-xs font-semibold text-[#1E3A5F]">{{ $tpl->kode_surat }}</span>
                                                <span class="font-semibold text-[#111827]">{{ $tpl->nama_template }}</span>
                                            </div>
                                            @if ($tpl->deskripsi)
                                                <p class="text-xs text-[#52525B] mt-0.5 line-clamp-1">{{ $tpl->deskripsi }}</p>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-[#111827]">{{ $tpl->kategori }}</td>
                                        <td class="px-5 py-3.5 text-[#52525B]">{{ count($tpl->skema_form_json ?? []) }}</td>
                                        <td class="px-5 py-3.5 text-[#52525B]">{{ $tpl->riwayat_surat_count }} surat</td>
                                        <td class="px-5 py-3.5 whitespace-nowrap text-xs font-semibold">
                                            @if ($tpl->status_aktif)
                                                <span class="text-[#15803D]">Aktif</span>
                                            @else
                                                <span class="text-[#52525B]">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1">
                                                <a href="{{ route('admin.template.edit', $tpl) }}" class="btn-ghost text-[#1E3A5F]">Ubah</a>
                                                <form method="POST" action="{{ route('admin.template.toggle', $tpl) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-ghost text-[#52525B]">
                                                        {{ $tpl->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                                @if ($tpl->riwayat_surat_count === 0)
                                                    <form method="POST" action="{{ route('admin.template.destroy', $tpl) }}" onsubmit="return confirm('Hapus template surat ini secara permanen?');">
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
