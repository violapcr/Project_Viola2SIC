@extends('layouts.admin')

@section('title', 'Ubah Produk')

@section('content')
<h1 class="page-title">Ubah Produk</h1>

<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="form-card">
    @csrf
    @method('PUT')
    @include('admin.products._form')

    <div class="form-actions">
        <button type="submit" class="abtn">Simpan perubahan</button>
        <a href="{{ route('admin.products.index') }}" class="abtn abtn-ghost">Batal</a>
    </div>
</form>
@endsection