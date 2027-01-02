@props(['heading', 'intro' => null])
<div class="mx-auto grid w-full max-w-4xl animate-rise overflow-hidden rounded-2xl border border-line bg-surface shadow-xl md:my-4 md:grid-cols-[1fr_1.1fr]">
    <aside class="relative hidden flex-col justify-between gap-8 overflow-hidden bg-hero p-8 text-white md:flex">
        <div aria-hidden="true" class="absolute -top-16 -right-16 size-48 animate-float rounded-full bg-white/10"></div>
        <div aria-hidden="true" class="absolute -bottom-20 -left-10 size-56 animate-float rounded-full bg-due/15 [animation-delay:-3s]"></div>
        <p class="relative font-display text-2xl font-bold text-balance">{{ config('library.name') }}</p>
        <ul class="relative space-y-4 text-sm">
            @foreach([['bi-search', 'Cari buku dari mana saja'], ['bi-journal-check', 'Ajukan pinjaman tanpa antre'], ['bi-bell', 'Pantau tenggat pengembalian']] as [$icon, $text])
                <li class="flex animate-rise items-center gap-3" style="animation-delay: {{ 150 + $loop->index * 100 }}ms"><span class="grid size-9 place-items-center rounded-lg bg-white/15"><i class="bi {{ $icon }}" aria-hidden="true"></i></span>{{ $text }}</li>
            @endforeach
        </ul>
    </aside>
    <div class="p-5 sm:p-8">
        <h1 class="text-2xl">{{ $heading }}</h1>
        @if($intro)<p class="mt-1 text-muted">{{ $intro }}</p>@endif
        {{ $slot }}
    </div>
</div>
