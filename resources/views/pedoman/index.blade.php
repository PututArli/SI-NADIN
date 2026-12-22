@extends('layouts.app')

@section('title', 'Pedoman & Dasar Hukum | SI-NADIN')
@section('section_label', 'Regulasi & Kepatuhan Tata Naskah Dinas')
@section('page_title', 'Pedoman & Dasar Hukum')

@section('header_actions')
    <a href="{{ route('surat.katalog') }}" class="btn-primary">
        Buka Katalog Surat ({{ $totalTemplateAktif }})
    </a>
@endsection

@section('content')
    <div class="space-y-8">
        <section class="bg-white border border-neutral-200 rounded-xl p-6 sm:p-7">
            <div class="max-w-3xl">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#1E3A5F]">Landasan Penyelenggaraan</p>
                <h2 class="text-lg font-bold text-[#111827] mt-1">
                    Standarisasi Naskah Dinas {{ $instansi->sub_instansi ?: 'Kantor Wilayah Lampung' }}
                </h2>
                <p class="text-sm text-[#52525B] mt-2 leading-relaxed">
                    SI-NADIN disusun sebagai perangkat kerja penyusunan dan pengarsipan naskah dinas di lingkungan {{ $instansi->sub_instansi ?: 'Kantor Wilayah Lampung' }}, {{ $instansi->nama_instansi }}. Seluruh struktur kop surat, pola penomoran, ruang tepi, dan format template mengacu pada peraturan perundang-undangan yang berlaku secara hierarkis di bawah ini.
                </p>
            </div>
        </section>

        <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
            <div class="px-6 py-5 border-b border-neutral-200">
                <h2 class="text-base font-bold text-[#111827]">1. Dasar Hukum</h2>
                <p class="text-xs text-[#52525B] mt-0.5">Status berlaku diperiksa di JDIH BPK dan JDIH Kementerian PANRB pada {{ config('regulasi.diperiksa') }}.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-neutral-200 bg-neutral-50/70 text-xs font-semibold text-[#52525B]">
                            <th class="hidden sm:table-cell px-6 py-3 w-12">No</th>
                            <th class="hidden md:table-cell px-6 py-3 w-40">Tingkatan</th>
                            <th class="px-6 py-3 w-32 sm:w-72">Peraturan</th>
                            <th class="px-6 py-3">Tentang &amp; Penerapan di SI-NADIN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @foreach ($dasarHukum as $idx => $reg)
                            <tr class="align-top hover:bg-neutral-50/70">
                                <td class="hidden sm:table-cell px-6 py-4 font-mono text-xs text-[#52525B]">{{ $idx + 1 }}</td>
                                <td class="hidden md:table-cell px-6 py-4 whitespace-nowrap text-xs font-semibold text-[#1E3A5F]">{{ $reg['tingkat'] }}</td>
                                <td class="px-6 py-4 font-semibold text-[#111827]">{{ config('regulasi.daftar')[$reg['kunci']]['nomor'] }}</td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#111827]">Tentang {{ config('regulasi.daftar')[$reg['kunci']]['tentang'] }}</p>
                                    <p class="text-xs text-[#52525B] mt-1 leading-relaxed">{{ $reg['relevansi'] }}</p>
                                    <x-tautan-regulasi :kunci="$reg['kunci']" class="inline-block py-1.5 text-xs">Naskah resmi di {{ config('regulasi.daftar')[$reg['kunci']]['sumber'] }}</x-tautan-regulasi>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
            <div class="px-6 py-5 border-b border-neutral-200">
                <h2 class="text-base font-bold text-[#111827]">2. Ketentuan Teknis Tata Naskah Dinas</h2>
                <p class="text-xs text-[#52525B] mt-0.5">Ketentuan yang menjadi acuan format pratinjau, cetakan web, PDF, dan DOCX.</p>
            </div>
            <dl class="divide-y divide-neutral-200">
                @foreach ($standarTeknis as $item)
                    <div class="px-6 py-4 grid grid-cols-1 md:grid-cols-12 gap-2 md:gap-6">
                        <dt class="md:col-span-4 text-sm font-semibold text-[#111827]">{{ $item['aspek'] }}</dt>
                        <dd class="md:col-span-8 text-sm text-[#52525B] leading-relaxed">
                            {{ $item['ketentuan'] }}
                            <p class="mt-1.5 text-xs text-[#52525B]">
                                Sumber:
                                @foreach ($item['sumber'] as [$kunci, $letak])
                                    <x-tautan-regulasi :kunci="$kunci" class="inline-block py-1" />, {{ $letak }}{{ $loop->last ? '.' : ';' }}
                                @endforeach
                            </p>
                        </dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
            <div class="px-6 py-5 border-b border-neutral-200">
                <h2 class="text-base font-bold text-[#111827]">3. Kode Klasifikasi Arsip pada Katalog SI-NADIN</h2>
                <p class="text-xs text-[#52525B] mt-0.5">Klik kode klasifikasi untuk langsung menyaring template surat terkait di katalog.</p>
                <p class="text-xs text-[#52525B] mt-2 leading-relaxed max-w-3xl">
                    Sumber kode resmi: <x-tautan-regulasi kunci="permenkumham-5-2022" class="inline-block py-1" />, Lampiran I sampai III.
                    Kode pada template adalah pilihan awal menurut jenis naskah. Jika isi surat menyangkut urusan lain, Admin TU dapat menggantinya di menu Template.
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-neutral-200 bg-neutral-50/70 text-xs font-semibold text-[#52525B]">
                            <th class="px-6 py-3 w-24">Kode</th>
                            <th class="px-6 py-3 w-32">Kelompok</th>
                            <th class="px-6 py-3">Cakupan Naskah Dinas</th>
                            <th class="px-6 py-3 w-32 text-right">Template</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @foreach ($klasifikasiArsip as $item)
                            @php
                                $count = $prefixCounts[$item['kode']] ?? 0;
                            @endphp
                            <tr class="align-top hover:bg-neutral-50/70">
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <a href="{{ route('surat.katalog', ['search' => $item['kode'] . '.']) }}" class="font-mono font-bold text-[#1E3A5F] hover:underline">
                                        {{ $item['kode'] }}
                                    </a>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap text-xs font-semibold text-[#52525B]">{{ $item['kelompok'] }}</td>
                                <td class="px-6 py-3.5 text-sm text-[#111827] leading-relaxed">
                                    <span class="font-semibold">{{ $item['nama'] }}.</span> {{ $item['uraian'] }}
                                    <ul class="mt-1.5 space-y-0.5 text-xs text-[#52525B]">
                                        @foreach ($item['rincian'] as $kode => $namaRincian)
                                            <li data-kode="{{ $kode }}"><span class="font-mono font-semibold">{{ $kode }}</span> {{ $namaRincian }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap text-right text-xs font-mono text-[#52525B]">
                                    <a href="{{ route('surat.katalog', ['search' => $item['kode'] . '.']) }}" class="font-semibold text-[#1E3A5F] hover:underline">
                                        {{ $count }} jenis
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
