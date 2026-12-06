@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<h1 class="page-title">Tambah Produk</h1>

<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="form-card">
    @csrf
    @include('admin.products._form', ['product' => null])

    <div class="form-actions">
        <button type="submit" class="abtn">Simpan</button>
        <a href="{{ route('admin.products.index') }}" class="abtn abtn-ghost">Batal</a>
    </div>
</form>
@endsection