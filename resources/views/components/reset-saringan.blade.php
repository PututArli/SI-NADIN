{{-- Tempat tombol tetap ada di layar lebar, supaya kolom saringan tidak bergeser saat tombol muncul. --}}
<button
    type="button"
    x-cloak
    :class="hasActiveFilter ? '' : 'max-md:hidden md:invisible'"
    @click="resetFilters()"
    {{ $attributes->merge(['class' => 'btn-secondary shrink-0']) }}
>
    Hapus Saringan
</button>
