@extends('layouts.admin')
@section('title', 'Tambah Kategori')

@section('content')
    <h1>Tambah Kategori</h1>
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        @include('admin.categories._form')
    </form>
@endsection