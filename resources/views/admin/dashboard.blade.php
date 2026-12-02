@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="page-title">Dashboard</h1>

    <div class="stats">
        <div class="stat"><b>{{ $totalProducts }}</b><span>Produk</span></div>
        <div class="stat"><b>{{ $totalCategories }}</b><span>Kategori</span></div>
        <div class="stat"><b>{{ $totalOrders }}</b><span>Pesanan</span></div>
        <div class="stat"><b>{{ $pendingOrders }}</b><span>Menunggu</span></div>
    </div>

    <h2 class="sub-title">Pesanan Terbaru</h2>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($latestOrders as $order)
                <tr>
                    <td>{{ $order->order_id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->order_date->format('Y-m-d') }}</td>
                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ strtolower($order->status) }}">{{ $order->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection