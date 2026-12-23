@extends('layouts.app')

@section('title', 'Pedoman & Dasar Hukum | SI-NADIN')
@section('section_label', 'Tata Naskah Dinas')
@section('page_title', 'Pedoman & Dasar Hukum')

@section('header_actions')
    <a href="{{ route('surat.katalog') }}" class="btn-primary">
        Buka Katalog Surat ({{ $totalTemplateAktif }})
    </a>
@endsection

@section('content')
    <div class="space-y-8">
        <p class="max-w-3xl text-sm text-[#52525B] leading-relaxed">
            Kop surat, pola nomor, ruang tepi, dan susunan template di SI-NADIN mengikuti peraturan di halaman ini.
        </p>

        <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
            <div class="px-5 sm:px-6 py-5 border-b border-neutral-200">
                <h2 class="text-base font-bold text-[#111827]">Dasar Hukum</h2>
                <p class="text-xs text-[#52525B] mt-0.5">Status berlaku diperiksa di JDIH BPK dan JDIH Kementerian PANRB pada {{ config('regulasi.diperiksa') }}.</p>
            </div>
            <div class="tabel-wadah">
                <table class="tabel-tumpuk w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-neutral-200 bg-neutral-50/70 text-xs font-semibold text-[#52525B]">
                            <th class="px-6 py-3 w-64">Peraturan</th>
                            <th class="px-6 py-3">Isi dan Pemakaiannya di SI-NADIN</th>
                            <th class="px-6 py-3 w-56">Naskah Resmi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @foreach ($dasarHukum as $reg)
                            @php($peraturan = config('regulasi.daftar')[$reg['kunci']])
                            <tr class="align-top hover:bg-neutral-50/70">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#111827]">{{ $peraturan['nomor'] }}</div>
                                    <div class="text-xs text-[#52525B]">{{ $reg['tingkat'] }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#111827]">Tentang {{ $peraturan['tentang'] }}</p>
                                    <p class="text-xs text-[#52525B] mt-1 leading-relaxed">{{ $reg['relevansi'] }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <x-tautan-regulasi :kunci="$reg['kunci']" class="tautan-aksi">Buka di {{ $peraturan['sumber'] }}</x-tautan-regulasi>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
            <div class="px-5 sm:px-6 py-5 border-b border-neutral-200">
                <h2 class="text-base font-bold text-[#111827]">Ketentuan Teknis</h2>
                <p class="text-xs text-[#52525B] mt-0.5">Berlaku untuk pratinjau, cetakan, PDF, dan DOCX.</p>
            </div>
            <dl class="divide-y divide-neutral-200">
                @foreach ($standarTeknis as $item)
                    <div class="px-5 sm:px-6 py-4 grid grid-cols-1 md:grid-cols-12 gap-2 md:gap-6">
                        <dt class="md:col-span-4 text-sm font-semibold text-[#111827]">{{ $item['aspek'] }}</dt>
                        <dd class="md:col-span-8 text-sm text-[#52525B] leading-relaxed">
                            {{ $item['ketentuan'] }}
                            <p class="mt-1 text-xs text-[#52525B]">
                                Sumber:
                                @foreach ($item['sumber'] as [$kunci, $letak])
                                    <x-tautan-regulasi :kunci="$kunci" class="inline-block py-2" />, {{ $letak }}{{ $loop->last ? '.' : ';' }}
                                @endforeach
                            </p>
                        </dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
            <div class="px-5 sm:px-6 py-5 border-b border-neutral-200">
                <h2 class="text-base font-bold text-[#111827]">Kode Klasifikasi Arsip</h2>
                <p class="text-xs text-[#52525B] mt-1 leading-relaxed max-w-3xl">
                    Sumber kode: <x-tautan-regulasi kunci="permenkumham-5-2022" class="inline-block py-2" />, Lampiran I sampai III.
                    Kode di template dipilih menurut jenis naskahnya. Jika isi surat menyangkut urusan lain, Admin TU bisa menggantinya di menu Template Surat.
                </p>
            </div>
            <div class="tabel-wadah">
                <table class="tabel-tumpuk w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-neutral-200 bg-neutral-50/70 text-xs font-semibold text-[#52525B]">
                            <th class="px-6 py-3 w-40">Kode</th>
                            <th class="px-6 py-3">Cakupan</th>
                            <th class="px-6 py-3 w-40 text-right">Template</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @foreach ($klasifikasiArsip as $item)
                            <tr class="align-top hover:bg-neutral-50/70">
                                <td class="px-6 py-3.5">
                                    <div class="font-mono font-bold text-[#111827]">{{ $item['kode'] }}</div>
                                    <div class="text-xs text-[#52525B]">{{ $item['kelompok'] }}</div>
                                </td>
                                <td class="px-6 py-3.5 text-sm text-[#111827] leading-relaxed">
                                    <span class="font-semibold">{{ $item['nama'] }}.</span> {{ $item['uraian'] }}
                                    <ul class="mt-1.5 space-y-0.5 text-xs text-[#52525B]">
                                        @foreach ($item['rincian'] as $kode => $namaRincian)
                                            <li data-kode="{{ $kode }}"><span class="font-mono font-semibold">{{ $kode }}</span> {{ $namaRincian }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-6 py-3.5 md:text-right">
                                    <a href="{{ route('surat.katalog', ['search' => $item['kode'] . '.']) }}" class="tautan-aksi">
                                        Lihat {{ $prefixCounts[$item['kode']] ?? 0 }} template<span class="sr-only"> berkode {{ $item['kode'] }}</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
