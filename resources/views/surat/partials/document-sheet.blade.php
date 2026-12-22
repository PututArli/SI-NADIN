@php
    $bentuk = \App\Support\BentukNaskah::untuk($template->jenis_naskah);
    $tembusan = \App\Support\BentukNaskah::daftarTembusan($riwayat?->data_input_json['tembusan'] ?? null);
    $kode = $riwayat?->kode_verifikasi;
@endphp
@if ($template->tampilkan_kop)
    @include('surat.partials.kop')
@endif

<div class="surat-body">
    {!! $bodyHtml !!}
</div>

@if ($template->tampilkan_ttd)
    @include('surat.partials.tanda-tangan', [
        'tanggal' => $tanggalFormatted,
        'menunggu' => $riwayat !== null && ! $riwayat->isApproved(),
    ])
@endif

@if ($tembusan !== [])
    <div class="surat-tembusan">
        <p>Tembusan:</p>
        <ol>
            @foreach ($tembusan as $penerima)
                <li>{{ $penerima }}</li>
            @endforeach
        </ol>
    </div>
@endif

@include('surat.partials.kaki-dokumen')
