@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
<p><a href="{{ route('admin.orders.index') }}" class="back">Kembali ke daftar pesanan</a></p>
<h1 class="page-title">Pesanan #{{ $order->order_id }}</h1>

<div class="detail-grid">
    <div class="form-card">
        <h2 class="sub-title" style="margin-top: 0;">Data pelanggan</h2>
        <dl class="info">
            <dt>Nama</dt>
            <dd>{{ $order->customer_name }}</dd>
            <dt>WhatsApp</dt>
            <dd>
                {{ $order->phone }}
                <a href="https://wa.me/62{{ ltrim($order->phone, '0') }}" target="_blank" class="abtn abtn-ghost abtn-sm">Chat</a>
            </dd>
            <dt>Alamat</dt>
            <dd>{{ $order->address }}</dd>
            <dt>Tanggal</dt>
            <dd>{{ $order->order_date->format('d/m/Y') }}</dd>
        </dl>

        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="status-form">
            @csrf
            @method('PATCH')
            <label for="status">Status pesanan</label>
            <div class="status-row">
                <select id="status" name="status">
                    @foreach ($statuses as $status)
                    <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
                <button type="submit" class="abtn">Simpan</button>
            </div>
        </form>
    </div>

    <div>
        <h2 class="sub-title" style="margin-top: 0;">Rincian pesanan</h2>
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
                <tr class="total-row">
                    <td colspan="3">Total</td>
                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection