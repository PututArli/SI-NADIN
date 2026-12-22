@if ($menunggu ?? false)
    <div class="surat-tte-pending">Menunggu Persetujuan Tata Usaha</div>
@elseif ($mode === 'gambar' && ! empty($ttdSrc))
    <div class="surat-ttd-img-wrap">
        <img src="{{ $ttdSrc }}" alt="Tanda tangan pejabat" width="140" height="62" class="surat-ttd-img">
    </div>
@elseif ($mode === 'elektronik')
    <div class="surat-tte-box">
        <div class="surat-tte-label">Disetujui melalui SI-NADIN</div>
        @if (! empty($kode))
            <div class="surat-tte-meta">Kode: {{ $kode }}</div>
        @endif
    </div>
@else
    <div class="surat-ttd-space"></div>
@endif
