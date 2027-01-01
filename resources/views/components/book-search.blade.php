@props(['action', 'search', 'categoryId', 'categories'])
<form method="GET" action="{{ $action }}" role="search" {{ $attributes->class('flex flex-col gap-2 sm:flex-row') }}>
    <input type="search" name="q" value="{{ $search }}" aria-label="Cari buku" placeholder="Judul, pengarang, atau kode" class="field min-h-10 sm:flex-1">
    <select name="category_id" aria-label="Kategori" class="field min-h-10 sm:w-44">
        <option value="">Semua kategori</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected((int) $categoryId === $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary min-h-10">Cari buku</button>
</form>
