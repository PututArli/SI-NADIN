@extends('layouts.app')

@section('title', 'Akun Masuk | SI-NADIN')
@section('section_label', 'Kelola')
@section('page_title', 'Akun Masuk')

@section('header_actions')
    <a href="{{ route('admin.akun.create') }}" class="btn-primary">Buat Akun</a>
@endsection

@section('content')
    @if (session('sandi_sementara'))
        @php($baru = decrypt(session('sandi_sementara')))
        <section role="status" class="mb-6 rounded-xl border border-amber-300 bg-white p-5">
            <h2 class="text-base font-bold text-[#111827]">Kata sandi sementara untuk {{ $baru['nama'] }}</h2>
            <p class="mt-1 text-sm text-[#52525B]">Catat sekarang, karena hanya tampil sekali. Pemilik akun wajib menggantinya saat pertama masuk.</p>
            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                <span class="text-[#52525B]">Email: <strong class="font-mono text-[#111827] break-all">{{ $baru['email'] }}</strong></span>
                <span class="text-[#52525B]">Kata sandi: <strong class="font-mono text-base text-[#111827]">{{ $baru['sandi'] }}</strong></span>
                <button type="button" data-salin="{{ $baru['sandi'] }}" data-salin-pesan="Kata sandi disalin." class="btn-secondary">Salin Kata Sandi</button>
            </div>
        </section>
    @endif

    <div x-data="liveFilter()" class="space-y-6">
        <form
            x-ref="filterForm"
            method="GET"
            action="{{ route('admin.akun.index') }}"
            @submit.prevent="fetchResults()"
            class="flex flex-col md:flex-row md:items-end gap-3"
        >
            <div class="md:flex-1 min-w-0">
                <label for="search" class="field-label">Cari Nama atau Email</label>
                <input id="search" name="search" type="search" value="{{ $search }}" @input="scheduleFetch(280)" class="field-input">
            </div>
            <div class="md:flex-1 min-w-0">
                <label for="peran" class="field-label">Peran</label>
                <select id="peran" name="peran" @change="fetchResults()" class="field-select">
                    <option value="">Semua Peran</option>
                    @foreach (\App\Models\User::PERAN as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($peran === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <x-reset-saringan />
        </form>

        <x-status-saringan memuat="Memuat daftar akun..." />

        <div x-ref="resultsContainer" data-filter-results>
            <section class="bg-white border border-neutral-200 rounded-xl overflow-hidden">
                @if ($daftarAkun->isEmpty())
                    <div class="px-6 py-12 text-center">
                        <p class="text-base font-semibold text-[#111827]">Tidak ada akun yang cocok.</p>
                        <p class="text-sm text-[#52525B] mt-1">Ubah kata kunci atau pilih semua peran.</p>
                        <a href="{{ route('admin.akun.index') }}" class="btn-secondary mt-4">Tampilkan Semua Akun</a>
                    </div>
                @else
                    <div class="tabel-wadah">
                        <table class="tabel-tumpuk w-full text-sm text-left border-collapse">
                            <thead class="bg-neutral-50/80 border-b border-neutral-200 text-xs font-semibold text-[#52525B]">
                                <tr>
                                    <th class="px-5 py-3">Nama &amp; Email</th>
                                    <th class="px-5 py-3">Peran</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3">Terakhir Masuk</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200">
                                @foreach ($daftarAkun as $akun)
                                    @php($akunSendiri = $akun->is(auth()->user()))
                                    <tr class="hover:bg-neutral-50/70">
                                        <td class="px-5 py-3.5">
                                            <div class="font-semibold text-[#111827]">{{ $akun->name }}{{ $akunSendiri ? ' (Anda)' : '' }}</div>
                                            <div class="text-xs text-[#52525B] break-all">{{ $akun->email }}</div>
                                        </td>
                                        <td data-label="Peran" class="px-5 py-3.5 text-[#111827]">{{ $akun->labelPeran() }}</td>
                                        <td data-label="Status" class="px-5 py-3.5 text-xs font-semibold">
                                            <div>
                                                @if ($akun->bisaMasuk())
                                                    <span class="text-[#15803D]">Aktif</span>
                                                @else
                                                    <span class="text-[#B91C1C]">{{ $akun->status_aktif ? 'Pegawai nonaktif' : 'Nonaktif' }}</span>
                                                @endif
                                                @if ($akun->wajib_ganti_sandi)
                                                    <div class="mt-0.5 font-normal text-[#52525B]">Kata sandi sementara belum diganti</div>
                                                @endif
                                            </div>
                                        </td>
                                        <td data-label="Terakhir masuk" class="px-5 py-3.5 whitespace-nowrap text-[#52525B]">
                                            {{ $akun->terakhir_masuk?->format('d/m/Y H:i') ?? 'Belum tercatat' }}
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <div class="baris-aksi flex flex-wrap items-center justify-end gap-1">
                                                <a href="{{ route('admin.akun.edit', $akun) }}" class="btn-ghost text-[#1E3A5F]">Ubah</a>
                                                @if ($akunSendiri)
                                                    <a href="{{ route('akun-saya.edit') }}" class="btn-ghost">Ganti Sandi</a>
                                                @else
                                                    <form
                                                        method="POST"
                                                        action="{{ route('admin.akun.reset-sandi', $akun) }}"
                                                        data-konfirmasi-judul="Buat kata sandi sementara?"
                                                        data-konfirmasi="Kata sandi {{ $akun->name }} yang sekarang tidak berlaku lagi, dan semua perangkatnya dikeluarkan."
                                                        data-konfirmasi-tombol="Buat Kata Sandi"
                                                    >
                                                        @csrf
                                                        <button type="submit" class="btn-ghost">Reset Sandi</button>
                                                    </form>
                                                    @if ($akun->riwayat_surat_count === 0)
                                                        <form
                                                            method="POST"
                                                            action="{{ route('admin.akun.destroy', $akun) }}"
                                                            data-konfirmasi-judul="Hapus akun ini?"
                                                            data-konfirmasi="{{ $akun->name }} tidak bisa masuk lagi. Data pegawainya tetap ada."
                                                            data-konfirmasi-tombol="Hapus Akun"
                                                            data-konfirmasi-bahaya
                                                        >
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn-ghost text-[#B91C1C]">Hapus</button>
                                                        </form>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($daftarAkun->hasPages())
                        <div class="px-5 py-3.5 border-t border-neutral-200">{{ $daftarAkun->links() }}</div>
                    @endif
                @endif
            </section>
            <p class="mt-3 text-xs text-[#52525B]">Akun yang pernah membuat surat tidak bisa dihapus, hanya dinonaktifkan.</p>
        </div>
    </div>
@endsection
