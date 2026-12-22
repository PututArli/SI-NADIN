@extends('layouts.app')

@section('title', 'Katalog Template Surat | SI-NADIN')
@section('section_label', 'Persuratan')
@section('page_title', 'Katalog Template Surat')

@section('content')
    <div x-data="liveFilter()" class="space-y-6">
        <form
            x-ref="filterForm"
            method="GET"
            action="{{ route('surat.katalog') }}"
            @submit.prevent="fetchResults()"
            class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end"
        >
            <div class="md:col-span-7 min-w-0">
                <label for="search" class="field-label">Cari Jenis Surat</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    value="{{ $search }}"
                    @input="scheduleFetch(250)"
                    placeholder="Ketik nama surat, kode, atau keperluan"
                    class="field-input"
                >
            </div>
            <div class="md:col-span-4 min-w-0">
                <label for="kategori" class="field-label">Kategori</label>
                <select id="kategori" name="kategori" @change="fetchResults()" class="field-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($kategori === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-1 flex items-center justify-end">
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

        <div x-show="loading" x-cloak role="status" class="text-xs font-medium text-[#1E3A5F]">Memuat template...</div>
        <div x-show="error" x-cloak x-text="error" role="alert" class="text-xs font-medium text-[#B91C1C]"></div>

        <div x-ref="resultsContainer" data-filter-results>
            @if ($templates->isEmpty())
                <section class="bg-white border border-neutral-200 rounded-xl p-12 text-center">
                    <p class="text-base font-semibold text-[#111827]">Template surat tidak ditemukan.</p>
                    <p class="text-sm text-[#52525B] mt-1">
                        @if ($search !== '' || $kategori !== '')
                            Ubah kata kunci pencarian atau pilih semua kategori.
                        @else
                            Belum ada template aktif yang diterbitkan oleh bagian Tata Usaha.
                        @endif
                    </p>
                    @if ($search !== '' || $kategori !== '')
                        <a href="{{ route('surat.katalog') }}" class="btn-secondary mt-4">Tampilkan Semua</a>
                    @endif
                </section>
            @else
                <p class="text-xs text-[#52525B] mb-3">Menampilkan <strong class="font-semibold text-[#111827]">{{ $templates->count() }}</strong> jenis naskah dinas siap pakai. Format mengacu pada <x-tautan-regulasi kunci="permenkum-3-2025" /> dan kode klasifikasi pada <x-tautan-regulasi kunci="permenkumham-5-2022" />.</p>
                <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($templates as $tpl)
                        <article class="bg-white border border-neutral-200 rounded-xl p-6 flex flex-col justify-between gap-5 hover:border-[#1E3A5F] transition-colors">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-mono font-semibold text-[#1E3A5F]">{{ $tpl->kode_surat }}</span>
                                    <span class="text-[#52525B]">{{ $tpl->kategori }}</span>
                                </div>

                                <h2 class="mt-2.5 text-base font-bold text-[#111827] leading-snug">{{ $tpl->nama_template }}</h2>
                                <p class="mt-2 text-sm text-[#52525B] leading-relaxed">
                                    {{ $tpl->deskripsi ?: 'Template surat resmi instansi siap isi dan cetak.' }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-neutral-200 flex items-center justify-between gap-3">
                                <span class="text-xs text-[#52525B]">{{ count($tpl->skema_form_json ?? []) }} kolom isian</span>
                                <a href="{{ route('surat.create', $tpl) }}" class="text-sm font-semibold text-[#1E3A5F] hover:underline">
                                    Gunakan template
                                </a>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif
        </div>
    </div>
@endsection
