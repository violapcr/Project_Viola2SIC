@extends('layouts.guest')

@section('title', 'Beranda | Maison Jemta')

@section('content')
    <section class="hero">
        @if (file_exists(public_path('image/banner.jpg')))
            <img src="{{ asset('image/banner.jpg') }}" alt="Maison Jemta">
        @else
            <div class="hero-img">Foto banner</div>
        @endif

        <div class="hero-text">
            <span class="eyebrow">Fresh from the oven</span>
            <h1>Artisan Bread.</h1>
            <p>Enjoy a delightful selection of freshly baked breads, cakes, and cookies, made with quality ingredients and
                care.</p>
            <div class="hero-actions">
                <a href="{{ route('products') }}" class="btn">Lihat produk</a>
                <a href="{{ route('categories') }}" class="btn btn-outline">Lihat kategori</a>
            </div>
        </div>
    </section>

    <h2 class="section-title">Pilihan Favorit</h2>

    <div class="grid">
        @forelse ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @empty
            <p>Belum ada produk.</p>
        @endforelse
    </div>

    <section class="perks">
        <div class="perk">
            <span class="perk-no">01</span>
            <h3>Bahan berkualitas</h3>
            <p>Dibuat dengan bahan pilihan dan resep yang dijaga rasanya.</p>
        </div>
        <div class="perk">
            <span class="perk-no">02</span>
            <h3>Dipanggang segar</h3>
            <p>Setiap pesanan disiapkan segar sebelum diantar.</p>
        </div>
        <div class="perk">
            <span class="perk-no">03</span>
            <h3>Pesan dengan mudah</h3>
            <p>Isi formulir, lalu konfirmasi lewat WhatsApp.</p>
        </div>
    </section>

    <div class="chips">
        @foreach ($categories as $category)
            <a href="{{ route('products', ['category' => $category->category_id]) }}" class="chip">
                {{ $category->category_name }} <b>{{ $category->products_count }}</b>
            </a>
        @endforeach
    </div>
@endsection
