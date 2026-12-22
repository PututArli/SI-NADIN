@if ($template->tampilkan_kop)
    <div class="surat-kop-wrap">
        <div class="surat-kop-inner">
            <table class="surat-kop-table">
                <tr>
                    @if ($logoSrc)
                        <td style="width: 80px; vertical-align: middle; text-align: center;">
                            <img src="{{ $logoSrc }}" alt="Logo {{ $instansi->nama_instansi }}" class="surat-kop-logo">
                        </td>
                    @endif
                    <td style="text-align: center; vertical-align: middle; {{ $logoSrc ? 'padding-left: 8px;' : '' }}">
                        <p class="surat-kop-title">{{ $instansi->nama_instansi }}</p>
                        @if ($instansi->sub_instansi)
                            <p class="surat-kop-subtitle">{{ $instansi->sub_instansi }}</p>
                        @endif
                        <p class="surat-kop-address">{{ $instansi->alamat }}</p>
                        @if ($instansi->kontak)
                            <p class="surat-kop-contact">{{ $instansi->kontak }}</p>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>
@endif

<div class="surat-body">
    {!! $bodyHtml !!}
</div>

@if ($template->tampilkan_ttd)
    @php
        $isApproved = ! isset($riwayat) || $riwayat === null || $riwayat->isApproved();
        $modeTtd = $instansi->mode_ttd ?: 'manual';
    @endphp
    <div class="surat-ttd-block">
        <div class="surat-ttd-single">
            <p style="margin: 0;">{{ $instansi->kota_instansi ?: 'Bandar Lampung' }}, {{ $tanggalFormatted }}</p>
            <p style="margin: 2px 0 0 0;">{{ $instansi->jabatan_penandatangan }},</p>

            @if (! $isApproved)
                <div class="surat-tte-pending">
                    Menunggu Persetujuan Tata Usaha
                </div>
            @elseif ($modeTtd === 'gambar' && ! empty($ttdSrc))
                <div class="surat-ttd-img-wrap">
                    <img src="{{ $ttdSrc }}" alt="Tanda tangan pejabat" width="140" height="62" class="surat-ttd-img">
                </div>
            @elseif ($modeTtd === 'elektronik')
                <div class="surat-tte-box">
                    <div class="surat-tte-label">Ditandatangani secara elektronik</div>
                    @if (isset($riwayat) && $riwayat && $riwayat->kode_verifikasi)
                        <div class="surat-tte-meta">Kode: {{ $riwayat->kode_verifikasi }}</div>
                    @endif
                </div>
            @else
                <div class="surat-ttd-space"></div>
            @endif

            <p style="margin: 0;">{{ $instansi->nama_penandatangan }}</p>
            @if ($instansi->nip_penandatangan)
                <p style="margin: 2px 0 0 0;">NIP {{ $instansi->nip_penandatangan }}</p>
            @endif
        </div>
    </div>
@endif

@php
    $footerModeTtd = $instansi->mode_ttd ?: 'manual';
    $footerKodeVerifikasi = (isset($riwayat) && $riwayat && $riwayat->kode_verifikasi) ? $riwayat->kode_verifikasi : null;
@endphp
<div class="surat-doc-footer surat-doc-footer-content">
    @if ($footerModeTtd === 'elektronik')
        <p>Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).</p>
        <p class="surat-doc-footer-meta">
            Sesuai UU ITE Nomor 11 Tahun 2008 Pasal 5 ayat (1) | Laman: lampung.kemenkum.go.id
            @if ($footerKodeVerifikasi)
                | Kode Verifikasi: {{ $footerKodeVerifikasi }}
            @endif
        </p>
    @else
        <p style="text-align: center;">{{ $instansi->sub_instansi ?: $instansi->nama_instansi }} | {{ $instansi->alamat }} @if ($instansi->kontak) | {{ $instansi->kontak }} @endif</p>
    @endif
</div>
