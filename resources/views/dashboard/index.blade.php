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
        <x-peringatan-penandatangan :instansi="$instansi" />

        @if ($user->isAdmin() && $pendingCount > 0)
            <div class="bg-white border border-amber-300 rounded-xl px-6 py-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-[#111827]">
                        {{ $pendingCount }} surat menunggu persetujuan Anda.
                    </p>
                    <p class="text-xs text-[#52525B] mt-0.5">Pegawai baru bisa mencetak dan mengunduhnya setelah disetujui.</p>
                </div>
                <a href="{{ route('arsip.index', ['status_surat' => 'menunggu_persetujuan']) }}" class="btn-primary">
                    Tinjau Pengajuan
                </a>
            </div>
        @endif

        @if ($perluDilanjutkan->isNotEmpty())
            <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
                <h2 class="px-6 py-4 border-b border-neutral-200 text-base font-bold text-[#111827]">Perlu Anda Lanjutkan</h2>
                <ul class="divide-y divide-neutral-200">
                    @foreach ($perluDilanjutkan as $item)
                        <li class="px-6 py-3 flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
                            <div class="min-w-0 text-sm">
                                <p class="font-medium text-[#111827] break-words">{{ $item->judul_ringkas ?: $item->template->nama_template }}</p>
                                <p class="text-xs"><span class="font-semibold"><x-status-surat :surat="$item" /></span> <span class="text-[#52525B]">&middot; diubah {{ $item->updated_at->format('d/m/Y H:i') }}</span></p>
                            </div>
                            <a href="{{ route('surat.edit', $item) }}" class="tautan-aksi">{{ $item->isDraft() ? 'Lanjutkan draf' : 'Perbaiki surat' }}</a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section>
            <div class="flex flex-wrap items-baseline justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-base font-bold text-[#111827]">Template Surat</h2>
                    <p class="text-sm text-[#52525B] mt-0.5">Pilih jenis surat, isi formulirnya, lalu periksa hasilnya di pratinjau.</p>
                </div>
                <a href="{{ route('surat.katalog') }}" class="tautan-aksi">
                    Lihat semua ({{ $totalTemplateAktif }})
                </a>
            </div>

            @if ($templateAktif->isEmpty())
                <div class="bg-white border border-neutral-200 rounded-xl p-8 text-center">
                    <p class="text-sm font-semibold text-[#111827]">Belum ada template surat aktif.</p>
                    <p class="text-sm text-[#52525B] mt-1">
                        @if ($user->isAdmin())
                            Tambahkan template supaya pegawai bisa membuat surat.
                        @else
                            Hubungi Bagian Tata Usaha untuk mengaktifkan template surat.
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
                                @if ($tpl->deskripsi)
                                    <p class="mt-1.5 text-xs text-[#52525B] leading-relaxed line-clamp-2">{{ $tpl->deskripsi }}</p>
                                @endif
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
                        <strong class="text-[#111827]">{{ $totalSurat }}</strong> surat, {{ $suratBulanIni }} bertanggal bulan ini
                        @if ($user->isAdmin())
                            &middot; <strong class="text-[#111827]">{{ $totalPegawaiAktif }}</strong> pegawai aktif
                        @endif
                    </p>
                </div>
                <a href="{{ route('arsip.index') }}" class="tautan-aksi">
                    Buka arsip
                </a>
            </div>

            @if ($riwayatTerbaru->isEmpty())
                <div class="px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-[#111827]">Belum ada surat.</p>
                    <p class="text-sm text-[#52525B] mt-1">Pilih salah satu template di atas untuk membuat surat pertama.</p>
                </div>
            @else
                <div class="tabel-wadah">
                    <table class="tabel-tumpuk w-full text-sm text-left border-collapse">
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
                                    <td class="px-6 py-3.5">
                                        <a href="{{ route('arsip.show', $item) }}" class="tautan-aksi font-mono break-words">
                                            {{ $item->nomor_surat }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-3.5 text-[#111827] break-words">
                                        {{ $item->judul_ringkas ?: $item->template->nama_template }}
                                    </td>
                                    <td data-label="Status" class="px-6 py-3.5 text-xs font-semibold">
                                        <x-status-surat :surat="$item" />
                                    </td>
                                    <td data-label="Tanggal" class="px-6 py-3.5 whitespace-nowrap text-[#52525B]">
                                        {{ $item->tanggal_surat->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <div class="baris-aksi flex flex-wrap items-center justify-end gap-1">
                                            @if ($item->isApproved())
                                                <a href="{{ route('arsip.print', $item) }}" target="_blank" rel="noopener" class="btn-ghost text-[#1E3A5F]">Cetak</a>
                                                <a href="{{ route('arsip.pdf', $item) }}" class="btn-ghost">PDF</a>
                                                <a href="{{ route('arsip.docx', $item) }}" class="btn-ghost">DOCX</a>
                                            @elseif ($item->isPending() && $user->isAdmin())
                                                <a href="{{ route('arsip.show', $item) }}" class="btn-ghost text-[#1E3A5F]">Tinjau</a>
                                            @else
                                                <a href="{{ route('arsip.show', $item) }}" class="btn-ghost text-[#52525B]">Lihat</a>
                                            @endif
                                            <a href="{{ route('surat.create', ['template' => $item->template_id, 'duplikat' => $item->id]) }}" class="btn-ghost text-[#52525B]">Buat Serupa</a>
                                        </div>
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
                <h2 class="text-base font-bold text-[#111827]">Dasar Hukum</h2>
                <p class="text-xs text-[#52525B] mt-1">
                    Kop surat, ruang tepi, dan pola nomor {{ $instansi->kode_wilayah ?: 'W.9' }} mengikuti peraturan ini.
                </p>
                <ul class="mt-1 flex flex-wrap gap-x-5">
                    @foreach (['permenkum-3-2025', 'permenkum-16-2026', 'permenkumham-5-2022', 'perpres-155-2024', 'uu-43-2009'] as $kunci)
                        <li><x-tautan-regulasi :kunci="$kunci" class="tautan-aksi" /></li>
                    @endforeach
                </ul>
            </div>
            <a href="{{ route('pedoman.index') }}" class="btn-secondary shrink-0">
                Buka Pedoman
            </a>
        </section>
    </div>
@endsection
