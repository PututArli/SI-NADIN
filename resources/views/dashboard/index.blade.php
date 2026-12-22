@extends('layouts.app')

@section('title', 'Beranda | SI-NADIN')
@section('section_label', $instansi->sub_instansi ?: $instansi->nama_instansi)
@section('page_title', 'Beranda Persuratan')

@section('header_actions')
    <a href="{{ route('surat.katalog') }}" class="btn-primary">
        Buat Surat Baru
    </a>
@endsection

@section('content')
    <div class="space-y-10">
        @if ($user->isAdmin() && $pendingCount > 0)
            <div class="bg-white border border-amber-300 rounded-xl px-6 py-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-[#111827]">
                        Ada {{ $pendingCount }} pengajuan surat menunggu persetujuan Tata Usaha.
                    </p>
                    <p class="text-xs text-[#52525B] mt-0.5">Surat baru dapat dicetak dan diunduh pegawai setelah Anda menyetujuinya.</p>
                </div>
                <a href="{{ route('arsip.index', ['status_surat' => 'menunggu_persetujuan']) }}" class="btn-primary">
                    Tinjau Persetujuan
                </a>
            </div>
        @endif

        <section>
            <div class="flex flex-wrap items-baseline justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-base font-bold text-[#111827]">Template Siap Pakai</h2>
                    <p class="text-sm text-[#52525B] mt-0.5">Pilih jenis surat untuk langsung mengisi formulir pada format kertas {{ $instansi->ukuran_kertas }}.</p>
                </div>
                <a href="{{ route('surat.katalog') }}" class="text-sm font-semibold text-[#1E3A5F] hover:underline">
                    Semua template ({{ $totalTemplateAktif }})
                </a>
            </div>

            @if ($templateAktif->isEmpty())
                <div class="bg-white border border-neutral-200 rounded-xl p-8 text-center">
                    <p class="text-sm font-semibold text-[#111827]">Belum ada template surat aktif.</p>
                    <p class="text-sm text-[#52525B] mt-1">
                        @if ($user->isAdmin())
                            Tambahkan template baru agar pegawai dapat mulai membuat surat.
                        @else
                            Hubungi bagian Tata Usaha untuk mengaktifkan template surat.
                        @endif
                    </p>
                    @if ($user->isAdmin())
                        <a href="{{ route('admin.template.create') }}" class="btn-primary mt-4">Tambah Template</a>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($templateAktif->take(4) as $tpl)
                        <a
                            href="{{ route('surat.create', $tpl) }}"
                            class="group bg-white border border-neutral-200 rounded-xl p-5 hover:border-[#1E3A5F] transition-colors flex flex-col justify-between gap-4"
                        >
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-mono font-semibold text-[#1E3A5F]">{{ $tpl->kode_surat }}</span>
                                    <span class="text-[#52525B]">{{ $tpl->kategori }}</span>
                                </div>
                                <h3 class="mt-2.5 text-[15px] font-bold text-[#111827] leading-snug group-hover:text-[#1E3A5F]">
                                    {{ $tpl->nama_template }}
                                </h3>
                                <p class="mt-1.5 text-xs text-[#52525B] leading-relaxed line-clamp-2">
                                    {{ $tpl->deskripsi ?: 'Template surat resmi siap isi dan cetak.' }}
                                </p>
                            </div>
                            <span class="text-xs font-semibold text-[#1E3A5F]">Buat surat</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
            <div class="px-6 py-5 border-b border-neutral-200 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-[#111827]">
                        {{ $user->isAdmin() ? 'Arsip Surat Terbaru' : 'Riwayat Surat Anda' }}
                    </h2>
                    <p class="text-xs text-[#52525B] mt-0.5">
                        Total tercatat: <strong class="text-[#111827]">{{ $totalSurat }}</strong> surat ({{ $suratBulanIni }} bulan ini)
                        @if ($user->isAdmin())
                            &middot; <strong class="text-[#111827]">{{ $totalPegawaiAktif }}</strong> pegawai aktif
                        @endif
                    </p>
                </div>
                <a href="{{ route('arsip.index') }}" class="text-sm font-semibold text-[#1E3A5F] hover:underline">
                    Lihat seluruh arsip
                </a>
            </div>

            @if ($riwayatTerbaru->isEmpty())
                <div class="px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-[#111827]">Belum ada surat yang diarsipkan.</p>
                    <p class="text-sm text-[#52525B] mt-1">Pilih salah satu template di atas untuk membuat surat pertama.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-neutral-200 text-xs font-semibold text-[#52525B] bg-neutral-50/70">
                                <th class="px-6 py-3">Nomor Surat</th>
                                <th class="px-6 py-3">Jenis &amp; Keterangan</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200">
                            @foreach ($riwayatTerbaru as $item)
                                <tr class="hover:bg-neutral-50/70">
                                    <td class="px-6 py-3.5 whitespace-nowrap">
                                        <a href="{{ route('arsip.show', $item) }}" class="font-mono font-semibold text-[#1E3A5F] hover:underline">
                                            {{ $item->nomor_surat }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-3.5 text-[#111827]">
                                        {{ $item->judul_ringkas ?: $item->template->nama_template }}
                                    </td>
                                    <td class="px-6 py-3.5 whitespace-nowrap text-xs font-semibold">
                                        @if ($item->isApproved())
                                            <span class="text-[#15803D]">Disetujui</span>
                                        @elseif ($item->isPending())
                                            <span class="text-amber-800">Menunggu ACC</span>
                                        @else
                                            <span class="text-[#B91C1C]">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 whitespace-nowrap text-[#52525B]">
                                        {{ $item->tanggal_surat->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-1">
                                        @if ($item->isApproved())
                                            <a href="{{ route('arsip.print', $item) }}" target="_blank" rel="noopener" class="btn-ghost text-[#1E3A5F]">Cetak</a>
                                            <a href="{{ route('arsip.pdf', $item) }}" class="btn-ghost">PDF</a>
                                            <a href="{{ route('arsip.docx', $item) }}" class="btn-ghost">DOCX</a>
                                        @elseif ($item->isPending() && $user->isAdmin())
                                            <a href="{{ route('arsip.show', $item) }}" class="btn-ghost text-[#1E3A5F]">Tinjau &amp; ACC</a>
                                        @else
                                            <a href="{{ route('arsip.show', $item) }}" class="btn-ghost text-[#52525B]">Lihat</a>
                                        @endif
                                        <a href="{{ route('surat.create', ['template' => $item->template_id, 'duplikat' => $item->id]) }}" class="btn-ghost text-[#52525B]">Buat Serupa</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="bg-white border border-neutral-200 rounded-xl px-6 py-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="min-w-0">
                <p class="text-xs font-semibold text-[#1E3A5F]">Dasar Hukum &amp; Standar Tata Naskah Dinas</p>
                <p class="text-sm text-[#111827] font-semibold mt-0.5">
                    <x-tautan-regulasi kunci="permenkum-3-2025" />, <x-tautan-regulasi kunci="permenkum-16-2026" />, <x-tautan-regulasi kunci="permenkumham-5-2022" />, <x-tautan-regulasi kunci="perpres-155-2024" />, dan <x-tautan-regulasi kunci="uu-43-2009" />
                </p>
                <p class="text-xs text-[#52525B] mt-1">
                    Kop surat, ruang tepi, dan pola nomor {{ $instansi->kode_wilayah ?: 'W.9' }} mengacu pada peraturan di atas.
                </p>
            </div>
            <a href="{{ route('pedoman.index') }}" class="btn-secondary shrink-0">
                Lihat Dasar Hukum
            </a>
        </section>
    </div>
@endsection
