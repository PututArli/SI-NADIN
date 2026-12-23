@props(['memuat'])

<div class="-mt-3 mb-3 min-h-5 text-xs font-medium" aria-live="polite">
    <p x-show="loading" x-cloak class="text-[#1E3A5F]">{{ $memuat }}</p>
    <p x-show="error && !loading" x-cloak x-text="error" class="text-[#B91C1C]"></p>
</div>
