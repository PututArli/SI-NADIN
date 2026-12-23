@props(['untuk'])

@error($untuk)
    <p id="galat-{{ str_replace('.', '-', $untuk) }}" class="mt-1.5 text-xs font-medium text-[#B91C1C]">{{ $message }}</p>
@enderror
