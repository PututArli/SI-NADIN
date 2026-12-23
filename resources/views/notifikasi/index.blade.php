@extends('layouts.app')

@section('title', 'Notifikasi | SI-NADIN')
@section('section_label', 'Akun Saya')
@section('page_title', 'Notifikasi')

@section('header_actions')
    @if ($belumDibaca > 0)
        <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
            @csrf
            <button type="submit" class="btn-secondary">Tandai Semua Dibaca</button>
        </form>
    @endif
@endsection

@section('content')
    <section class="max-w-3xl bg-white border border-neutral-200 rounded-xl overflow-hidden">
        @if ($daftar->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-base font-semibold text-[#111827]">Belum ada notifikasi.</p>
                <p class="text-sm text-[#52525B] mt-1">
                    @if (auth()->user()->isAdmin())
                        Pengajuan surat dari pegawai muncul di sini.
                    @else
                        Anda diberi tahu di sini saat Tata Usaha menyetujui atau menolak surat Anda.
                    @endif
                </p>
            </div>
        @else
            <ul class="divide-y divide-neutral-200">
                @foreach ($daftar as $kabar)
                    <li>
                        <a href="{{ route('notifikasi.buka', $kabar->id) }}" class="block px-5 py-4 hover:bg-neutral-50 {{ $kabar->read_at ? '' : 'bg-neutral-50/70' }}">
                            <span class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-0.5">
                                <span class="min-w-0 break-words text-sm text-[#111827] {{ $kabar->read_at ? '' : 'font-bold' }}">{{ $kabar->data['judul'] ?? 'Kabar surat' }}</span>
                                <span class="text-xs text-[#52525B]">
                                    @unless ($kabar->read_at)
                                        <span class="font-semibold text-[#1E3A5F]">Belum dibaca</span> &middot;
                                    @endunless
                                    <time datetime="{{ $kabar->created_at->toIso8601String() }}">{{ $kabar->created_at->format('d/m/Y H:i') }}</time>
                                </span>
                            </span>
                            <span class="mt-1 block text-sm text-[#52525B] break-words">{{ $kabar->data['isi'] ?? '' }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            @if ($daftar->hasPages())
                <div class="px-5 py-3.5 border-t border-neutral-200">{{ $daftar->links() }}</div>
            @endif
        @endif
    </section>
@endsection
