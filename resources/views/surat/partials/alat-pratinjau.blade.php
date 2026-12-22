{{-- Kendali zoom yang sama untuk formulir surat, arsip, dan editor template. --}}
<div class="flex flex-wrap items-center gap-2">
    <div class="btn-group btn-group-sm" role="group" aria-label="Ukuran pratinjau">
        <button type="button" @click="zoomOut()" aria-label="Perkecil pratinjau">&minus;</button>
        <span class="min-w-[52px] text-center tabular-nums" x-text="zoomPercent"></span>
        <button type="button" @click="zoomIn()" aria-label="Perbesar pratinjau">+</button>
        <button type="button" @click="setZoom('fit')" :aria-pressed="zoomMode === 'fit'">Pas</button>
        <button type="button" @click="setZoom('1')" :aria-pressed="zoomMode === '1'">100%</button>
    </div>
    <div class="btn-group btn-group-sm">
        <button type="button" @click="openFullscreen()">Layar Penuh</button>
    </div>
</div>
