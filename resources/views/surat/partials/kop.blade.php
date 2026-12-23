@php
    $kop = $bentuk['kop'];
    $dengan_logo = $kop !== 'tanpa_logo';
@endphp
@if ($kop === 'lengkap')
    <div class="surat-kop-wrap">
        <table class="surat-kop-table">
            <tr>
                <td style="width: 86px; vertical-align: middle; text-align: center;">
                    @if ($logoSrc)
                        <img src="{{ $logoSrc }}" alt="Logo {{ $instansi->nama_instansi }}" width="76" height="83" class="surat-kop-logo">
                    @else
                        <div class="surat-kop-monogram">LOGO</div>
                    @endif
                </td>
                <td style="text-align: center; vertical-align: middle; padding-left: 8px;">
                    <p class="surat-kop-title">{{ $instansi->nama_instansi }}</p>
                    @if ($instansi->sub_instansi)
                        <p class="surat-kop-subtitle">{{ $instansi->sub_instansi }}</p>
                    @endif
                    <p class="surat-kop-address">{{ $instansi->alamat }}</p>
                    @if ($instansi->kontak)
                        <p class="surat-kop-address">{{ $instansi->kontak }}</p>
                    @endif
                </td>
            </tr>
        </table>
    </div>
@else
    <div class="surat-kop-tengah">
        @if ($dengan_logo)
            <div class="{{ $kop === 'logo_pihak' ? 'surat-kop-logo-kiri' : '' }}">
                @if ($logoSrc)
                    <img src="{{ $logoSrc }}" alt="Logo {{ $instansi->nama_instansi }}" width="76" height="83" class="surat-kop-logo">
                @else
                    <div class="surat-kop-monogram">LOGO</div>
                @endif
            </div>
        @endif
        @if ($kop !== 'logo_pihak')
            <p class="surat-kop-title">{{ $instansi->nama_instansi }}</p>
            @if ($kop !== 'tengah' && $instansi->sub_instansi)
                <p class="surat-kop-subtitle">{{ $instansi->sub_instansi }}</p>
            @endif
        @endif
    </div>
@endif
