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
            class="flex flex-col md:flex-row md:items-end gap-3"
        >
            <div class="md:flex-1 min-w-0">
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
            <div class="md:w-64 min-w-0">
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

        <x-status-saringan memuat="Memuat template..." />

        <div x-ref="resultsContainer" data-filter-results>
            @if ($templates->isEmpty())
                <section class="bg-white border border-neutral-200 rounded-xl px-6 py-12 text-center">
                    <p class="text-base font-semibold text-[#111827]">{{ $search !== '' || $kategori !== '' ? 'Tidak ada template yang cocok.' : 'Belum ada template aktif.' }}</p>
                    <p class="text-sm text-[#52525B] mt-1">
                        @if ($search !== '' || $kategori !== '')
                            Ubah kata kunci atau pilih semua kategori.
                        @else
                            Hubungi Bagian Tata Usaha untuk mengaktifkan template surat.
                        @endif
                    </p>
                    @if ($search !== '' || $kategori !== '')
                        <a href="{{ route('surat.katalog') }}" class="btn-secondary mt-4">Tampilkan Semua</a>
                    @endif
                </section>
            @else
                <p class="text-xs text-[#52525B] mb-3"><strong class="font-semibold text-[#111827]">{{ $templates->count() }}</strong> jenis surat. Bentuknya mengikuti <x-tautan-regulasi kunci="permenkum-3-2025" /> dan kodenya <x-tautan-regulasi kunci="permenkumham-5-2022" />.</p>
                <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($templates as $tpl)
                        <article class="bg-white border border-neutral-200 rounded-xl p-6 flex flex-col justify-between gap-5 hover:border-[#1E3A5F] transition-colors">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-mono font-semibold text-[#1E3A5F]">{{ $tpl->kode_surat }}</span>
                                    <span class="text-[#52525B]">{{ $tpl->kategori }}</span>
                                </div>

                                <h2 class="mt-2.5 text-base font-bold text-[#111827] leading-snug">{{ $tpl->nama_template }}</h2>
                                @if ($tpl->deskripsi)
                                    <p class="mt-2 text-sm text-[#52525B] leading-relaxed">{{ $tpl->deskripsi }}</p>
                                @endif
                            </div>

                            <div class="pt-4 border-t border-neutral-200 flex items-center justify-between gap-3">
                                <span class="text-xs text-[#52525B]">{{ count($tpl->skema_form_json ?? []) }} kolom isian</span>
                                <a href="{{ route('surat.create', $tpl) }}" aria-label="Buat surat: {{ $tpl->nama_template }}" class="tautan-aksi">
                                    Buat surat
                                </a>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif
        </div>
    </div>
@endsection
