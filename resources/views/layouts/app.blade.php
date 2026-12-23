@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $butir = static fn (string $label, string $rute, string $pola): array => [
        'label' => $label,
        'url' => route($rute),
        'aktif' => request()->routeIs($pola),
    ];
    $navUtama = [
        $butir('Beranda', 'dashboard', 'dashboard'),
        $butir('Buat Surat', 'surat.katalog', 'surat.*'),
        $butir('Arsip', 'arsip.index', 'arsip.*'),
        $butir('Pedoman', 'pedoman.index', 'pedoman.*'),
    ];
    $navKelola = $isAdmin ? [
        $butir('Pegawai', 'admin.pegawai.index', 'admin.pegawai.*'),
        $butir('Akun Masuk', 'admin.akun.index', 'admin.akun.*'),
        $butir('Template Surat', 'admin.template.index', 'admin.template.*'),
        $butir('Instansi & Kop', 'admin.instansi.edit', 'admin.instansi.*'),
        $butir('Surat Terhapus', 'admin.terhapus.index', 'admin.terhapus.*'),
        $butir('Log Aktivitas', 'admin.log.index', 'admin.log.*'),
    ] : [];
    $kelolaAktif = collect($navKelola)->contains('aktif', true);
    $peran = $isAdmin ? 'Admin Tata Usaha' : 'Pegawai';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <x-kepala-dokumen>@yield('title', 'SI-NADIN | Kanwil Kementerian Hukum Lampung')</x-kepala-dokumen>
</head>
<body class="min-h-screen flex flex-col bg-[#FAFAFA] text-[#111827] antialiased" x-data="appShell()" @keydown.escape.window="if (mobileOpen) closeMobile()">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-[#1E3A5F] focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-30 bg-white border-b border-neutral-200">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-8 min-w-0">
                <a href="{{ route('dashboard') }}" class="min-h-[44px] flex items-center gap-2.5 min-w-0">
                    <img src="{{ asset('images/pengayoman.png') }}" alt="Logo Pengayoman Kementerian Hukum" width="33" height="36" class="h-9 w-auto rounded object-contain shrink-0">
                    <span class="leading-tight min-w-0">
                        <span class="block text-sm font-bold tracking-tight text-[#111827]">SI-NADIN</span>
                        <span class="block text-[11px] font-medium text-[#52525B] truncate max-sm:hidden">Kanwil Kemenkum Lampung</span>
                    </span>
                </a>

                <nav class="hidden lg:flex items-center gap-1" aria-label="Menu aplikasi">
                    @foreach ($navUtama as $item)
                        <a
                            href="{{ $item['url'] }}"
                            @if ($item['aktif']) aria-current="page" @endif
                            class="relative h-16 px-3 inline-flex items-center text-sm transition-colors {{ $item['aktif'] ? 'font-semibold text-[#1E3A5F]' : 'font-medium text-[#52525B] hover:text-[#111827]' }}"
                        >
                            {{ $item['label'] }}
                            @if ($item['aktif'])
                                <span class="penanda-menu absolute bottom-0 inset-x-3 h-[2px] bg-[#1E3A5F]" aria-hidden="true"></span>
                            @endif
                        </a>
                    @endforeach

                    @if ($isAdmin)
                        <x-menu-turun id="menu-kelola" posisi="left-0" class="relative h-16 px-3 inline-flex items-center gap-1.5 text-sm {{ $kelolaAktif ? 'font-semibold text-[#1E3A5F]' : 'font-medium text-[#52525B] hover:text-[#111827]' }}">
                            <x-slot:tombol>
                                Kelola
                                @if ($kelolaAktif)
                                    <span class="penanda-menu absolute bottom-0 inset-x-3 h-[2px] bg-[#1E3A5F]" aria-hidden="true"></span>
                                @endif
                            </x-slot:tombol>
                            @foreach ($navKelola as $item)
                                <a href="{{ $item['url'] }}" @if ($item['aktif']) aria-current="page" @endif class="butir-menu">{{ $item['label'] }}</a>
                            @endforeach
                        </x-menu-turun>
                    @endif
                </nav>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a
                    href="{{ route('notifikasi.index') }}"
                    @if (request()->routeIs('notifikasi.*')) aria-current="page" @endif
                    class="btn-ghost relative w-11 min-h-[44px] px-0"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9a6 6 0 1112 0c0 6 2.5 7 2.5 7h-17S6 15 6 9zM10 20h4" />
                    </svg>
                    <span class="sr-only">Notifikasi</span>
                    <span data-jumlah-notifikasi="{{ route('notifikasi.jumlah') }}" class="lencana-angka absolute top-0.5 right-0" @if ($jumlahNotifikasi === 0) hidden @endif>
                        <span data-angka>{{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}</span>
                        <span class="sr-only">belum dibaca</span>
                    </span>
                </a>

                <div class="hidden lg:block">
                    <x-menu-turun id="menu-akun" posisi="right-0" class="btn-ghost min-h-[44px] gap-1.5 max-w-[15rem]">
                        <x-slot:tombol>
                            <span class="sr-only">Menu akun</span>
                            <span class="truncate">{{ $user->name }}</span>
                        </x-slot:tombol>
                        <p class="px-3 pt-1.5 pb-2 mb-1 border-b border-neutral-200 text-xs text-[#52525B]">
                            <span class="block font-semibold text-[#111827]">{{ $peran }}</span>
                            <span class="block break-all">{{ $user->email }}</span>
                        </p>
                        <a href="{{ route('akun-saya.edit') }}" @if (request()->routeIs('akun-saya.*')) aria-current="page" @endif class="butir-menu">Akun Saya</a>
                        <button type="button" @click="toggleTheme()" class="butir-menu" x-text="isDark ? 'Mode Terang' : 'Mode Gelap'">Mode Gelap</button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="butir-menu">Keluar</button>
                        </form>
                    </x-menu-turun>
                </div>

                <button
                    type="button"
                    @click="openMobile()"
                    :aria-expanded="mobileOpen.toString()"
                    aria-haspopup="dialog"
                    class="lg:hidden btn-secondary gap-2 px-3"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
                    </svg>
                    Menu
                </button>
            </div>
        </div>
    </header>

    <div
        x-show="mobileOpen"
        x-fokus-dialog="mobileOpen"
        x-cloak
        class="fixed inset-0 z-40 lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Menu aplikasi"
    >
        <div class="fixed inset-0 bg-neutral-900/40" @click="closeMobile()"></div>
        <div class="fixed inset-y-0 right-0 w-72 max-w-[85vw] bg-white border-l border-neutral-200 flex flex-col z-50 overflow-y-auto">
            <div class="h-16 shrink-0 px-5 flex items-center justify-between border-b border-neutral-200">
                <span class="text-sm font-bold text-[#111827]">Menu</span>
                <button type="button" @click="closeMobile()" class="btn-ghost -mr-2">Tutup</button>
            </div>

            <nav class="px-3 py-4 space-y-5" aria-label="Menu aplikasi">
                <ul class="space-y-1">
                    @foreach ($navUtama as $item)
                        <li><a href="{{ $item['url'] }}" @if ($item['aktif']) aria-current="page" @endif class="butir-menu">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>

                @if ($isAdmin)
                    <div>
                        <p class="px-3 mb-1.5 text-xs font-semibold text-[#52525B]">Kelola</p>
                        <ul class="space-y-1">
                            @foreach ($navKelola as $item)
                                <li><a href="{{ $item['url'] }}" @if ($item['aktif']) aria-current="page" @endif class="butir-menu">{{ $item['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </nav>

            <div class="mt-auto px-3 pt-3 pb-[calc(1rem+env(safe-area-inset-bottom))] border-t border-neutral-200 space-y-1">
                <p class="px-3 pb-2 text-xs text-[#52525B]">
                    <span class="block text-sm font-semibold text-[#111827]">{{ $user->name }}</span>
                    {{ $peran }}
                </p>
                <a href="{{ route('akun-saya.edit') }}" @if (request()->routeIs('akun-saya.*')) aria-current="page" @endif class="butir-menu">Akun Saya</a>
                <button type="button" @click="toggleTheme()" class="butir-menu" x-text="isDark ? 'Mode Terang' : 'Mode Gelap'">Mode Gelap</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="butir-menu">Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <main id="main-content" class="flex-1 w-full max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-6 sm:mb-7 border-b border-neutral-200">
            <div class="min-w-0">
                <p class="text-xs font-medium text-[#52525B]">@yield('section_label', 'SI-NADIN')</p>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#111827] mt-0.5 break-words">@yield('page_title', 'Beranda')</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 sm:justify-end">
                @yield('header_actions')
            </div>
        </div>

        <x-pesan-halaman />

        @yield('content')
    </main>

    <footer class="border-t border-neutral-200 bg-white">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-4 text-xs text-[#52525B] flex flex-wrap items-center justify-between gap-2">
            <span>SI-NADIN | Kantor Wilayah Kementerian Hukum Lampung</span>
            <div class="flex flex-wrap items-center gap-x-4">
                <span>Acuan:</span>
                <x-tautan-regulasi kunci="permenkum-3-2025" class="tautan-aksi text-xs" />
                <x-tautan-regulasi kunci="permenkum-16-2026" class="tautan-aksi text-xs" />
                <a href="{{ route('pedoman.index') }}" class="tautan-aksi text-xs">Dasar Hukum</a>
            </div>
        </div>
    </footer>

    <x-khusus-desktop />
</body>
</html>
