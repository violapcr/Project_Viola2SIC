<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public const STATUSES = ['Menunggu', 'Diproses', 'Selesai'];

    public function index(Request $request)
    {
        $orders = Order::query()
            ->when($request->search, fn($q, $s) => $q->where('customer_name', 'like', "%{$s}%"))
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest('order_id')
            ->paginate(10)
            ->withQueryString();

        $statuses = self::STATUSES;

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order)
    {
        $order->load('details.product');
        $statuses = self::STATUSES;

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status tidak valid.',
        ]);

        $order->update($data);

        return back()->with('success', 'Status pesanan #' . $order->order_id . ' diubah menjadi ' . $data['status'] . '.');
    }
}
