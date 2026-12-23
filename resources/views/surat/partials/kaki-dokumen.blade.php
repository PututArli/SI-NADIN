{{-- Contoh resmi tidak memakai kaki halaman; teks ini hanya untuk mode kode verifikasi internal. --}}
@if (($instansi->mode_ttd ?: 'manual') === 'elektronik')
    <div class="surat-doc-footer surat-doc-footer-content">
        <p>Dokumen ini disetujui dan diarsipkan melalui SI-NADIN dengan kode verifikasi internal, bukan tanda tangan elektronik tersertifikasi.</p>
        <p class="surat-doc-footer-meta">
            Cek keaslian di {{ route('verifikasi') }}
            @if (! empty($kode))
                dengan kode {{ $kode }}
            @endif
        </p>
    </div>
@endif
