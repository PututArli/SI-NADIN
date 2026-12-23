@props(['instansi'])

@if (auth()->user()->isAdmin() && $instansi->penandatanganBelumDiisi())
    <div role="status" {{ $attributes->merge(['class' => 'rounded-lg border border-amber-300 bg-white px-4 py-3 text-sm text-[#111827]']) }}>
        <p>Nama pejabat penandatangan belum diisi. Surat akan tercetak dengan tulisan {{ $instansi->nama_penandatangan }}.</p>
        <a href="{{ route('admin.instansi.edit') }}#nama_penandatangan" class="tautan-aksi">Isi nama pejabat</a>
    </div>
@endif
