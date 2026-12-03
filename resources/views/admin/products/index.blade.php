@extends('layouts.admin')
@section('title', 'Produk')

@section('content')
<div class="page-head">
    <h1>Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="btn">Tambah</a>
</div>

@if (session('success')) <div class="flash">{{ session('success') }}</div> @endif
@if (session('error')) <div class="flash flash-error">{{ session('error') }}</div> @endif

<table class="table">
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
        <tr>
            <td>
                @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}" width="60">
                @else
                -
                @endif
            </td>
            <td>{{ $product->product_name }}</td>
            <td>{{ $product->category->category_name }}</td>
            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
            <td>
                <a href="{{ route('admin.products.edit', $product) }}">Ubah</a> |
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                    style="display:inline" onsubmit="return confirm('Hapus produk ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="link-btn">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Belum ada produk.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $products->links() }}
@endsection