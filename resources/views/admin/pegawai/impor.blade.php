@extends('layouts.app')

@section('title', 'Impor Pegawai | SI-NADIN')
@section('section_label', 'Data Pegawai')
@section('page_title', 'Impor Pegawai dari CSV')

@section('header_actions')
    <a href="{{ route('admin.pegawai.index') }}" data-kembali class="btn-secondary">Kembali ke Daftar</a>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)] gap-6 items-start max-w-5xl">
        <form
            data-halaman-formulir
            method="POST"
            enctype="multipart/form-data"
            action="{{ route('admin.pegawai.impor.proses') }}"
            class="bg-white border border-neutral-200 rounded-xl p-6 sm:p-7 space-y-5"
        >
            @csrf
            <div class="min-w-0">
                <label for="berkas" class="field-label">Berkas CSV</label>
                <input id="berkas" name="berkas" type="file" required accept=".csv,text/csv" aria-describedby="bantuan-berkas" @error('berkas') aria-invalid="true" @enderror class="field-file">
                <p id="bantuan-berkas" class="mt-1.5 text-xs text-[#52525B]">Maksimal 1 MB dan {{ \App\Services\ImporPegawaiService::BATAS_BARIS }} pegawai. Dari Excel, pilih Simpan Sebagai, lalu CSV UTF-8.</p>
            </div>
            <p class="text-sm text-[#52525B]">Semua baris diperiksa lebih dulu. Jika ada satu baris yang salah, tidak ada data yang disimpan.</p>
            <div class="pt-4 border-t border-neutral-200 flex flex-wrap items-center justify-end gap-2.5">
                <a href="{{ route('admin.pegawai.index') }}" data-kembali class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Impor Pegawai</button>
            </div>
        </form>

        <section class="bg-white border border-neutral-200 rounded-xl p-6 sm:p-7">
            <h2 class="text-base font-bold text-[#111827]">Kolom di Baris Pertama</h2>
            <p class="mt-1 text-sm text-[#52525B]">Berkas contoh sudah berisi baris judulnya. Isi mulai baris kedua.</p>
            <a href="{{ route('admin.pegawai.impor.contoh') }}" download class="btn-secondary mt-4">Unduh Berkas Contoh</a>
            <dl class="mt-4 divide-y divide-neutral-200 text-sm">
                @foreach ($kolom as $nama => [$wajib, $keterangan])
                    <div class="py-2.5">
                        <dt><span class="font-mono font-semibold text-[#111827]">{{ $nama }}</span> <span class="text-xs text-[#52525B]">({{ $wajib ? 'wajib' : 'opsional' }})</span></dt>
                        @if ($keterangan !== '')
                            <dd class="mt-0.5 text-xs text-[#52525B]">{{ $keterangan }}</dd>
                        @endif
                    </div>
                @endforeach
            </dl>
            <p class="mt-3 text-xs text-[#52525B]">Di Excel, atur kolom NIP ke format Teks sebelum diisi, supaya 18 angkanya tidak dibulatkan.</p>
        </section>
    </div>
@endsection
