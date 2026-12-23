@props(['label', 'judul', 'keterangan'])

<template x-teleport="body">
    <div
        x-show="fullscreenOpen"
        x-fokus-dialog="fullscreenOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-label="{{ $label }}"
        class="fixed inset-0 z-50 flex flex-col bg-neutral-950/85"
    >
        <div class="shrink-0 bg-white border-b border-neutral-200 px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <p class="text-sm font-bold text-[#111827] truncate">{{ $judul }}</p>
                <p class="text-xs text-[#52525B] truncate">{{ $keterangan }}</p>
            </div>
            <button type="button" @click="closeFullscreen()" class="btn-secondary shrink-0">Tutup<span class="max-sm:hidden">&nbsp;(Esc)</span></button>
        </div>
        <div
            class="flex-1 min-h-0 overflow-auto overscroll-contain p-4 sm:p-10"
            tabindex="0"
            role="region"
            aria-label="Isi surat, bisa digulir"
            @click.self="closeFullscreen()"
        >
            {{ $slot }}
        </div>
    </div>
</template>
