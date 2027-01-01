@props(['book', 'small' => false])
@if($book->cover)
    <img src="{{ asset('storage/'.$book->cover) }}" alt="" loading="lazy" {{ $attributes->class('aspect-[3/4] w-full rounded-md object-cover') }}>
@else
    @php([$base, , , $text] = \App\Support\CoverArt::palette($book->category_id))
    <div aria-hidden="true" style="background: {{ $base }}; color: {{ $text }}" {{ $attributes->class('@container relative aspect-[3/4] w-full overflow-hidden rounded-md') }}>
        <svg viewBox="0 0 120 160" class="absolute inset-0 size-full">
            @foreach(\App\Support\CoverArt::shapes($book->code.$book->title, $book->category_id) as $shape)<path d="{{ $shape['path'] }}" fill="{{ $shape['color'] }}" />@endforeach
        </svg>
        @unless($small)
            <span class="absolute inset-x-[8cqw] top-[8cqw] line-clamp-3 font-display text-[13cqw] leading-[1.05] font-bold">{{ $book->title }}</span>
        @endunless
    </div>
@endif
