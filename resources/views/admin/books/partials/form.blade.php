<div class="grid grid-cols-2 gap-2.5 sm:grid-cols-6">
    <div class="col-span-2 sm:col-span-2">
        <label class="label" for="code">Kode buku</label>
        <input type="text" id="code" name="code" class="field" value="{{ old('code', $book->code ?? '') }}" required>
    </div>
    <div class="col-span-2 sm:col-span-4">
        <label class="label" for="title">Judul</label>
        <input type="text" id="title" name="title" class="field" value="{{ old('title', $book->title ?? '') }}" required>
    </div>
    <div class="col-span-2 sm:col-span-3">
        <label class="label" for="author">Pengarang</label>
        <input type="text" id="author" name="author" class="field" value="{{ old('author', $book->author ?? '') }}">
    </div>
    <div class="col-span-2 sm:col-span-3">
        <label class="label" for="publisher">Penerbit</label>
        <input type="text" id="publisher" name="publisher" class="field" value="{{ old('publisher', $book->publisher ?? '') }}">
    </div>
    <div class="sm:col-span-1">
        <label class="label" for="year">Tahun</label>
        <input type="number" id="year" name="year" class="field" value="{{ old('year', $book->year ?? '') }}">
    </div>
    <div class="sm:col-span-1">
        <label class="label" for="stock">Stok</label>
        <input type="number" id="stock" name="stock" min="0" class="field" value="{{ old('stock', $book->stock ?? 0) }}" required>
    </div>
    <div class="col-span-2 sm:col-span-3">
        <label class="label" for="category_id">Kategori</label>
        <select id="category_id" name="category_id" class="field">
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((int)old('category_id', $book->category_id ?? 0) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-span-2 sm:col-span-6">
        <label class="label" for="cover">Gambar sampul, maksimal 2 MB</label>
        <input type="file" id="cover" name="cover" class="field">
    </div>
    <div class="col-span-2 sm:col-span-6">
        <label class="label" for="pdf">PDF untuk dibaca anggota, maksimal {{ intdiv(\App\Http\Controllers\Admin\BookController::pdfLimitKilobytes(), 1024) }} MB (boleh kosong)</label>
        <input type="file" id="pdf" name="pdf" accept="application/pdf" class="field">
        <label class="mt-2 flex items-start gap-2 text-sm"><input type="checkbox" name="pdf_allowed" value="1" class="mt-0.5 size-4 shrink-0 accent-brand"> Buku ini bebas hak cipta, atau kami punya izin membagikannya.</label>
        @if($book->pdf ?? null)
            <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm"><a href="{{ route('books.pdf', $book) }}" target="_blank" rel="noopener" class="link">Lihat PDF sekarang</a><label class="flex items-center gap-2"><input type="checkbox" name="remove_pdf" value="1" class="size-4 accent-brand"> Hapus PDF ini</label></div>
        @endif
    </div>
    <div class="col-span-2 sm:col-span-6">
        <label class="label" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="field">{{ old('description', $book->description ?? '') }}</textarea>
    </div>
</div>
