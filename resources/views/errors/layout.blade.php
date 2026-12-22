<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') - @yield('heading') | SI-NADIN</title>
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
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#FAFAFA] text-[#111827] antialiased flex flex-col justify-center px-4 py-12">
    <main class="w-full max-w-md mx-auto bg-white border border-neutral-200 rounded-xl p-8 space-y-5">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-md bg-[#1E3A5F] text-white text-xs font-bold flex items-center justify-center">SN</span>
            <div>
                <p class="text-sm font-bold text-[#111827] leading-tight">SI-NADIN</p>
                <p class="text-xs text-[#52525B]">Kanwil Kementerian Hukum Lampung</p>
            </div>
        </div>

        <div class="pt-2 border-t border-neutral-200 space-y-2">
            <p class="font-mono text-xs font-semibold text-[#1E3A5F]">Kode @yield('code')</p>
            <h1 class="text-xl font-bold tracking-tight text-[#111827]">@yield('heading')</h1>
            <p class="text-sm text-[#52525B] leading-relaxed">@yield('message')</p>
        </div>

        <div class="pt-2 flex flex-wrap items-center gap-2.5">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">Kembali ke Beranda</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary">Masuk ke Aplikasi</a>
            @endauth
            <button type="button" onclick="window.history.back()" class="btn-secondary">Halaman Sebelumnya</button>
        </div>
    </main>
</body>
</html>
