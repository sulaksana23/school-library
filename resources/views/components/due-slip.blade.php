@props(['loan'])
{{-- Slip tanggal kembali, seperti yang ditempel di halaman belakang buku perpustakaan. --}}
<div @class(['w-24 shrink-0 self-start rounded-lg text-center', 'bg-danger text-white' => $loan->lateDays() > 0, 'bg-due text-[#2a1c00]' => $loan->lateDays() === 0])>
    <p class="border-b border-current/25 px-1 py-1 text-xs font-semibold">{{ $loan->lateDays() > 0 ? 'Terlambat '.$loan->lateDays().' hari' : 'Kembali' }}</p>
    <p class="px-2 py-1.5 font-display text-2xl leading-none font-bold">{{ $loan->return_date->format('j') }}<span class="mt-1 block text-sm font-semibold">{{ $loan->return_date->locale('id')->translatedFormat('M Y') }}</span></p>
</div>
