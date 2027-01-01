@props(['action', 'search', 'categoryId' => 0])
<form method="GET" action="{{ $action }}" role="search" {{ $attributes->class('flex max-w-xl items-center rounded-full border border-edge bg-surface p-1 text-ink focus-within:ring-2 focus-within:ring-brand-text') }}>
    @if($categoryId > 0)<input type="hidden" name="category_id" value="{{ $categoryId }}">@endif
    <i class="bi bi-search pl-3.5 text-muted" aria-hidden="true"></i>
    <input type="search" name="q" value="{{ $search }}" aria-label="Cari buku" placeholder="Judul, pengarang, atau kode" class="min-h-9 min-w-0 flex-1 bg-transparent px-3 outline-none placeholder:text-muted">
    <button class="btn btn-primary">Cari</button>
</form>
