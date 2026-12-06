@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
<div class="head">
    <h1 class="page-title">Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="abtn">Tambah produk</a>
</div>

<form method="GET" action="{{ route('admin.products.index') }}" class="toolbar">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk">
    <button type="submit" class="abtn abtn-ghost">Cari</button>
</form>

<table class="table">
    <thead>
        <tr>
            <th>Foto</th>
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
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}" class="thumb">
                @else
                <span class="thumb thumb-empty">-</span>
                @endif
            </td>
            <td>{{ $product->product_name }}</td>
            <td>{{ $product->category->category_name }}</td>
            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
            <td class="actions">
                <a href="{{ route('admin.products.edit', $product) }}" class="abtn abtn-ghost abtn-sm">Ubah</a>
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="abtn abtn-danger abtn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="empty">Produk tidak ditemukan.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="pager">{{ $products->links() }}</div>
@endsection