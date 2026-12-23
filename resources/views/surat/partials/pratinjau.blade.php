{{-- Isi lembar untuk pratinjau langsung di formulir buat surat. --}}
@php($bentuk = \App\Support\BentukNaskah::untuk($template->jenis_naskah))
@if ($template->tampilkan_kop)
    @include('surat.partials.kop', ['logoSrc' => $logoUrl])
@endif

<div class="surat-body" x-html="renderedBodyHtml"></div>

@if ($template->tampilkan_ttd)
    @include('surat.partials.tanda-tangan', [
        'tanggal' => new \Illuminate\Support\HtmlString('<span x-text="formattedTanggalSurat"></span>'),
        'ttdSrc' => $instansi->ttdUrl(),
        'kode' => 'DIBUAT-SAAT-DISETUJUI',
    ])
@endif

<template x-if="tembusanList.length > 0">
    <div class="surat-tembusan">
        <p>Tembusan:</p>
        <ol>
            <template x-for="(penerima, idx) in tembusanList" :key="idx">
                <li x-text="penerima"></li>
            </template>
        </ol>
    </div>
</template>

@include('surat.partials.kaki-dokumen', ['kode' => null])
