@props(['href'])
<a href="{{ $href }}" class="flex min-w-0 items-center gap-2 font-display text-lg font-bold">
    <svg viewBox="0 0 24 24" class="size-7 shrink-0" aria-hidden="true"><path d="M1 3a10 10 0 0 1 10 10v8H1Z" fill="var(--color-chart)" /><path d="M23 3a10 10 0 0 0-10 10v8h10Z" fill="var(--color-due)" /></svg><span class="line-clamp-2 leading-tight">{{ config('library.name') }}</span>
</a>
