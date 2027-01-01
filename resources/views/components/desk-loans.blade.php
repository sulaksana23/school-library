@props(['loans', 'withMember' => false, 'empty' => ''])
<ul class="panel divide-y divide-line">
    @forelse($loans as $loan)
        <li class="flex flex-wrap items-center gap-x-4 gap-y-2 px-4 py-3">
            <div class="min-w-0 flex-1 basis-52">
                <p class="font-semibold">{{ $loan->details->map(fn ($detail) => $detail->book?->title)->filter()->implode(', ') }}</p>
                <p class="text-sm text-muted">@if($withMember)<a href="{{ route('admin.desk.index', ['member' => $loan->user_id]) }}" class="link">{{ $loan->user?->name }}</a>, @endif{{ $loan->transaction_code }}, kembali {{ $loan->return_date->format('d-m-Y') }}</p>
            </div>
            <x-loan-status :loan="$loan" />
            <div class="flex gap-2 empty:hidden"><x-admin-loan-actions :loan="$loan" /></div>
        </li>
    @empty
        <li class="px-4 py-4 text-muted">{{ $empty }}</li>
    @endforelse
</ul>
