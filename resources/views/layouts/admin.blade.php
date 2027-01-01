@php
    $links = [
        ['admin.dashboard', 'Beranda', 'bi-house', 'admin.dashboard'],
        ['admin.desk.index', 'Meja', 'bi-upc-scan', 'admin.desk.*'],
        ['admin.loan_requests.index', 'Peminjaman', 'bi-arrow-left-right', 'admin.loan_requests.*'],
        ['admin.books.index', 'Buku', 'bi-book', 'admin.books.*'],
    ];
    $groups = [
        '' => [$links[0], ['admin.desk.index', 'Meja layanan', 'bi-upc-scan', 'admin.desk.*'], $links[2]],
        'Koleksi' => [$links[3], ['admin.categories.index', 'Kategori', 'bi-grid', 'admin.categories.*'], ['admin.reviews.index', 'Ulasan', 'bi-star', 'admin.reviews.*']],
        'Anggota' => [['admin.users.index', 'Pengguna', 'bi-people', ['admin.users.index', 'admin.users.create', 'admin.users.edit']], ['admin.users.pending', 'Persetujuan akun', 'bi-person-check', 'admin.users.pending']],
        'Lainnya' => [['admin.reports.index', 'Laporan', 'bi-bar-chart', 'admin.reports.*'], ['admin.transactions.index', 'Riwayat transaksi', 'bi-clock-history', 'admin.transactions.*'], ['admin.settings.edit', 'Pengaturan', 'bi-gear', 'admin.settings.*']],
    ];
@endphp
<!doctype html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body class="min-h-screen pb-20 lg:grid lg:grid-cols-[12rem_minmax(0,1fr)] lg:pb-0 print:block">
    <a href="#isi" class="btn sr-only focus:not-sr-only focus:absolute focus:z-50">Langsung ke isi</a>
    <aside class="hidden bg-surface lg:block print:hidden">
        <div class="sticky top-0 max-h-screen overflow-y-auto p-3">
            <div class="px-2 py-1"><x-logo :href="route('admin.dashboard')" /></div>
            <nav aria-label="Admin" class="mt-3">@include('layouts.partials.admin-links')</nav>
        </div>
    </aside>
    <div class="min-w-0">
        <main id="isi" class="mx-auto max-w-6xl px-4 py-3 sm:px-5">
            <div class="mb-2.5 flex items-center justify-between gap-3">
                <h1 class="min-w-0 text-2xl">{{ $title ?? 'Admin' }}</h1>
                <x-theme-toggle class="print:hidden" />
            </div>
            <x-flash-message />
            @yield('content')
        </main>
    </div>
    <nav aria-label="Menu bawah" class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-5 border-t border-line bg-surface pb-[env(safe-area-inset-bottom)] lg:hidden print:hidden">
        @include('layouts.partials.bottom-links')
        <details data-menu class="group">
            <summary class="flex list-none flex-col items-center gap-0.5 py-1.5 text-xs font-medium text-muted [&::-webkit-details-marker]:hidden"><span class="grid h-7 w-12 place-items-center rounded-full text-lg group-open:bg-tint"><i class="bi bi-list" aria-hidden="true"></i></span>Lainnya</summary>
            <div class="absolute inset-x-2 bottom-full mb-2 max-h-[75vh] overflow-y-auto rounded-xl border border-line bg-surface p-3 shadow-xl">@include('layouts.partials.admin-links')</div>
        </details>
    </nav>
</body>
</html>
