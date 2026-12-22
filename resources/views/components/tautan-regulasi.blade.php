@props(['kunci'])

@php($regulasi = config('regulasi.daftar')[$kunci])

<a href="{{ $regulasi['url'] }}" target="_blank" rel="noopener noreferrer" title="{{ $regulasi['nomor'] }} tentang {{ $regulasi['tentang'] }} ({{ $regulasi['sumber'] }}, tab baru)" {{ $attributes->merge(['class' => 'font-semibold text-[#1E3A5F] underline hover:no-underline']) }}>{{ $slot->isEmpty() ? $regulasi['singkat'] : $slot }}</a>