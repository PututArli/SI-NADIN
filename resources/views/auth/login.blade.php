<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | SI-NADIN</title>
    <link rel="icon" type="image/png" href="{{ asset('images/pengayoman.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function () {
            var saved = window.localStorage.getItem('sinadin_theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="themeControl()" class="min-h-screen bg-[#FAFAFA] text-[#111827] antialiased flex flex-col justify-center px-4 py-12">
    <main class="w-full max-w-[420px] mx-auto">
        <div class="mb-7 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/pengayoman.png') }}" alt="Logo Pengayoman Kementerian Hukum" class="h-10 w-auto rounded-md object-contain shrink-0">
                <div class="min-w-0">
                    <p class="text-sm font-bold text-[#111827] leading-tight">SI-NADIN</p>
                    <p class="text-xs text-[#52525B] truncate">Sistem Informasi Naskah Dinas Kanwil Kementerian Hukum Lampung</p>
                </div>
            </div>
            <button
                type="button"
                @click="toggleTheme()"
                :aria-pressed="isDark.toString()"
                :aria-label="isDark ? 'Beralih ke mode terang' : 'Beralih ke mode gelap'"
                class="min-h-[40px] px-3 rounded-lg border border-neutral-300 bg-white text-xs font-semibold text-[#111827] hover:bg-neutral-100 shrink-0"
                x-text="isDark ? 'Terang' : 'Gelap'"
            >
                Gelap
            </button>
        </div>

        <section class="bg-white border border-neutral-200 rounded-xl p-7 sm:p-8">
            <div class="kop-motif-rule pb-4 mb-6">
                <h1 class="text-xl font-bold tracking-tight text-[#111827]">Masuk ke Akun</h1>
                <p class="text-sm text-[#52525B] mt-1">Gunakan akun pegawai atau administrator Tata Usaha.</p>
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
                        autocomplete="email"
                        placeholder="nama@instansi.local"
                        class="field-input"
                    >
                </div>

                <div>
                    <label for="password" class="field-label">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="field-input"
                    >
                </div>

                <div class="pt-1">
                    <label for="remember" class="inline-flex items-center gap-2 text-sm text-[#52525B]">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            value="1"
                            @checked(old('remember'))
                            class="w-4 h-4 rounded border-[#8B929E] text-[#1E3A5F]"
                        >
                        <span>Ingat sesi masuk</span>
                    </label>
                </div>

                <button type="submit" class="btn-primary w-full mt-2">
                    Masuk
                </button>
            </form>
        </section>

        <div class="mt-6 px-1 text-xs text-[#52525B] space-y-1">
            <p class="font-semibold text-[#111827]">Akun contoh bawaan (seeder):</p>
            <p>Admin TU: <span class="font-mono text-[#111827]">admin@instansi.local</span></p>
            <p>Pegawai: <span class="font-mono text-[#111827]">pegawai@instansi.local</span> (sandi: <span class="font-mono text-[#111827]">password123</span>)</p>
            <p class="pt-3 mt-3 border-t border-neutral-200 text-[11px] text-[#52525B] leading-relaxed">
                Berpedoman pada <x-tautan-regulasi kunci="permenkum-3-2025">Peraturan Menteri Hukum RI Nomor 3 Tahun 2025</x-tautan-regulasi> tentang Tata Naskah Dinas Kementerian Hukum dan <x-tautan-regulasi kunci="permenkum-16-2026">Peraturan Menteri Hukum RI Nomor 16 Tahun 2026</x-tautan-regulasi> tentang Organisasi dan Tata Kerja di Lingkungan Kementerian Hukum.
            </p>
        </div>
    </main>
</body>
</html>
