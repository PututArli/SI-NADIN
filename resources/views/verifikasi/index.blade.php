@extends('layouts.tamu')

@section('title', 'Verifikasi Surat | SI-NADIN')
{{-- Penerima surat biasanya memeriksa kode dari ponsel, jadi halaman ini tidak dibatasi. --}}
@section('boleh_ponsel', '1')

@section('content')
    <section class="bg-white border border-neutral-200 rounded-xl p-6 sm:p-8">
        <div class="kop-motif-rule pb-4 mb-6">
            <h1 class="text-xl font-bold tracking-tight text-[#111827]">Verifikasi Surat</h1>
            <p class="text-sm text-[#52525B] mt-1">Masukkan kode verifikasi yang tercetak di surat.</p>
        </div>

        <form method="GET" action="{{ route('verifikasi') }}" class="space-y-4">
            <div>
                <label for="kode" class="field-label">Kode Verifikasi</label>
                <input
                    id="kode"
                    name="kode"
                    type="text"
                    required
                    maxlength="20"
                    value="{{ $kode }}"
                    autocomplete="off"
                    autocapitalize="characters"
                    spellcheck="false"
                    aria-describedby="bantuan-kode"
                    class="field-input font-mono uppercase"
                >
                <p id="bantuan-kode" class="mt-1.5 text-xs text-[#52525B]">Terdiri atas 12 huruf dan angka.</p>
            </div>
            <button type="submit" class="btn-primary w-full">Periksa Kode</button>
        </form>

        @if ($surat)
            <div role="status" class="mt-6 rounded-lg border border-emerald-300 bg-emerald-50 p-4">
                <h2 class="text-sm font-bold text-[#15803D]">Surat ini tercatat di SI-NADIN</h2>
                <dl class="mt-2 text-sm divide-y divide-neutral-200 [&>div]:py-2 [&_dt]:text-xs [&_dt]:text-[#52525B] [&_dd]:text-[#111827] [&_dd]:break-words">
                    <div><dt>Nomor Surat</dt><dd class="font-mono font-semibold">{{ $surat->nomor_surat }}</dd></div>
                    <div><dt>Jenis Surat</dt><dd>{{ $surat->template->nama_template }}</dd></div>
                    <div><dt>Tanggal Surat</dt><dd>{{ $surat->tanggal_surat->format('d/m/Y') }}</dd></div>
                </dl>
                <p class="mt-2 text-xs text-[#52525B]">Cocokkan ketiga data ini dengan surat yang Anda pegang. Jika berbeda, hubungi Kantor Wilayah.</p>
            </div>
        @elseif ($kode !== '')
            <div role="alert" class="mt-6 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-[#B91C1C]">
                <p class="font-semibold">Kode {{ $kode }} tidak ditemukan.</p>
                <p class="mt-1">Periksa lagi huruf dan angkanya. Surat yang sudah dihapus dari arsip juga tidak ditemukan.</p>
            </div>
        @endif
    </section>
@endsection

@section('kaki')
    <p>Kode ini adalah catatan internal kantor, bukan tanda tangan elektronik tersertifikasi.</p>
    <p class="mt-1"><a href="{{ route('login') }}" class="tautan-aksi">Masuk ke SI-NADIN</a></p>
@endsection
