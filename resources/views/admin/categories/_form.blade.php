<div class="field">
    <label for="category_name">Nama Kategori</label>
    <input type="text" id="category_name" name="category_name"
           value="{{ old('category_name', $category->category_name ?? '') }}">
    @error('category_name') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="field">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="3">{{ old('description', $category->description ?? '') }}</textarea>
    @error('description') <small class="error">{{ $message }}</small> @enderror
</div>

<button type="submit" class="btn">Simpan</button>
<a href="{{ route('admin.categories.index') }}">Batal</a>