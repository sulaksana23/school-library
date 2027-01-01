@if($paginator->hasPages())
    <nav aria-label="Halaman" class="mt-8 flex items-center justify-between gap-3">
        @if($paginator->onFirstPage())
            <span class="btn pointer-events-none opacity-40">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn">Sebelumnya</a>
        @endif
        <span class="text-sm whitespace-nowrap text-muted">Halaman {{ $paginator->currentPage() }}@if(method_exists($paginator, 'lastPage')) dari {{ $paginator->lastPage() }}@endif</span>
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn">Berikutnya</a>
        @else
            <span class="btn pointer-events-none opacity-40">Berikutnya</span>
        @endif
    </nav>
@endif
