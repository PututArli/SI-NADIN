<!DOCTYPE html>
<html lang="id">
<head>
    <x-kepala-dokumen :skrip="false">@yield('heading') (@yield('code')) | SI-NADIN</x-kepala-dokumen>
</head>
<body class="min-h-screen bg-[#FAFAFA] text-[#111827] antialiased flex flex-col justify-center px-4 py-12">
    <main class="w-full max-w-md mx-auto bg-white border border-neutral-200 rounded-xl p-6 sm:p-8 space-y-5">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/pengayoman.png') }}" alt="Logo Pengayoman Kementerian Hukum" width="33" height="36" class="h-9 w-auto rounded object-contain shrink-0">
            <div>
                <p class="text-sm font-bold text-[#111827] leading-tight">SI-NADIN</p>
                <p class="text-xs text-[#52525B]">Kanwil Kementerian Hukum Lampung</p>
            </div>
        </div>

        <div class="pt-4 border-t border-neutral-200 space-y-2">
            <h1 class="text-xl font-bold tracking-tight text-[#111827]">@yield('heading')</h1>
            <p class="text-sm text-[#52525B] leading-relaxed">@yield('message')</p>
            <p class="font-mono text-xs text-[#52525B]">Kode galat: @yield('code')</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">Buka Beranda</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary">Masuk ke Aplikasi</a>
            @endauth
            <button type="button" onclick="window.history.back()" class="btn-secondary">Halaman Sebelumnya</button>
        </div>
    </main>
</body>
</html>
