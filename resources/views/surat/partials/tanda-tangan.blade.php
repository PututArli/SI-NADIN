{{-- $tanggal boleh berupa HtmlString agar pratinjau dapat mengikuti tanggal di formulir. --}}
@php
    $kota = $instansi->kota_instansi ?: 'Bandar Lampung';
    $jabatan = $bentuk['kapital'] ? mb_strtoupper((string) $instansi->jabatan_penandatangan) : $instansi->jabatan_penandatangan;
    $nama = $bentuk['kapital'] ? mb_strtoupper((string) $instansi->nama_penandatangan) : $instansi->nama_penandatangan;
    $mode = $instansi->mode_ttd ?: 'manual';
@endphp
<div class="surat-ttd-block">
    @if ($bentuk['kaki'] === 'penerima_pengirim')
        <p style="margin: 0 0 12px 0;">Diterima tanggal ........................................</p>
        <table class="surat-ttd-dual">
            <tr>
                <td style="width: 52%; vertical-align: top;">
                    <p style="margin: 0;">Penerima</p>
                    <p style="margin: 2px 0 0 0;">........................................,</p>
                    <div class="surat-ttd-space"></div>
                    <p style="margin: 0;">........................................</p>
                    <p style="margin: 2px 0 0 0;">No. Telepon ........................</p>
                </td>
                <td style="width: 48%; vertical-align: top;">
                    <p style="margin: 0;">Pengirim</p>
                    <p style="margin: 2px 0 0 0;">{{ $jabatan }},</p>
                    @include('surat.partials.ruang-tanda-tangan')
                    <p style="margin: 0;">{{ $nama }}</p>
                </td>
            </tr>
        </table>
    @else
        <div class="surat-ttd-single">
            @if ($bentuk['kaki'] === 'tempat_tanggal')
                <p style="margin: 0;">{{ $kota }}, {{ $tanggal }}</p>
            @elseif ($bentuk['kaki'] !== 'jabatan')
                <p style="margin: 0;">{{ $bentuk['kaki'] === 'ditetapkan' ? 'Ditetapkan' : 'Dikeluarkan' }} di {{ $kota }}</p>
                <p style="margin: 2px 0 0 0;">pada tanggal {{ $tanggal }}</p>
            @endif
            <p style="margin: 2px 0 0 0;">{{ $jabatan }},</p>
            @include('surat.partials.ruang-tanda-tangan')
            <p style="margin: 0;">{{ $nama }}</p>
        </div>
    @endif
</div>
