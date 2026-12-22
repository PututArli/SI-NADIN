<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SI-NADIN | Kanwil Kementerian Hukum Lampung')</title>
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
<body class="min-h-screen flex flex-col bg-[#FAFAFA] text-[#111827] antialiased" x-data="appShell()" @keydown.escape.window="if (mobileOpen) closeMobile()">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-[#1E3A5F] focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white">
        Lewati ke konten utama
    </a>

    @php
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
        $navUtama = [
            ['label' => 'Beranda', 'route' => 'dashboard', 'active' => request()->routeIs('dashboard')],
            ['label' => 'Buat Surat', 'route' => 'surat.katalog', 'active' => request()->routeIs('surat.*')],
            ['label' => 'Arsip', 'route' => 'arsip.index', 'active' => request()->routeIs('arsip.*')],
            ['label' => 'Pedoman', 'route' => 'pedoman.index', 'active' => request()->routeIs('pedoman.*')],
        ];
        $navAdmin = [
            ['label' => 'Pegawai', 'route' => 'admin.pegawai.index', 'active' => request()->routeIs('admin.pegawai.*')],
            ['label' => 'Template', 'route' => 'admin.template.index', 'active' => request()->routeIs('admin.template.*')],
            ['label' => 'Instansi', 'route' => 'admin.instansi.edit', 'active' => request()->routeIs('admin.instansi.*')],
        ];
    @endphp

    <header class="sticky top-0 z-30 bg-white border-b border-neutral-200">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-6">
            <div class="flex items-center gap-8 min-w-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                    <img src="{{ asset('images/pengayoman.png') }}" alt="Logo Pengayoman Kementerian Hukum" class="h-9 w-auto rounded object-contain shrink-0">
                    <div class="leading-tight">
                        <span class="block text-sm font-bold tracking-tight text-[#111827]">SI-NADIN</span>
                        <span class="block text-[11px] font-medium text-[#52525B]">Kanwil Kemenkum Lampung</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-1" aria-label="Menu aplikasi">
                    @foreach ($navUtama as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($item['active']) aria-current="page" @endif
                            class="relative h-16 px-3 inline-flex items-center text-sm transition-colors {{ $item['active'] ? 'font-semibold text-[#1E3A5F]' : 'font-medium text-[#52525B] hover:text-[#111827]' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            @if ($item['active'])
                                <span class="absolute bottom-0 inset-x-3 h-[2px] bg-[#1E3A5F]" aria-hidden="true"></span>
                            @endif
                        </a>
                    @endforeach

                    @if ($isAdmin)
                        <span class="h-4 w-px bg-neutral-300 mx-2" aria-hidden="true"></span>
                        @foreach ($navAdmin as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                @if ($item['active']) aria-current="page" @endif
                                class="relative h-16 px-3 inline-flex items-center text-sm transition-colors {{ $item['active'] ? 'font-semibold text-[#1E3A5F]' : 'font-medium text-[#52525B] hover:text-[#111827]' }}"
                            >
                                <span>{{ $item['label'] }}</span>
                                @if ($item['active'])
                                    <span class="absolute bottom-0 inset-x-3 h-[2px] bg-[#1E3A5F]" aria-hidden="true"></span>
                                @endif
                            </a>
                        @endforeach
                    @endif
                </nav>
            </div>

            <div class="hidden lg:flex items-center gap-3 shrink-0">
                <button
                    type="button"
                    @click="toggleTheme()"
                    :aria-pressed="isDark.toString()"
                    :aria-label="isDark ? 'Beralih ke mode terang' : 'Beralih ke mode gelap'"
                    class="min-h-[40px] px-3 rounded-lg border border-neutral-300 bg-white text-xs font-semibold text-[#111827] hover:bg-neutral-100 inline-flex items-center gap-1.5"
                >
                    <svg x-show="!isDark" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <svg x-show="isDark" x-cloak class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" stroke-linecap="round" />
                    </svg>
                    <span x-text="isDark ? 'Terang' : 'Gelap'">Gelap</span>
                </button>
                <div class="text-right">
                    <div class="text-sm font-semibold text-[#111827] leading-tight">{{ $user->name }}</div>
                    <div class="text-xs text-[#52525B]">{{ $isAdmin ? 'Admin Tata Usaha' : 'Pegawai' }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-ghost text-[#52525B] hover:text-[#111827]">
                        Keluar
                    </button>
                </form>
            </div>

            <button
                type="button"
                x-ref="mobileMenuTrigger"
                @click="openMobile()"
                :aria-expanded="mobileOpen.toString()"
                aria-label="Buka menu navigasi"
                class="lg:hidden w-11 h-11 rounded-md border border-neutral-300 text-[#111827] hover:bg-neutral-100 flex items-center justify-center shrink-0"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
                </svg>
            </button>
        </div>
    </header>

    <div
        x-show="mobileOpen"
        x-cloak
        class="fixed inset-0 z-40 lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Menu navigasi seluler"
    >
        <div class="fixed inset-0 bg-neutral-900/40" @click="closeMobile()"></div>
        <div class="fixed inset-y-0 right-0 w-72 max-w-[85vw] bg-white border-l border-neutral-200 flex flex-col z-50">
            <div class="h-16 px-5 flex items-center justify-between border-b border-neutral-200">
                <span class="text-sm font-bold text-[#111827]">Menu</span>
                <button
                    type="button"
                    @click="closeMobile()"
                    aria-label="Tutup menu navigasi"
                    class="w-11 h-11 rounded-md text-[#111827] hover:bg-neutral-100 flex items-center justify-center"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 px-4 py-5 space-y-6 overflow-y-auto">
                <div>
                    <div class="px-3 mb-2 text-xs font-semibold text-[#52525B]">Persuratan</div>
                    <ul class="space-y-1">
                        @foreach ($navUtama as $item)
                            <li>
                                <a
                                    href="{{ route($item['route']) }}"
                                    @if ($item['active']) aria-current="page" @endif
                                    class="min-h-[44px] px-3 rounded-md flex items-center text-sm {{ $item['active'] ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#111827] hover:bg-neutral-100 font-medium' }}"
                                >
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if ($isAdmin)
                    <div>
                        <div class="px-3 mb-2 text-xs font-semibold text-[#52525B]">Tata Usaha</div>
                        <ul class="space-y-1">
                            @foreach ($navAdmin as $item)
                                <li>
                                    <a
                                        href="{{ route($item['route']) }}"
                                        @if ($item['active']) aria-current="page" @endif
                                        class="min-h-[44px] px-3 rounded-md flex items-center text-sm {{ $item['active'] ? 'bg-[#1E3A5F] text-white font-semibold' : 'text-[#111827] hover:bg-neutral-100 font-medium' }}"
                                    >
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </nav>

            <div class="p-4 border-t border-neutral-200 space-y-3">
                <button
                    type="button"
                    @click="toggleTheme()"
                    :aria-pressed="isDark.toString()"
                    class="btn-secondary w-full gap-2"
                >
                    <span x-text="isDark ? 'Gunakan Mode Terang' : 'Gunakan Mode Gelap'">Gunakan Mode Gelap</span>
                </button>
                <div>
                    <div class="text-sm font-semibold text-[#111827]">{{ $user->name }}</div>
                    <div class="text-xs text-[#52525B]">{{ $isAdmin ? 'Admin Tata Usaha' : 'Pegawai' }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-secondary w-full">Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <main id="main-content" class="flex-1 w-full max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-7 border-b border-neutral-200">
            <div class="min-w-0">
                <p class="text-xs font-medium text-[#52525B]">@yield('section_label', 'SI-NADIN')</p>
                <h1 class="text-2xl font-bold tracking-tight text-[#111827] mt-0.5">@yield('page_title', 'Beranda')</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @yield('header_actions')
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="mb-6 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-[#15803D]">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="mb-6 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-[#B91C1C]">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-[#B91C1C]">
                <p class="font-semibold mb-1">Periksa kembali isian formulir berikut:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-neutral-200 bg-white">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-4 text-xs text-[#52525B] flex flex-wrap items-center justify-between gap-2">
            <span>SI-NADIN | Kantor Wilayah Kementerian Hukum Lampung</span>
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                <span>Acuan: <x-tautan-regulasi kunci="permenkum-3-2025" /> dan <x-tautan-regulasi kunci="permenkum-16-2026" /></span>
                <a href="{{ route('pedoman.index') }}" class="font-semibold text-[#1E3A5F] hover:underline">Dasar Hukum</a>
            </div>
        </div>
    </footer>
</body>
</html>
