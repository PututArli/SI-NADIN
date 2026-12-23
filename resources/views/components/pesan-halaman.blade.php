{{-- Pesan berhasil muncul sebagai toast. Kesalahan tetap di halaman sampai diperbaiki. --}}
@if (session('status'))
    <div data-pesan-sukses hidden>{{ session('status') }}</div>
@endif

@if (session('peringatan'))
    <div role="status" class="mb-6 rounded-lg border border-amber-300 bg-white px-4 py-3 text-sm text-[#111827]">
        {{ session('peringatan') }}
    </div>
@endif

@if (session('error'))
    <div role="alert" class="mb-6 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-[#B91C1C]">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="mb-6 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-[#B91C1C]">
        <p class="font-semibold mb-1">Belum tersimpan. Perbaiki dulu:</p>
        <ul class="list-disc pl-5 space-y-0.5 break-words">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
