@extends('layouts.tamu')

@section('title', 'Masuk | SI-NADIN')

@section('content')
    <section class="bg-white border border-neutral-200 rounded-xl p-6 sm:p-8">
        <div class="kop-motif-rule pb-4 mb-6">
            <h1 class="text-xl font-bold tracking-tight text-[#111827]">Masuk ke Akun</h1>
            <p class="text-sm text-[#52525B] mt-1">Untuk pegawai dan Admin Tata Usaha.</p>
        </div>

        @if (session('status'))
            <div role="status" class="mb-5 rounded-lg border border-emerald-300 bg-emerald-50 px-3.5 py-2.5 text-sm text-[#15803D]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-lg border border-red-300 bg-red-50 px-3.5 py-2.5 text-sm text-[#B91C1C]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="field-label">Alamat Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="field-input"
                >
            </div>

            <x-isian-sandi nama="password" label="Kata Sandi" autocomplete="current-password" />

            <label for="remember" class="field-check">
                <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                <span>Tetap masuk di perangkat ini</span>
            </label>

            <button type="submit" class="btn-primary w-full">Masuk</button>
        </form>

        <details class="mt-5 pt-4 border-t border-neutral-200 text-sm">
            <summary class="tautan-aksi">Lupa kata sandi?</summary>
            <p class="mt-2 text-[#52525B] leading-relaxed">
                Hubungi Admin Tata Usaha. Admin membuatkan kata sandi sementara, lalu Anda menggantinya saat masuk.
            </p>
        </details>
    </section>
@endsection

@section('kaki')
    <p><a href="{{ route('verifikasi') }}" class="tautan-aksi">Periksa kode verifikasi surat</a></p>

    @if (app()->environment('local'))
        <div class="mt-3 pt-3 border-t border-neutral-200">
            <p class="font-semibold text-[#111827]">Akun contoh (hanya tampil di mode pengembangan)</p>
            <p class="mt-1">Admin TU: <span class="font-mono text-[#111827]">admin@instansi.local</span></p>
            <p>Pegawai: <span class="font-mono text-[#111827]">pegawai@instansi.local</span></p>
            <p>Kata sandi awal keduanya: <span class="font-mono text-[#111827]">{{ \App\Models\User::KATA_SANDI_CONTOH }}</span></p>
        </div>
    @endif

    <p class="pt-3 mt-3 border-t border-neutral-200">
        Mengacu pada <x-tautan-regulasi kunci="permenkum-3-2025">Peraturan Menteri Hukum RI Nomor 3 Tahun 2025</x-tautan-regulasi> tentang Tata Naskah Dinas dan <x-tautan-regulasi kunci="permenkum-16-2026">Peraturan Menteri Hukum RI Nomor 16 Tahun 2026</x-tautan-regulasi> tentang Organisasi dan Tata Kerja.
    </p>
@endsection
