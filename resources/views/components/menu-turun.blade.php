@props(['id', 'posisi' => 'left-0'])

<div
    x-data="menuTurun()"
    class="relative"
    @click.outside="tutup()"
    @keydown.escape="tutup(true)"
    @focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) tutup()"
>
    <button
        type="button"
        x-ref="tombol"
        @click="terbuka = !terbuka"
        :aria-expanded="terbuka.toString()"
        aria-expanded="false"
        aria-controls="{{ $id }}"
        {{ $attributes }}
    >
        {{ $tombol }}
        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path :d="terbuka ? 'M6 15l6-6 6 6' : 'M6 9l6 6 6-6'" d="M6 9l6 6 6-6" />
        </svg>
    </button>
    <div id="{{ $id }}" x-show="terbuka" x-cloak class="menu-turun {{ $posisi }}">
        {{ $slot }}
    </div>
</div>
