@extends('layouts.guest')

@section('title', 'Halaman tidak ditemukan | Maison Jemta')

@section('content')
    <div style="text-align: center; padding: 80px 0;">
        <h1 class="page-title">404</h1>
        <p class="page-sub">Halaman yang Anda cari tidak ditemukan.</p>
        <a href="{{ route('home') }}" class="btn">Kembali ke beranda</a>
    </div>
@endsection
