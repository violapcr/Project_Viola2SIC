@extends('layouts.admin')
@section('title', 'Ubah Kategori')

@section('content')
    <h1>Ubah Kategori</h1>
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf @method('PUT')
        @include('admin.categories._form')
    </form>
@endsection