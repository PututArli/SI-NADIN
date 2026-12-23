@if ($paginator->hasPages())
    <nav aria-label="Halaman daftar" class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
        <p class="text-xs text-[#52525B]">
            Data {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>

        <div class="flex flex-wrap items-center gap-1">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="btn-ghost text-[#52525B] opacity-60">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-ghost">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-hidden="true" class="px-1 text-xs text-[#52525B]">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span aria-current="page" class="btn-ghost halaman-aktif"><span class="sr-only">Halaman </span>{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="btn-ghost"><span class="sr-only">Halaman </span>{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-ghost">Berikutnya</a>
            @else
                <span aria-disabled="true" class="btn-ghost text-[#52525B] opacity-60">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
