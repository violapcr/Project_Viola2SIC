@extends('layouts.admin')
@section('title', 'Pesanan')

@section('content')
<h1>Pesanan</h1>

@if (session('success')) <div class="flash">{{ session('success') }}</div> @endif

<form method="GET" action="{{ route('admin.orders.index') }}" class="filter-bar">
    <input type="text" name="search" placeholder="Cari nama pelanggan"
        value="{{ request('search') }}">

    <select name="status">
        <option value="">Semua Status</option>
        @foreach ($statuses as $status)
        <option value="{{ $status }}" @selected(request('status')===$status)>
            {{ $status }}
        </option>
        @endforeach
    </select>

    <button type="submit" class="btn">Cari</button>
    @if (request('search') || request('status'))
    <a href="{{ route('admin.orders.index') }}">Reset</a>
    @endif
</form>

<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($orders as $order)
        <tr>
            <td>{{ $order->order_id }}</td>
            <td>{{ $order->customer_name }}</td>
            <td>{{ $order->order_date->format('Y-m-d') }}</td>
            <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            <td><span class="badge">{{ $order->status }}</span></td>
            <td><a href="{{ route('admin.orders.show', $order) }}">Detail</a></td>
        </tr>
        @empty
        <tr>
            <td colspan="6">Tidak ada pesanan.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $orders->links() }}
@endsection