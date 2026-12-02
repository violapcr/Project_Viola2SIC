@extends('layouts.admin')
@section('title', 'Kategori')

@section('content')
    <div class="page-head">
        <h1>Kategori</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn">Tambah</a>
    </div>

    @if (session('success')) <div class="flash">{{ session('success') }}</div> @endif
    @if (session('error'))   <div class="flash flash-error">{{ session('error') }}</div> @endif

    <table class="table">
        <thead>
            <tr><th>ID</th><th>Nama</th><th>Deskripsi</th><th>Produk</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->category_id }}</td>
                    <td>{{ $category->category_name }}</td>
                    <td>{{ $category->description }}</td>
                    <td>{{ $category->products_count }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category) }}">Ubah</a> |
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                              style="display:inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="link-btn">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection