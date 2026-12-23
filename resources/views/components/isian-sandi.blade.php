@props(['nama', 'label', 'autocomplete', 'bantuan' => null])

<div x-data="{ terlihat: false }" class="min-w-0">
    <label for="{{ $nama }}" class="field-label">{{ $label }}</label>
    <div class="grid grid-cols-[minmax(0,1fr)_auto] gap-2">
        <input
            id="{{ $nama }}"
            name="{{ $nama }}"
            type="password"
            :type="terlihat ? 'text' : 'password'"
            required
            autocomplete="{{ $autocomplete }}"
            @if ($bantuan) aria-describedby="bantuan-{{ $nama }}" @endif
            @error($nama) aria-invalid="true" @enderror
            class="field-input"
        >
        <button type="button" class="btn-secondary" @click="terlihat = !terlihat">
            <span x-text="terlihat ? 'Tutup' : 'Lihat'">Lihat</span><span class="sr-only">&nbsp;isi {{ $label }}</span>
        </button>
    </div>
    @if ($bantuan)
        <p id="bantuan-{{ $nama }}" class="mt-1.5 text-xs text-[#52525B]">{{ $bantuan }}</p>
    @endif
    <x-galat :untuk="$nama" />
</div>
