@props(['book', 'small' => false])
@if($book->cover)
    <img src="{{ asset('storage/'.$book->cover) }}" alt="" loading="lazy" {{ $attributes->class('aspect-[3/4] w-full rounded-r-md rounded-l-sm object-cover') }}>
@else
    <div aria-hidden="true" {{ $attributes->class(['relative flex aspect-[3/4] w-full flex-col overflow-hidden rounded-r-md rounded-l-sm text-white', \App\Support\BookCloth::color($book->category_id), 'p-3 pl-5' => ! $small]) }}>
        <span @class(['absolute inset-y-0 left-0 border-r border-white/25 bg-black/20', 'w-1.5' => $small, 'w-2.5' => ! $small])></span>
        @unless($small)
            <span class="line-clamp-4 font-display leading-tight font-bold">{{ $book->title }}</span>
            <span class="mt-1.5 line-clamp-2 text-xs text-white/85">{{ $book->author }}</span>
            <span class="mt-auto self-start rounded-sm bg-white px-1.5 py-0.5 text-xs font-semibold text-ink">{{ $book->code }}</span>
        @endunless
    </div>
@endif
