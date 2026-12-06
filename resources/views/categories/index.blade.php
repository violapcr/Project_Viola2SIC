@extends('layouts.guest')

@section('title', 'Product Categories | Maison Jemta')

@section('content')
<h1 class="page-title" style="text-align: left;">Product Categories</h1>
<p class="page-sub" style="text-align: left;">Pilih kategori favorit Anda, lalu lihat semua produknya.</p>

<div class="cat-grid">
    @forelse ($categories as $category)
    @php $cover = $category->products->first(); @endphp

    <article class="cat-card">
        <div class="cat-img">
            @if ($cover && $cover->image)
            <img src="{{ asset('storage/' . $cover->image) }}" alt="{{ $category->category_name }}">
            @else
            Foto kategori
            @endif
        </div>

        <h2 class="cat-name">{{ $category->category_name }}</h2>
        <p class="cat-desc">{{ $category->description }}</p>
        <p class="cat-count">{{ $category->products_count }} produk</p>

        <a href="{{ route('products', ['category' => $category->category_id]) }}" class="btn btn-outline">Lihat produk</a>
    </article>
    @empty
    <p>Belum ada kategori.</p>
    @endforelse
</div>
@endsection