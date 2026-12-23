{{--
    Pengganti seluruh halaman di ponsel. Kapan tampilnya diatur di app.css (.khusus-desktop).
    Penentunya layar sentuh yang kecil, bukan lebar jendela, supaya pengguna komputer yang
    memperbesar tampilan browser tidak ikut terhalang.
--}}
<main class="khusus-desktop">
    <div class="khusus-desktop-isi">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/pengayoman.png') }}" alt="Logo Pengayoman Kementerian Hukum" width="37" height="40" class="h-10 w-auto rounded-md object-contain shrink-0">
            <div>
                <p class="text-sm font-bold text-[#111827] leading-tight">SI-NADIN</p>
                <p class="text-xs text-[#52525B]">Kanwil Kementerian Hukum Lampung</p>
            </div>
        </div>
        <div class="kop-motif-rule pb-4">
            <h1 class="text-xl font-bold tracking-tight text-[#111827]">Buka SI-NADIN di komputer</h1>
        </div>
        <p class="text-sm text-[#111827] leading-relaxed">Surat perlu diperiksa dalam ukuran kertas aslinya dan dicetak, jadi SI-NADIN hanya bisa dipakai di komputer atau laptop.</p>
        <div>
            <p class="text-xs text-[#52525B]">Alamat yang dibuka di komputer</p>
            <p class="mt-0.5 font-mono text-sm font-semibold text-[#111827] break-all">{{ url('/') }}</p>
        </div>
        <button type="button" data-salin="{{ url('/') }}" data-salin-pesan="Alamat disalin." class="btn-primary w-full">Salin Alamat</button>
        <p class="pt-4 border-t border-neutral-200 text-xs text-[#52525B]">
            Hanya ingin memeriksa keaslian surat?
            <a href="{{ route('verifikasi') }}" class="tautan-aksi">Periksa kode verifikasi</a>
        </p>
    </div>
</main>
