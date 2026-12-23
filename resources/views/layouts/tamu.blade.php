<!DOCTYPE html>
<html lang="id">
<head>
    <x-kepala-dokumen>@yield('title', 'SI-NADIN')</x-kepala-dokumen>
</head>
<body x-data="themeControl()" class="min-h-screen bg-[#FAFAFA] text-[#111827] antialiased flex flex-col justify-center px-4 py-10">
    <div class="w-full max-w-[420px] mx-auto">
        <header class="mb-7 flex items-center justify-between gap-3 !bg-transparent">
            <a href="{{ url('/') }}" class="min-h-[44px] flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/pengayoman.png') }}" alt="Logo Pengayoman Kementerian Hukum" width="37" height="40" class="h-10 w-auto rounded-md object-contain shrink-0">
                <span class="min-w-0">
                    <span class="block text-sm font-bold text-[#111827] leading-tight">SI-NADIN</span>
                    <span class="block text-xs text-[#52525B]">Sistem Informasi Naskah Dinas Kanwil Kementerian Hukum Lampung</span>
                </span>
            </a>
            <x-tombol-tema class="shrink-0 px-3 text-xs" />
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="mt-6 px-1 text-xs text-[#52525B] leading-relaxed !bg-transparent">
            @yield('kaki')
        </footer>
    </div>

    @sectionMissing('boleh_ponsel')
        <x-khusus-desktop />
    @endif
</body>
</html>
