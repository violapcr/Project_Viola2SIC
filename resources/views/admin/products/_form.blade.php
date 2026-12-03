<div class="field">
    <label for="category_id">Kategori</label>
    <select id="category_id" name="category_id">
        <option value="">-- Pilih kategori --</option>
        @foreach ($categories as $category)
        <option value="{{ $category->category_id }}"
            @selected(old('category_id', $product->category_id ?? '') == $category->category_id)>
            {{ $category->category_name }}
        </option>
        @endforeach
    </select>
    @error('category_id') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="field">
    <label for="product_name">Nama Produk</label>
    <input type="text" id="product_name" name="product_name"
        value="{{ old('product_name', $product->product_name ?? '') }}">
    @error('product_name') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="field">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="field">
    <label for="price">Harga (Rp)</label>
    <input type="number" id="price" name="price" min="0"
        value="{{ old('price', $product->price ?? '') }}">
    @error('price') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="field">
    <label for="image">Gambar (maks. 2 MB)</label>
    @if (!empty($product->image))
    <div><img src="{{ asset('storage/' . $product->image) }}" alt="" width="120"></div>
    <small>Pilih file baru hanya jika ingin mengganti gambar.</small>
    @endif
    <input type="file" id="image" name="image" accept="image/*">
    @error('image') <small class="error">{{ $message }}</small> @enderror
</div>

<button type="submit" class="btn">Simpan</button>
<a href="{{ route('admin.products.index') }}">Batal</a>