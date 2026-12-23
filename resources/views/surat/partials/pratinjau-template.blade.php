{{-- Isi lembar untuk editor template; kop dan kaki mengikuti Bentuk Naskah yang sedang dipilih. --}}
@foreach (array_keys(\App\Support\BentukNaskah::pilihan()) as $jenis)
    <template x-if="tampilkanKop && jenisNaskah === '{{ $jenis }}'">
        <div>@include('surat.partials.kop', ['bentuk' => \App\Support\BentukNaskah::untuk($jenis), 'logoSrc' => $instansi->logoUrl()])</div>
    </template>
@endforeach

<div class="surat-body" x-html="renderedPreviewHtml"></div>

@foreach (array_keys(\App\Support\BentukNaskah::pilihan()) as $jenis)
    <template x-if="tampilkanTtd && jenisNaskah === '{{ $jenis }}'">
        <div>
            @include('surat.partials.tanda-tangan', [
                'bentuk' => \App\Support\BentukNaskah::untuk($jenis),
                'tanggal' => new \Illuminate\Support\HtmlString('<span x-text="tanggalContoh"></span>'),
                'ttdSrc' => $instansi->ttdUrl(),
                'kode' => 'DIBUAT-SAAT-DISETUJUI',
            ])
        </div>
    </template>
@endforeach

@include('surat.partials.kaki-dokumen', ['kode' => null])
