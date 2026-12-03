@extends('layouts.admin')
@section('title', 'Tambah Produk')

@section('content')
<h1>Tambah Produk</h1>
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.products._form')
</form>
@endsection