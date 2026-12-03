@extends('layouts.admin')
@section('title', 'Detail Pesanan')

@section('content')
<h1>Pesanan #ALZ{{ str_pad($order->order_id, 4, '0', STR_PAD_LEFT) }}</h1>

@if (session('success')) <div class="flash">{{ session('success') }}</div> @endif

<h2>Data Pelanggan</h2>
<table class="table">
    <tr>
        <th>Nama</th>
        <td>{{ $order->customer_name }}</td>
    </tr>
    <tr>
        <th>WhatsApp</th>
        <td>{{ $order->phone }}</td>
    </tr>
    <tr>
        <th>Alamat</th>
        <td>{{ $order->address }}</td>
    </tr>
    <tr>
        <th>Tanggal</th>
        <td>{{ $order->order_date->format('d-m-Y') }}</td>
    </tr>
</table>

<h2>Item Pesanan</h2>
<table class="table">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->details as $detail)
        <tr>
            <td>{{ $detail->product->product_name }}</td>
            <td>{{ $detail->quantity }}</td>
            <td>Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">Total</th>
            <th>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>

<h2>Status Pesanan</h2>
<form method="POST" action="{{ route('admin.orders.status', $order) }}">
    @csrf @method('PATCH')
    <select name="status">
        @foreach ($statuses as $status)
        <option value="{{ $status }}" @selected($order->status === $status)>
            {{ $status }}
        </option>
        @endforeach
    </select>
    <button type="submit" class="btn">Simpan Status</button>
    @error('status') <small class="error">{{ $message }}</small> @enderror
</form>

<p><a href="{{ route('admin.orders.index') }}">&larr; Kembali ke daftar pesanan</a></p>
@endsection