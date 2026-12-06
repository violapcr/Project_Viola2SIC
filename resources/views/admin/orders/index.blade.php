@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
<h1 class="page-title">Pesanan</h1>

<form method="GET" action="{{ route('admin.orders.index') }}" class="toolbar toolbar-wide">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pelanggan">

    <select name="status" aria-label="Filter status">
        <option value="">Semua status</option>
        @foreach ($statuses as $status)
        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
        @endforeach
    </select>

    <button type="submit" class="abtn abtn-ghost">Cari</button>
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
            <td>
                {{ $order->customer_name }}
                <div class="sub">{{ $order->phone }}</div>
            </td>
            <td>{{ $order->order_date->format('Y-m-d') }}</td>
            <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            <td>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="status-select badge-{{ strtolower($order->status) }}" onchange="this.form.submit()" aria-label="Ubah status pesanan {{ $order->order_id }}">
                        @foreach ($statuses as $status)
                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </form>
            </td>
            <td><a href="{{ route('admin.orders.show', $order) }}" class="abtn abtn-ghost abtn-sm">Detail</a></td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="empty">Pesanan tidak ditemukan.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="pager">{{ $orders->links() }}</div>
@endsection