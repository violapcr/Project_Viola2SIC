<div class="field">
    <label for="product_name">Nama produk</label>
    <input type="text" id="product_name" name="product_name" value="{{ old('product_name', $product?->product_name) }}">
    @error('product_name') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="category_id">Kategori</label>
    <select id="category_id" name="category_id">
        <option value="">Pilih kategori</option>
        @foreach ($categories as $category)
        <option value="{{ $category->category_id }}"
            {{ old('category_id', $product?->category_id) == $category->category_id ? 'selected' : '' }}>
            {{ $category->category_name }}
        </option>
        @endforeach
    </select>
    @error('category_id') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="price">Harga (Rp)</label>
    <input type="number" id="price" name="price" min="0" value="{{ old('price', $product?->price) }}">
    @error('price') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4">{{ old('description', $product?->description) }}</textarea>
    @error('description') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="image">Foto produk</label>
    @if ($product?->image)
    <img src="{{ asset('storage/' . $product->image) }}" alt="Foto saat ini" class="preview" id="preview">
    <p class="hint">Pilih file baru hanya jika ingin mengganti foto.</p>
    @else
    <img src="" alt="" class="preview" id="preview" hidden>
    @endif
    <input type="file" id="image" name="image" accept="image/*">
    <p class="hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
    @error('image') <div class="field-error">{{ $message }}</div> @enderror
</div>

<script>
    document.getElementById('image').addEventListener('change', function() {
        const file = this.files[0];
        const img = document.getElementById('preview');
        if (file) {
            img.src = URL.createObjectURL(file);
            img.hidden = false;
        }
    });
</script>