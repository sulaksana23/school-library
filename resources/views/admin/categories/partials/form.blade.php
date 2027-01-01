<div class="mb-3">
    <label class="label" for="name">Nama Kategori</label>
    <input type="text" id="name" name="name" class="field" value="{{ old('name', $category->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="label" for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="3" class="field">{{ old('description', $category->description ?? '') }}</textarea>
</div>
<div class="flex items-center gap-2">
    <input class="size-4 accent-brand" type="checkbox" value="1" id="is_active" name="is_active" @checked((bool)old('is_active', $category->is_active ?? true))>
    <label class="text-sm font-medium" for="is_active">Tampilkan kategori ini di katalog</label>
</div>
