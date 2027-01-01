@props(['action', 'search', 'categoryId', 'categories'])
<nav aria-label="Kategori" {{ $attributes->class('-mx-4 flex gap-1 overflow-x-auto px-4 [scrollbar-width:none] sm:mx-0 sm:flex-wrap sm:px-0') }}>
    @foreach($categories->pluck('name', 'id')->prepend('Semua', 0) as $id => $name)
        <a href="{{ $action }}{{ ($query = http_build_query(array_filter(['category_id' => $id, 'q' => $search]))) ? '?'.$query : '' }}" @if((int) $categoryId === (int) $id) aria-current="page" @endif class="tab">{{ $name }}</a>
    @endforeach
</nav>
