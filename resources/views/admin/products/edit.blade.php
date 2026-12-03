@extends('layouts.admin')
@section('title', 'Ubah Produk')

@section('content')
<h1>Ubah Produk</h1>
<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.products._form')
</form>
@endsection